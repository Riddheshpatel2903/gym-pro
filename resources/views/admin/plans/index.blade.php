@extends('layouts.admin')

@section('title', 'Membership Plans')

@section('actions')
<a href="{{ route('admin.plans.create') }}" class="px-6 py-3 bg-violet-600 text-white rounded-xl hover:bg-violet-700 transition-all font-bold shadow-lg shadow-violet-900/20">
    + New Plan
</a>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xs font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Plan Name</th>
                    <th class="px-6 py-4">Duration</th>
                    <th class="px-6 py-4">Price</th>
                    <th class="px-6 py-4">Description</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($plans as $plan)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ $plan->name }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-slate-600">{{ $plan->duration_days }} Days</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-emerald-600">₹{{ number_format($plan->price, 2) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-slate-500">{{ str($plan->description)->limit(50) }}</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.plans.edit', $plan) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors" title="Edit">✏️</a>
                            <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this plan?')" class="p-2 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 transition-colors" title="Delete">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500 italic">No membership plans created yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
