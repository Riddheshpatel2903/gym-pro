@extends('layouts.admin')

@section('title', 'Edit Member: ' . $member->name)

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <form action="{{ route('admin.members.update', $member) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $member->name) }}" required placeholder="John Doe" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Member Code</label>
                        <input type="text" value="{{ $member->member_code }}" disabled class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-mono text-slate-400 font-bold cursor-not-allowed">
                        <p class="text-[10px] text-slate-400 mt-1">Member code cannot be changed once assigned.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $member->phone) }}" required placeholder="+91 ..." class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Email Address (Optional)</label>
                        <input type="email" name="email" value="{{ old('email', $member->email) }}" placeholder="john@example.com" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Current Plan</label>
                        <div class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-600 font-medium">
                            {{ $member->plan->name }}
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Status</label>
                        <select name="status" required class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                            <option value="active" {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="expired" {{ old('status', $member->status) == 'expired' ? 'selected' : '' }}>Expired</option>
                            <option value="blocked" {{ old('status', $member->status) == 'blocked' ? 'selected' : '' }}>Blocked</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 p-6 bg-slate-50 rounded-2xl border border-slate-100">
                    <h5 class="flex items-center text-slate-900 font-bold mb-4">
                        <span class="mr-2">📊</span> Membership Stats
                    </h5>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Current Balance</p>
                            <p class="text-lg font-black {{ $member->balance < 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                ₹{{ number_format($member->balance, 2) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Expiry Date</p>
                            <p class="text-lg font-black text-slate-700">
                                {{ $member->expiry_date ? $member->expiry_date->format('d M, Y') : 'N/A' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex gap-4">
                    <a href="{{ route('admin.members.index') }}" class="flex-1 py-4 bg-slate-100 text-slate-700 text-center rounded-xl font-bold hover:bg-slate-200 transition-all">
                        Cancel
                    </a>
                    <button type="submit" class="flex-[2] py-4 bg-violet-600 text-white rounded-xl font-bold hover:bg-violet-700 transition-all shadow-lg shadow-violet-900/20">
                        Update Member Details
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
