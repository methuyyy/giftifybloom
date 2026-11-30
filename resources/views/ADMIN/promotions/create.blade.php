@extends('admin.layouts.app')
@section('title', 'Tambah Promo')

@section('content')
<div class="mb-5">
    <h1 class="text-lg font-bold text-gray-800">Tambah Promo / Event</h1>
    <p class="text-xs text-[#a18bb5] mt-0.5">Buat event berdiskon dengan periode berlaku otomatis.</p>
</div>

@include('admin.promotions._form')
@endsection
