﻿﻿﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Pick Your Greenery') }} — Giftify Bloom</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

    <x-navbar />
     <div class="mt-40">
</div>

    <x-step-indicator :current="2" />

    <section class="relative w-full py-6 sm:py-8 lg:py-10">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-8 lg:px-16">

            <div class="w-full flex flex-col items-center text-center mb-10 sm:mb-12 lg:mb-16">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#6d2857] mb-3"
                    style="font-family: 'Brush Script MT', 'Segoe Script', cursive; font-style: italic;">
                    {{ __('Pick Your Greenery') }}
                </h2>
                <p class="text-sm sm:text-base lg:text-lg text-[#6d2857] font-medium">
                    {{ __('Select one greenery for your bouquet') }}
                </p>
            </div>

            <div id="flower-grid"
                 class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-8 lg:gap-10 mb-12 sm:mb-14 lg:mb-16 max-w-6xl mx-auto">
                @foreach ([
                    ['key' => 'leafy',     'label' => __('Leafy'),     'img' => 'leafy.png'],
                    ['key' => 'ferm',     'label' => __('Fermata'),     'img' => 'ferm.png'],
                    ['key' => 'eucalyptus',    'label' => __('Eucalyptus'),    'img' => 'eucalyptus.png'],
                    ['key' => 'willow', 'label' => __('Willow'), 'img' => 'willow.png'],
                ] as $f)
                    <div
                        class="flower-card group relative w-full aspect-[4/3] sm:aspect-[5/4] rounded-2xl border-2 border-[#f5f0c0] bg-white cursor-pointer
                               flex flex-col items-center justify-center p-4 sm:p-5
                               hover:shadow-[0_8px_24px_rgba(91,33,182,0.18)] transition-all duration-300"
                        data-greenery="{{ $f['key'] }}"
                        role="button"
                        tabindex="0"
                        aria-label="{{ __('Pilih greenery') }} {{ $f['label'] }}"
                    >
                        <div
                            class="check-badge absolute top-2 right-2 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#8b5cf6]
                                   items-center justify-center shadow-md hidden z-20"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-[22px] sm:w-[22px] text-white" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.5 7.5a1 1 0 01-1.42 0l-3.5-3.5a1 1 0 111.42-1.42L8.5 12.08l6.79-6.79a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>

                        <div class="w-20 h-20 sm:w-24 sm:h-24 lg:w-28 lg:h-28 mb-3 sm:mb-4 flex items-center justify-center">
                            <img
                                src="{{ asset('images/grocery/' . $f['img']) }}"
                                alt="{{ $f['label'] }}"
                                class="w-full h-full object-contain drop-shadow-md group-hover:scale-110 transition-transform duration-300"
                            />
                        </div>

                        <h3 class="text-base sm:text-lg font-bold text-[#6d2857]">
                            {{ $f['label'] }}
                        </h3>
                    </div>
                @endforeach
            </div>

            <div class="w-full flex justify-center">
                <button
                    id="btn-back"
                    type="button"
                    class="inline-flex items-center justify-center gap-2 px-10 sm:px-12 py-3 sm:py-[14px] rounded-full
                           text-sm sm:text-base font-semibold text-[#8b5cf6]
                           bg-white border-2 border-[#c4b5fd] hover:bg-[#f5f3ff]
                           shadow-md hover:shadow-xl transition-all duration-200 tracking-wide"
                >
                    {{ __('Back') }}
                </button>
                <button
                    id="btn-next"
                    type="button"
                    class="inline-flex items-center justify-center gap-2 px-10 sm:px-12 py-3 sm:py-[14px] rounded-full
                           text-sm sm:text-base font-semibold text-white
                           bg-[#8b5cf6] hover:bg-[#7c3aed]
                           shadow-[0_8px_20px_rgba(139,92,246,0.28)] hover:-translate-y-0.5 transition-all duration-200 tracking-wide"
                >
                    {{ __('Next →') }}
                </button>
            </div>

        </div>
    </section>

    <x-footer />

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.flower-card');
            const btnNext = document.getElementById('btn-next');
            const btnBack = document.getElementById('btn-back');
            const selected = new Set();
            const nextUrl = "{{ route('pick.card') }}";
            const backUrl = "{{ route('pick.flowers') }}";

            function applySelection(card, isSelected) {
                const badge = card.querySelector('.check-badge');
                if (isSelected) {
                    card.classList.remove('border-[#f5f0c0]');
                    card.classList.add('border-[#8b5cf6]', 'bg-[#f5f3ff]', 'shadow-[0_10px_28px_rgba(139,92,246,0.28)]');
                    badge.classList.remove('hidden');
                    badge.classList.add('flex');
                } else {
                    card.classList.add('border-[#f5f0c0]');
                    card.classList.remove('border-[#8b5cf6]', 'bg-[#f5f3ff]', 'shadow-[0_10px_28px_rgba(139,92,246,0.28)]');
                    badge.classList.add('hidden');
                    badge.classList.remove('flex');
                }
            }

            function toggleCard(card) {
                const key = card.getAttribute('data-greenery');
                if (selected.has(key)) {
                    selected.delete(key);
                    applySelection(card, false);
                } else {
                    cards.forEach(function (otherCard) {
                        const selectedKey = otherCard.getAttribute('data-greenery');
                        if (selected.has(selectedKey)) {
                            selected.delete(selectedKey);
                            applySelection(otherCard, false);
                        }
                    });
                    selected.add(key);
                    applySelection(card, true);
                }
                console.log('Selected greenery:', Array.from(selected));
            }

            cards.forEach(function (card) {
                card.addEventListener('click', function () {
                    toggleCard(card);
                });
                card.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggleCard(card);
                    }
                });
            });

            btnNext.addEventListener('click', function () {
                if (selected.size < 1) {
                    alert('{{ __("Please pick one greenery!") }}');
                    return;
                }
                sessionStorage.setItem('gb_greenery', Array.from(selected).join(', '));
                window.location.href = nextUrl;
            });
        });
    </script>

</body>
</html>
