﻿﻿﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('Forgot Password') }} - Giftify Bloom</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="bg-white antialiased min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
        <main class="w-full max-w-md">
            <div class="bg-white rounded-3xl shadow-2xl border-2 border-[#5b21b6] p-8 sm:p-10">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 text-center">
                    {{ __('Forgot Password?') }}
                </h1>
                <p class="mt-2 mb-8 text-sm text-gray-500 text-center">
                    {{ __('Enter your email and we will send you a password reset link.') }}
                </p>

                @if (session('success'))
                    <div class="w-full mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="w-full mb-4 p-3 bg-red-50 border border-red-200 rounded-2xl">
                        <ul class="text-sm text-red-500 space-y-1 list-none m-0 p-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="{{ __('Email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full px-6 py-4 text-base border-2 border-[#5b21b6] rounded-full bg-white text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] focus:border-transparent transition-all duration-200"
                    />

                    <button
                        type="submit"
                        class="w-full py-4 px-6 text-base font-semibold rounded-full text-[#6d2857] bg-[#ede9fe] hover:bg-[#ddd6fe] focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] transition-all duration-200 shadow-md hover:shadow-lg"
                    >
                        {{ __('Send Reset Link') }}
                    </button>
                </form>

                <div class="w-full mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-[#6d2857] hover:underline transition-colors duration-150">
                        {{ __('Back to Login') }}
                    </a>
                </div>
            </div>
        </main>
    </body>
</html>
