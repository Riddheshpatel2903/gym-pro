@extends('layouts.admin')

@section('title', 'Payment History')

@section('actions')
<a href="{{ route('admin.payments.create') }}" class="px-6 py-3 bg-violet-600 text-white rounded-xl hover:bg-violet-700 transition-all font-bold shadow-lg shadow-violet-900/20">
    + Record Payment
</a>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xs font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Member</th>
                    <th class="px-6 py-4">Plan / Package</th>
                    <th class="px-6 py-4">Amount</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Next Expiry</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($payments as $payment)
                <tr class="hover:bg-slate-50/50 transition-colors text-sm">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ $payment->member->name }}</div>
                        <div class="text-xs text-slate-500">{{ $payment->member->member_code }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-slate-700 font-medium">{{ $payment->plan->name }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-emerald-600">₹{{ number_format($payment->amount, 2) }}</div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">
                        {{ $payment->payment_date->format('d M, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-slate-700 font-medium">
                            {{ $payment->expiry_date ? $payment->expiry_date->format('d M, Y') : 'N/A' }}
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500 italic">No payments recorded yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
    <div class="p-6 border-t border-slate-100">
        {{ $payments->links() }}
    </div>
    @endif
</div>
@endsection
