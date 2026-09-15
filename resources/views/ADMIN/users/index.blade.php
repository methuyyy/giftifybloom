@extends('admin.layouts.app')
@section('title', 'Users')
@section('page-title', 'Users')
@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
    <h2 class="text-base font-bold text-gray-800 mb-6">All Users</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase border-b border-gray-100">
                <tr>
                    <th class="pb-3 pr-6">Name</th>
                    <th class="pb-3 pr-6">Email</th>
                    <th class="pb-3 pr-6">Role</th>
                    <th class="pb-3 pr-6">Joined</th>
                    <th class="pb-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($users ?? [] as $user)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-3 pr-6 font-medium text-gray-800">{{ $user->nama }}</td>
                        <td class="py-3 pr-6 text-gray-600">{{ $user->email }}</td>
                        <td class="py-3 pr-6">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold
                                {{ $user->role === 'admin' ? 'bg-[#f3e9ff] text-[#6d2857]' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="py-3 pr-6 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="py-3">
                            <a href="#" class="text-[#8b5cf6] hover:text-[#6d2857] text-xs font-medium transition-colors">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-gray-400 text-sm">No users found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
