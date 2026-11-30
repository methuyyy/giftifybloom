@extends('admin.layouts.app')
@section('title', 'Edit Promo')

@section('content')
<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Edit Promo / Event</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5">{{ $promotion->nama }}</p>
</div>

@include('admin.promotions._form')
@endsection
