@extends('layouts.admin')

@section('title', 'Collect Fee')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <form action="{{ route('admin.payments.store') }}" method="POST" class="p-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <!-- Left Column: Form -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Select Member</label>
                        <select name="member_id" id="member_select" required class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                            <option value="">-- Choose Member --</option>
                            @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ (request('member_id') == $member->id || (isset($selectedMember) && $selectedMember->id == $member->id)) ? 'selected' : '' }} data-plan="{{ $member->plan_id }}" data-balance="{{ $member->balance }}">
                                {{ $member->name }} ({{ $member->member_code }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Membership Plan</label>
                        <select name="plan_id" id="plan_select" required class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                            @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" data-price="{{ $plan->price }}">
                                {{ $plan->name }} - ₹{{ number_format($plan->price, 2) }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Amount Paid (₹)</label>
                            <input type="number" step="0.01" name="amount" id="amount_input" required placeholder="0.00" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Payment Date</label>
                            <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full py-4 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-900/20 mt-4">
                            Record Payment & Extend
                        </button>
                    </div>
                </div>

                <!-- Right Column: Info/Helper -->
                <div class="bg-slate-50 rounded-2xl p-8 border border-slate-100 h-fit">
                    <h4 class="font-bold text-slate-900 mb-6 flex items-center">
                        <span class="mr-2">ℹ️</span> Payment Summary
                    </h4>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-500 font-medium">Current Balance</span>
                            <span id="current_balance" class="font-bold text-slate-900">₹0.00</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-500 font-medium">New Plan Price</span>
                            <span id="plan_price" class="font-bold text-slate-900">₹0.00</span>
                        </div>
                        <div class="pt-4 border-t border-dashed border-slate-200 flex justify-between items-center">
                            <span class="text-slate-700 font-bold">Estimated New Balance</span>
                            <span id="new_balance" class="text-xl font-bold text-emerald-600">₹0.00</span>
                        </div>
                    </div>

                    <div class="mt-8 p-4 bg-amber-50 rounded-xl border border-amber-100 text-xs text-amber-800 leading-relaxed">
                        <strong>Note:</strong> Recording a payment will automatically set the member's status to <strong>Active</strong> and recalculate their expiry date based on the selected plan duration.
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const memberSelect = document.getElementById('member_select');
    const planSelect = document.getElementById('plan_select');
    const amountInput = document.getElementById('amount_input');
    
    const balanceText = document.getElementById('current_balance');
    const priceText = document.getElementById('plan_price');
    const newBalanceText = document.getElementById('new_balance');

    function updateSummary() {
        const member = memberSelect.options[memberSelect.selectedIndex];
        const plan = planSelect.options[planSelect.selectedIndex];
        
        const balance = member ? parseFloat(member.dataset.balance || 0) : 0;
        const price = plan ? parseFloat(plan.dataset.price || 0) : 0;
        const paid = parseFloat(amountInput.value || 0);

        balanceText.innerText = `₹${balance.toLocaleString()}`;
        priceText.innerText = `₹${price.toLocaleString()}`;
        
        const newBalance = balance + paid - price;
        newBalanceText.innerText = `₹${newBalance.toLocaleString()}`;
        newBalanceText.className = `text-xl font-bold ${newBalance < 0 ? 'text-rose-600' : 'text-emerald-600'}`;

        // Auto-fill amount if empty and member has debt
        if (amountInput.value === '' && balance < 0) {
            // suggest paying at least the debt + plan? Or just the plan.
            // amountInput.placeholder = (Math.abs(balance) + price).toString();
        }
    }

    memberSelect.addEventListener('change', updateSummary);
    planSelect.addEventListener('change', updateSummary);
    amountInput.addEventListener('input', updateSummary);
    
    // Initial update
    updateSummary();
</script>
@endsection
