@extends('layouts.admin')

@section('title', 'Enroll New Member')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <form action="{{ route('admin.members.store') }}" method="POST" class="p-8">
            @csrf
            
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Full Name</label>
                        <input type="text" name="name" required placeholder="John Doe" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Member Code</label>
                        <input type="text" name="member_code" value="{{ $nextCode }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-mono text-violet-600 font-bold focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Phone Number</label>
                        <input type="text" name="phone" required placeholder="+91 ..." class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Email Address (Optional)</label>
                        <input type="email" name="email" placeholder="john@example.com" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Select Plan</label>
                        <select name="plan_id" required class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                            @foreach($plans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }} (₹{{ number_format($plan->price, 2) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Joining Date</label>
                        <input type="date" name="join_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                </div>

                <div class="mt-8 p-6 bg-amber-50 rounded-2xl border border-amber-100">
                    <h5 class="flex items-center text-amber-900 font-bold mb-2">
                        <span class="mr-2">📝</span> Enrollment Policy
                    </h5>
                    <p class="text-xs text-amber-800 leading-relaxed">
                        Upon enrollment, the member will be charged the <strong>Plan Price</strong> plus a one-time <strong>₹200 Registration Fee</strong>. 
                        Their balance will be set to negative until the first payment is recorded. 
                        Membership status will start as <strong>Expired</strong> until fee collection.
                    </p>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-4 bg-violet-600 text-white rounded-xl font-bold hover:bg-violet-700 transition-all shadow-lg shadow-violet-900/20 mt-4">
                        Enroll Member
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
