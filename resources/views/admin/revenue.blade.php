@extends('layouts.admin')

@section('title', 'Revenue & Analytics')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
    <!-- Total Fees Card -->
    <div class="bg-emerald-600 text-white p-8 rounded-3xl shadow-xl shadow-emerald-900/20">
        <div class="flex items-center justify-between mb-2">
            <span class="text-emerald-100 font-medium">Total Fees Collected</span>
            <span class="text-2xl">💰</span>
        </div>
        <p class="text-4xl font-bold">₹{{ number_format($financeStats['total_fees'], 2) }}</p>
    </div>

    <!-- Total Expenses Card -->
    <div class="bg-rose-600 text-white p-8 rounded-3xl shadow-xl shadow-rose-900/20">
        <div class="flex items-center justify-between mb-2">
            <span class="text-rose-100 font-medium">Total Expenses</span>
            <span class="text-2xl">💸</span>
        </div>
        <p class="text-4xl font-bold">₹{{ number_format($financeStats['total_expenses'], 2) }}</p>
    </div>

    <!-- Net Revenue Card -->
    <div class="bg-violet-600 text-white p-8 rounded-3xl shadow-xl shadow-violet-900/20">
        <div class="flex items-center justify-between mb-2">
            <span class="text-violet-100 font-medium">Net Revenue (Profit)</span>
            <span class="text-2xl">📈</span>
        </div>
        <p class="text-4xl font-bold">₹{{ number_format($financeStats['revenue'], 2) }}</p>
    </div>
</div>

<div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
    <h3 class="text-xl font-bold mb-6">Financial Summary: {{ $financeStats['period'] }}</h3>
    
    <div class="space-y-6">
        <div class="flex items-center justify-between group">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center mr-4">📥</div>
                <div>
                    <div class="font-bold text-slate-900">Gross Income</div>
                    <div class="text-sm text-slate-500">All member payments recorded this month</div>
                </div>
            </div>
            <div class="text-lg font-bold text-emerald-600">+ ₹{{ number_format($financeStats['total_fees'], 2) }}</div>
        </div>

        <div class="flex items-center justify-between group">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-rose-100 text-rose-600 rounded-lg flex items-center justify-center mr-4">📤</div>
                <div>
                    <div class="font-bold text-slate-900">Total Expenditure</div>
                    <div class="text-sm text-slate-500">Rent, utilities, salaries, etc.</div>
                </div>
            </div>
            <div class="text-lg font-bold text-rose-600">- ₹{{ number_format($financeStats['total_expenses'], 2) }}</div>
        </div>

        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
            <div class="text-xl font-black text-slate-900">Net Profit</div>
            <div class="text-3xl font-black text-violet-600">₹{{ number_format($financeStats['revenue'], 2) }}</div>
        </div>
    </div>
</div>

<div class="mt-8 p-6 bg-violet-50 rounded-2xl border border-violet-100 flex items-center">
    <div class="text-3xl mr-4">💡</div>
    <div>
        <h4 class="font-bold text-violet-900">Pro Tip</h4>
        <p class="text-violet-700">To increase revenue, consider sending automated SMS/WhatsApp reminders to the <span class="font-bold">{{ $metrics['expired_members'] }}</span> members with expired plans.</p>
    </div>
</div>
@endsection
