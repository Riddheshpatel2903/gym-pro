@extends('layouts.admin')

@section('title', 'Edit Plan: ' . $plan->name)

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <form action="{{ route('admin.plans.update', $plan) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Package Name</label>
                    <input type="text" name="name" value="{{ old('name', $plan->name) }}" required placeholder="e.g., Monthly Gold, Quarterly Basic" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Duration (Days)</label>
                        <input type="number" name="duration_days" value="{{ old('duration_days', $plan->duration_days) }}" required placeholder="30, 90, 365" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Price (₹)</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $plan->price) }}" required placeholder="0.00" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Description</label>
                    <textarea name="description" rows="4" placeholder="Features included in this plan..." class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">{{ old('description', $plan->description) }}</textarea>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-xl font-bold hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/20 mt-4">
                        Update Membership Plan
                    </button>
                    <a href="{{ route('admin.plans.index') }}" class="block text-center mt-4 text-sm font-medium text-slate-500 hover:text-slate-700">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
