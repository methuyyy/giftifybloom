<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifikasi — {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

    <x-navbar />
    <div class="h-[126px]"></div>

    <section class="w-full py-8 sm:py-10 lg:py-14 z-10 relative">
        <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-10">

            <div class="mb-6 sm:mb-8 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-[#2d1532] tracking-tight leading-tight">{{ __('Notifikasi') }}</h1>
                    <p class="text-sm sm:text-base text-[#8b7aa0] font-medium mt-1">{{ __('Info terbaru seputar status pesanan Anda.') }}</p>
                </div>

                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold text-sm py-2.5 px-5 shadow-[0_10px_25px_rgba(139,92,246,0.3)] transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                            {{ __('Tandai semua dibaca') }}
                        </button>
                    </form>
                @endif
            </div>

            @if (session('success'))
                <div class="mb-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-2xl">
                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="w-full bg-white/90 backdrop-blur-sm rounded-[24px] border border-[#ddd6fe] shadow-[0_8px_24px_rgba(91,33,182,0.07)] p-5 sm:p-7">

                @if ($notifications->isEmpty())
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <div class="w-20 h-20 rounded-full bg-[#f5f3ff] inline-flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#c4b5fd]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                            </svg>
                        </div>
                        <p class="text-base font-bold text-[#504068] mb-1">{{ __('Belum ada notifikasi') }}</p>
                        <p class="text-sm text-[#8b7aa0]">{{ __('Notifikasi akan muncul di sini saat ada pembaruan pesanan.') }}</p>
                    </div>
                @else
                    <div class="flex flex-col gap-3">
                        @foreach ($notifications as $notification)
                            @php($isUnread = $notification->read_at === null)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left flex items-start gap-3 rounded-2xl border p-4 transition-all
                                               {{ $isUnread ? 'border-[#c4b5fd] bg-[#faf9ff] hover:border-[#8b5cf6]' : 'border-[#eee9f7] bg-white hover:border-[#ddd6fe]' }}">
                                    <span class="w-9 h-9 shrink-0 rounded-xl inline-flex items-center justify-center
                                                 {{ $isUnread ? 'bg-[#8b5cf6] text-white' : 'bg-[#f5f3ff] text-[#8b5cf6]' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                                        </svg>
                                    </span>

                                    <span class="flex-1 min-w-0">
                                        <span class="flex items-center gap-2 flex-wrap">
                                            <span class="text-sm font-bold text-[#2d1532]">{{ $notification->data['kode_order'] ?? '' }}</span>
                                            @if (! empty($notification->data['status_label']))
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#ede9fe] text-[#6d2857]">
                                                    {{ $notification->data['status_label'] }}
                                                </span>
                                            @endif
                                            @if ($isUnread)
                                                <span class="w-2 h-2 rounded-full bg-[#8b5cf6]" title="{{ __('Belum dibaca') }}"></span>
                                            @endif
                                        </span>
                                        <span class="block text-sm text-[#504068] mt-1">{{ $notification->data['message'] ?? '' }}</span>
                                        <span class="block text-[11px] text-[#a89588] mt-1.5">{{ $notification->created_at->diffForHumans() }}</span>
                                    </span>

                                    <span class="self-center text-[#c4b5fd] shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                        </svg>
                                    </span>
                                </button>
                            </form>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

</body>
</html>
