<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Plan;
use App\Services\MemberService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    protected $memberService;

    public function __construct(MemberService $memberService)
    {
        $this->memberService = $memberService;
    }

    /**
     * Record a payment and update member's expiry date and status.
     * 
     * @param Member $member
     * @param int $planId
     * @param float $amount
     * @param string $paymentDate
     * @return Payment
     */
    public function recordPayment(Member $member, $planId, $amount, $paymentDate)
    {
        return DB::transaction(function () use ($member, $planId, $amount, $paymentDate) {
            $plan = Plan::findOrFail($planId);
            
            // Calculate new expiry date
            // Logic: 
            // 1. If member owes money (balance < 0), this is likely the Enrolment Period payment. 
            //    Expiry is anchored to JOIN_DATE.
            // 2. If member is paid up (balance >= 0), this is a Renewal. 
            //    Expiry is anchored to the existing expiry date or PAYMENT_DATE.
            if ($member->balance < 0) {
                $newExpiry = Carbon::parse($member->join_date)->addDays($plan->duration_days);
            } else {
                // If they are renewing before expiry, we extend from expiry. 
                // If they are renewing after expiry, we extend from today/payment_date.
                $baseDate = Carbon::parse($member->expiry_date)->isPast() 
                    ? Carbon::parse($paymentDate) 
                    : Carbon::parse($member->expiry_date);
                
                $newExpiry = $baseDate->addDays($plan->duration_days);
            }
            
            $newExpiryDate = $newExpiry->toDateString();

            // Create payment record
            $payment = Payment::create([
                'member_id' => $member->id,
                'plan_id' => $planId,
                'amount' => $amount,
                'payment_date' => $paymentDate,
                'expiry_date' => $newExpiryDate,
            ]);

            // Update member record
            $member->expiry_date = $newExpiryDate;
            $member->plan_id = $planId; // Upgrading/Updating current plan
            
            // Fee adjustment: 
            // If member has a negative balance (debt from registration or previous expiry), 
            // the payment first clears the debt. A new plan charge is only incurred if they 
            // are already paid up or their payment exceeds the current debt.
            if ($member->balance < 0) {
                $member->balance += $amount;
            } else {
                $member->balance = $member->balance + $amount - $plan->price;
            }
            
            $member->save();

            // Update status
            $this->memberService->updateStatus($member);

            return $payment;
        });
    }
}
