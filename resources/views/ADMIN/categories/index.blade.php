@extends('admin.layouts.app')
@section('title', 'Categories')
@section('page-title', 'Categories')
@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-base font-bold text-gray-800">All Categories</h2>
        <a href="#" class="inline-flex items-center gap-2 bg-[#6d2857] hover:bg-[#8b5cf6] text-white text-sm font-bold px-4 py-2 rounded-xl transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Category
        </a>
    </div>
    <p class="text-sm text-gray-400 text-center py-8">No categories yet</p>
</div>
@endsection
