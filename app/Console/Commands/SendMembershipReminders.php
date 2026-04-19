<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Member;
use App\Models\WhatsAppLog;
use App\Services\WhatsAppService;
use Carbon\Carbon;

class SendMembershipReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gym:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send automated WhatsApp reminders for membership expirations based on rbfitness logic';

    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        parent::__construct();
        $this->whatsappService = $whatsappService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today()->toDateString();
        $inTwoDays = Carbon::today()->addDays(2)->toDateString();
        $fiveDaysAgo = Carbon::today()->subDays(5)->toDateString();

        $this->info("Scanning for membership reminders...");
        $this->info("Today: {$today}");
        $this->info("In 2 Days: {$inTwoDays}");
        $this->info("5 Days Ago: {$fiveDaysAgo}");

        // 1. Expiring in 2 days: "about to expire"
        $this->processReminders($inTwoDays, '2_day_reminder', 'Hello {name}, your GymPro membership is about to expire in 2 days. Please renew to continue your fitness journey!');

        // 2. Expired today: "plan expired"
        $this->processReminders($today, 'expiry_notice', 'Hello {name}, your GymPro membership expired today. Please visit the gym to renew at the earliest!');

        // 3. 5 days after expiry: "membership amendment"
        $this->processReminders($fiveDaysAgo, '5_day_notice', 'Hello {name}, your membership has been expired for 5 days. Please contact us to avoid account deactivation.');

        $this->info("Reminders process completed.");
    }

    protected function processReminders($date, $type, $messageTemplate)
    {
        $members = Member::whereDate('expiry_date', $date)->get();

        foreach ($members as $member) {
            // Check if reminder of this type was already sent for this specific expiry cycle
            // We check if a 'sent' log exists in the last 10 days for this type to avoid double-sending
            $alreadySent = WhatsAppLog::where('member_id', $member->id)
                ->where('type', $type)
                ->where('created_at', '>', Carbon::today()->subDays(10))
                ->where('status', 'sent')
                ->exists();

            if (!$alreadySent) {
                $message = str_replace('{name}', $member->name, $messageTemplate);
                
                // Ensure phone has + prefix for E.164 (Assuming Indian locale +91 if not specified)
                $phone = $member->phone;
                if (!str_starts_with($phone, '+')) {
                    if (str_starts_with($phone, '91') && strlen($phone) >= 12) {
                        $phone = '+' . $phone;
                    } else {
                        $phone = '+91' . trim($phone);
                    }
                }

                $this->whatsappService->sendMessage($phone, $message, $member->id, $type);
                $this->info("Sent {$type} to {$member->name} ({$phone})");
            } else {
                $this->info("Skipped {$type} for {$member->name} - already sent recently.");
            }
        }
    }
}
