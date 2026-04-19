@extends('layouts.admin')

@section('title', 'Expense Management')

@section('actions')
<a href="{{ route('admin.expenses.create') }}" class="px-6 py-3 bg-violet-600 text-white rounded-xl hover:bg-violet-700 transition-all font-bold shadow-lg shadow-violet-900/20">
    + Log Expense
</a>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 bg-slate-50/50">
        <h3 class="font-bold text-slate-800">Recent Expenditure</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xs font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Description</th>
                    <th class="px-6 py-4">Category</th>
                    <th class="px-6 py-4 text-right">Amount</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($expenses as $expense)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-slate-600">
                        {{ $expense->expense_date->format('d M, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ $expense->description }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-bold uppercase">
                            {{ $expense->category }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right font-bold text-rose-600">
                        ₹{{ number_format($expense->amount, 2) }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="p-2 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 transition-colors" title="Delete">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500 italic">No expenses recorded yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-slate-100">
        {{ $expenses->links() }}
    </div>
</div>
@endsection
