@extends('layouts.admin')

@section('title', 'Members')

@section('actions')
<a href="{{ route('admin.members.create') }}" class="px-6 py-3 bg-violet-600 text-white rounded-xl hover:bg-violet-700 transition-all font-bold shadow-lg shadow-violet-900/20">
    + New Member
</a>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('admin.members.index') }}" method="GET" class="flex flex-1 gap-4">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or code..." class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
            </div>
            <select name="status" class="px-4 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Blocked</option>
            </select>
            <button type="submit" class="px-6 py-2 bg-slate-900 text-white rounded-xl hover:bg-slate-800 transition-all font-medium">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xs font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Member</th>
                    <th class="px-6 py-4">Plan</th>
                    <th class="px-6 py-4">Expiry</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Balance</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($members as $member)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ $member->name }}</div>
                        <div class="text-xs text-slate-500">{{ $member->member_code }} • {{ $member->phone }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-slate-700">{{ $member->plan->name }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium {{ $member->expiry_date && $member->expiry_date->isPast() ? 'text-rose-600' : 'text-slate-700' }}">
                            {{ $member->expiry_date ? $member->expiry_date->format('d M, Y') : 'N/A' }}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                            @if($member->status == 'active') bg-emerald-100 text-emerald-700
                            @elseif($member->status == 'expired') bg-rose-100 text-rose-700
                            @else bg-slate-200 text-slate-600 @endif">
                            {{ $member->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right font-bold {{ $member->balance < 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                        ₹{{ number_format($member->balance, 2) }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.payments.create', ['member_id' => $member->id]) }}" class="p-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100 transition-colors" title="Collect Fees">💰</a>
                            <a href="{{ route('admin.members.edit', $member) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors" title="Edit">✏️</a>
                            <form action="{{ route('admin.members.destroy', $member) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="p-2 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 transition-colors" title="Delete">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500 italic">No members found matching your criteria.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-6 border-t border-slate-100">
        {{ $members->links() }}
    </div>
</div>
@endsection
