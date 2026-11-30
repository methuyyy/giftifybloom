﻿<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Pick Your Card') }} — Giftify Bloom</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        /* Preview mini card di dalam pilihan */
        .card-preview-mini {
            font-family: 'Georgia', serif;
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;   /* ← KOTAK */
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 12px 10px;
            overflow: hidden;
            pointer-events: none;
            transition: transform 0.3s ease;
        }
        .card-preview-mini .card-to   { font-size: 11px; opacity: .75; }
        .card-preview-mini .card-msg  { font-size: 10px; opacity: .6; text-align: center; }
        .card-preview-mini .card-from { font-size: 11px; opacity: .75; text-align: right; }

        /* ── Style definitions ── */
        .style-classic {
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
            border: 2px solid rgba(248,187,208,0.6);
            color: #880e4f;
        }
        .style-midnight {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            border: 2px solid rgba(255,255,255,0.1);
            color: #e0c8f8;
        }
        .style-kraft {
            background: linear-gradient(135deg, #d4a76a 0%, #c8956c 100%);
            border: 2px solid rgba(180,130,80,0.5);
            color: #3e1f00;
        }
        .style-garden {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border: 2px solid rgba(165,214,167,0.6);
            color: #1b5e20;
        }
        .style-watercolor {
            background: linear-gradient(145deg, #e3f2fd 0%, #d1c4e9 60%, #fce4ec 100%);
            border: 2px solid rgba(179,157,219,0.4);
            color: #4a148c;
        }
        .style-vintage {
            background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%);
            border: 2px solid rgba(255,213,79,0.5);
            color: #5d4037;
        }
        .style-burnt {
            background: linear-gradient(135deg, #efebe9 0%, #d7ccc8 100%);
            border: 2px solid rgba(188,170,164,0.5);
            color: #3e2723;
        }
        .style-rose {
            background: linear-gradient(135deg, #fdf6f0 0%, #f9d4c4 100%);
            border: 2px solid rgba(249,180,160,0.5);
            color: #bf360c;
        }

        /* Corner brackets untuk watercolor style */
        .style-watercolor::before,
        .style-watercolor::after {
            content: '';
            position: absolute;
            width: 14px; height: 14px;
            border-color: rgba(74,20,140,0.4);
            border-style: solid;
        }
        .style-watercolor::before { top: 6px; left: 6px; border-width: 2px 0 0 2px; }
        .style-watercolor::after  { bottom: 6px; right: 6px; border-width: 0 2px 2px 0; }

        /* Cursive font untuk From */
        .card-preview-mini .card-from {
            font-family: 'Brush Script MT', cursive;
            font-size: 13px;
        }

        /* Card option selected */
        .card-option.selected {
            border-color: #8b5cf6 !important;
            box-shadow: 0 0 0 3px rgba(139,92,246,0.25);
        }
        .card-option.selected .check-badge { display: flex !important; }
    </style>
</head>
<body class="bg-white antialiased min-h-screen w-full overflow-x-hidden">

    <x-navbar />
    <div class="mt-[74px]"></div>

    <x-step-indicator :current="3" />

    <section class="relative w-full py-6 sm:py-8 lg:py-10">
        <div class="w-full max-w-6xl mx-auto px-4 sm:px-8 lg:px-16">

            <div class="w-full flex flex-col items-center text-center mb-10 sm:mb-12">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#6d2857] mb-3"
                    style="font-family: 'Brush Script MT', 'Segoe Script', cursive; font-style: italic;">
                    {{ __('Pick Your Card') }}
                </h2>
                <p class="text-sm sm:text-base text-[#6d2857] font-medium">
                    {{ __('Choose a card style for your personal message (pick 1)') }}
                </p>
            </div>

            @php
                $cards = [
                    [
                        'key'   => 'classic',
                        'label' => __('Classic Dream'),
                        'style' => 'style-classic',
                        'bg'    => 'linear-gradient(135deg,#fce4ec,#f8bbd0)',
                        'color' => '#880e4f',
                    ],
                    [
                        'key'   => 'vintage',
                        'label' => __('Torn Vintage'),
                        'style' => 'style-vintage',
                        'bg'    => 'linear-gradient(135deg,#fff8e1,#ffecb3)',
                        'color' => '#5d4037',
                    ],
                    [
                        'key'   => 'burnt',
                        'label' => __('Burnt Edge'),
                        'style' => 'style-burnt',
                        'bg'    => 'linear-gradient(135deg,#efebe9,#d7ccc8)',
                        'color' => '#3e2723',
                    ],
                    [
                        'key'   => 'rose',
                        'label' => __('Rose Gold'),
                        'style' => 'style-rose',
                        'bg'    => 'linear-gradient(135deg,#fdf6f0,#f9d4c4)',
                        'color' => '#bf360c',
                    ],
                    [
                        'key'   => 'watercolor',
                        'label' => __('Watercolor Wash'),
                        'style' => 'style-watercolor',
                        'bg'    => 'linear-gradient(145deg,#e3f2fd,#d1c4e9,#fce4ec)',
                        'color' => '#4a148c',
                    ],
                    [
                        'key'   => 'midnight',
                        'label' => __('Midnight'),
                        'style' => 'style-midnight',
                        'bg'    => 'linear-gradient(135deg,#1a1a2e,#16213e)',
                        'color' => '#e0c8f8',
                    ],
                    [
                        'key'   => 'kraft',
                        'label' => __('Kraft Card'),
                        'style' => 'style-kraft',
                        'bg'    => 'linear-gradient(135deg,#d4a76a,#c8956c)',
                        'color' => '#3e1f00',
                    ],
                    [
                        'key'   => 'garden',
                        'label' => __('Garden Party'),
                        'style' => 'style-garden',
                        'bg'    => 'linear-gradient(135deg,#e8f5e9,#c8e6c9)',
                        'color' => '#1b5e20',
                    ],
                ];
            @endphp

            <div id="card-grid"
                 class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6 mb-12 max-w-5xl mx-auto">
                @foreach ($cards as $card)
                    <button type="button"
                            class="card-option group relative rounded-2xl border-2 border-[#ddd6fe] bg-white
                                   p-3 cursor-pointer transition-all duration-300
                                   hover:border-[#8b5cf6] hover:shadow-[0_8px_24px_rgba(139,92,246,0.18)]
                                   focus:outline-none focus:ring-2 focus:ring-[#8b5cf6]/40"
                            data-card="{{ $card['key'] }}"
                            data-bg="{{ $card['bg'] }}"
                            data-color="{{ $card['color'] }}"
                            data-style="{{ $card['style'] }}"
                            data-label="{{ $card['label'] }}"
                            aria-label="{{ __('Pilih kartu') }} {{ $card['label'] }}">

                        {{-- Check badge --}}
                        <div class="check-badge absolute top-2 right-2 w-6 h-6 rounded-full bg-[#8b5cf6]
                                    items-center justify-center shadow-md z-20 hidden">
                            <svg class="h-3.5 w-3.5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.5 7.5a1 1 0 01-1.42 0l-3.5-3.5a1 1 0 111.42-1.42L8.5 12.08l6.79-6.79a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>

                        {{-- Mini card preview --}}
                        <div class="card-preview-mini {{ $card['style'] }} mb-2.5 group-hover:scale-[1.03]">
                            <span class="card-to" style="color:{{ $card['color'] }}">{{ __('To: You') }}</span>
                            <span class="card-msg" style="color:{{ $card['color'] }}">{{ __('Your message...') }}</span>
                            <span class="card-from" style="color:{{ $card['color'] }}">{{ __('With love') }}</span>
                        </div>

                        {{-- Label --}}
                        <p class="text-xs sm:text-sm font-bold text-center text-[#6d2857] mt-1">
                            {{ $card['label'] }}
                        </p>
                    </button>
                @endforeach
            </div>

            {{-- Navigation --}}
            <div class="w-full flex items-center justify-center gap-6">
                <a href="{{ route('pick.grocery') }}"
                   class="inline-flex items-center gap-2 px-8 sm:px-10 py-3 rounded-full
                          text-sm font-semibold text-[#8b5cf6]
                          bg-white border-2 border-[#c4b5fd] hover:bg-[#f5f3ff]
                          shadow-md transition-all duration-200">
                    {{ __('← Back') }}
                </a>
                <button id="btn-next" type="button"
                        class="inline-flex items-center gap-2 px-8 sm:px-10 py-3 rounded-full
                               text-sm font-semibold text-white
                               bg-[#8b5cf6] hover:bg-[#7c3aed]
                               shadow-[0_8px_20px_rgba(139,92,246,0.28)] hover:-translate-y-0.5 transition-all duration-200">
                    {{ __('Next →') }}
                </button>
            </div>

        </div>
    </section>

    <x-footer />

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const cards   = document.querySelectorAll('.card-option');
        const btnNext = document.getElementById('btn-next');
        let selectedKey = sessionStorage.getItem('gb_card_style') || null;

        // Restore pilihan sebelumnya jika ada
        if (selectedKey) {
            const prev = document.querySelector('[data-card="' + selectedKey + '"]');
            if (prev) {
                prev.classList.add('selected');
                prev.querySelector('.check-badge').style.display = 'flex';
            }
        }

        cards.forEach(function (card) {
            card.addEventListener('click', function () {
                // Deselect all
                cards.forEach(function (c) {
                    c.classList.remove('selected');
                    c.querySelector('.check-badge').style.display = 'none';
                });

                // Select clicked
                card.classList.add('selected');
                card.querySelector('.check-badge').style.display = 'flex';
                selectedKey = card.dataset.card;

                // Simpan ke sessionStorage — termasuk style info untuk pick-message
                sessionStorage.setItem('gb_card_style',  selectedKey);
                sessionStorage.setItem('gb_card_bg',     card.dataset.bg);
                sessionStorage.setItem('gb_card_color',  card.dataset.color);
                sessionStorage.setItem('gb_card_class',  card.dataset.style);
                sessionStorage.setItem('gb_card_label',  card.dataset.label);
            });
        });

        btnNext.addEventListener('click', function () {
            if (!selectedKey) {
                document.getElementById('card-grid').classList.add('ring-2', 'ring-red-300', 'rounded-2xl');
                setTimeout(function () {
                    document.getElementById('card-grid').classList.remove('ring-2', 'ring-red-300', 'rounded-2xl');
                }, 1500);
                return;
            }
            window.location.href = '{{ route("pick.message") }}';
        });
    });
    </script>

</body>
</html>
