<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Plan;
use App\Services\MemberService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MemberController extends Controller
{
    protected $memberService;

    public function __construct(MemberService $memberService)
    {
        $this->memberService = $memberService;
    }

    public function index(Request $request)
    {
        $query = Member::with('plan');

        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('member_code', 'like', "%{$request->search}%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->paginate(15);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        $plans = Plan::where('is_active', true)->get();
        
        $lastMember = Member::orderBy('id', 'desc')->first();
        $nextNumber = $lastMember ? ((int) preg_replace('/[^0-9]/', '', $lastMember->member_code) + 1) : 1;
        $nextCode = 'MBR-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('admin.members.create', compact('plans', 'nextCode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'member_code' => 'required|string|unique:members,member_code',
            'plan_id' => 'required|exists:plans,id',
            'join_date' => 'required|date',
        ]);

        $plan = Plan::findOrFail($request->plan_id);
        
        $expiryDate = $this->memberService->calculateExpiryDate($request->join_date, $request->plan_id);
        
        // Initial setup logic:
        // Expiry is join_date + plan duration
        // Balance is negative (Plan price + ₹200 joining fee)
        $member = Member::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'member_code' => $request->member_code,
            'plan_id' => $request->plan_id,
            'join_date' => $request->join_date,
            'expiry_date' => $expiryDate,
            'status' => 'active',
            'balance' => -($plan->price + 200), // Fee + Plan
        ]);

        return redirect()->route('admin.members.index')->with('success', 'Member enrolled successfully. Fee due: ₹' . abs($member->balance));
    }

    public function edit(Member $member)
    {
        $plans = Plan::all();
        return view('admin.members.edit', compact('member', 'plans'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:active,expired,blocked',
        ]);

        $member->update($request->only(['name', 'phone', 'email', 'status']));

        return redirect()->route('admin.members.index')->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('admin.members.index')->with('success', 'Member removed.');
    }
}
