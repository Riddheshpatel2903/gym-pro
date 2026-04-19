@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Active Members -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-xl">👤</div>
            <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">+12%</span>
        </div>
        <h3 class="text-slate-500 text-sm font-medium">Active Members</h3>
        <p class="text-3xl font-bold text-slate-900 mt-1">{{ $metrics['active_members'] }}</p>
    </div>

    <!-- Expired/Dues -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-rose-100 rounded-xl flex items-center justify-center text-xl">⚠️</div>
            <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded-full">Dues</span>
        </div>
        <h3 class="text-slate-500 text-sm font-medium">Expired/Due</h3>
        <p class="text-3xl font-bold text-slate-900 mt-1">{{ $metrics['expired_members'] }}</p>
    </div>

    <!-- Monthly Revenue -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-violet-100 rounded-xl flex items-center justify-center text-xl">🏦</div>
            <span class="text-xs font-bold text-violet-600 bg-violet-50 px-2 py-1 rounded-full">This Month</span>
        </div>
        <h3 class="text-slate-500 text-sm font-medium">Net Revenue</h3>
        <p class="text-3xl font-bold text-slate-900 mt-1">₹{{ number_format($financeStats['revenue'], 2) }}</p>
    </div>

    <!-- Fees Outstanding -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-xl">💸</div>
        </div>
        <h3 class="text-slate-500 text-sm font-medium">Outstanding Fees</h3>
        <p class="text-3xl font-bold text-slate-900 mt-1">₹{{ number_format(abs($metrics['fees_due']), 2) }}</p>
    </div>
</div>

<!-- Expiry Alerts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
    <!-- About to Expire -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-100 bg-amber-50/50">
            <h3 class="font-bold text-slate-900 flex items-center">
                <span class="mr-2">⏰</span> About to Expire <span class="ml-2 text-xs font-medium text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">Next 48 Hours</span>
            </h3>
        </div>
        <div class="flex-1 overflow-y-auto max-h-[300px]">
            <table class="w-full text-left">
                <tbody class="divide-y divide-slate-100">
                    @forelse($aboutToExpireMembers as $member)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900 text-sm">{{ $member->name }}</div>
                            <div class="text-xs text-slate-500">{{ $member->expiry_date->format('d M, Y') }}</div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @php
                                $msg = "Hello {$member->name}, your gym membership at GymPro is about to expire on {$member->expiry_date->format('d M')}. Please renew to continue your workouts!";
                            @endphp
                            <a href="sms:{{ $member->phone }}?body={{ urlencode($msg) }}" class="inline-flex items-center px-3 py-1.5 bg-violet-600 text-white text-xs font-bold rounded-lg hover:bg-violet-700 transition-all shadow-sm">
                                💬 SMS
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="px-6 py-10 text-center text-slate-400 italic text-sm">No plans expiring soon.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Already Expired -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-100 bg-rose-50/50">
            <h3 class="font-bold text-slate-900 flex items-center">
                <span class="mr-2">🚫</span> Recently Expired
            </h3>
        </div>
        <div class="flex-1 overflow-y-auto max-h-[300px]">
            <table class="w-full text-left">
                <tbody class="divide-y divide-slate-100">
                    @forelse($expiredMembers as $member)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900 text-sm">{{ $member->name }}</div>
                            <div class="text-xs text-rose-500 font-medium">Expired on {{ $member->expiry_date->format('d M') }}</div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @php
                                $msg = "Hello {$member->name}, your gym membership at GymPro has expired. Please visit the gym to renew and stay fit!";
                            @endphp
                            <a href="sms:{{ $member->phone }}?body={{ urlencode($msg) }}" class="inline-flex items-center px-3 py-1.5 bg-slate-900 text-white text-xs font-bold rounded-lg hover:bg-slate-800 transition-all shadow-sm">
                                💬 SMS
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="px-6 py-10 text-center text-slate-400 italic text-sm">No expired plans to show.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Revenue Chart Placeholder / Info -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <h3 class="text-xl font-bold mb-6 flex items-center">
            <span class="mr-2">📈</span> Revenue Overview
        </h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                <span class="text-slate-600 font-medium">Total Fees Collected</span>
                <span class="font-bold text-emerald-600">₹{{ number_format($financeStats['total_fees'], 2) }}</span>
            </div>
            <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                <span class="text-slate-600 font-medium">Total Expenses</span>
                <span class="font-bold text-rose-600">₹{{ number_format($financeStats['total_expenses'], 2) }}</span>
            </div>
            <div class="pt-4 border-t border-dashed border-slate-200 flex justify-between items-center">
                <span class="text-lg font-bold">Total Profit</span>
                <span class="text-2xl font-bold text-violet-600">₹{{ number_format($financeStats['revenue'], 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <h3 class="text-xl font-bold mb-6 flex items-center">
            <span class="mr-2">⚡</span> Quick Actions
        </h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('admin.members.create') }}" class="p-4 bg-violet-50 text-violet-700 rounded-xl hover:bg-violet-100 transition-colors text-center font-bold">
                Add New Member
            </a>
            <a href="{{ route('admin.payments.create') }}" class="p-4 bg-emerald-50 text-emerald-700 rounded-xl hover:bg-emerald-100 transition-colors text-center font-bold">
                Collect Fees
            </a>
            <a href="{{ route('admin.expenses.create') }}" class="p-4 bg-amber-50 text-amber-700 rounded-xl hover:bg-amber-100 transition-colors text-center font-bold">
                Log Expense
            </a>
            <a href="{{ route('admin.plans.index') }}" class="p-4 bg-slate-50 text-slate-700 rounded-xl hover:bg-slate-100 transition-colors text-center font-bold">
                Manage Plans
            </a>
        </div>
    </div>
</div>
@endsection
