@props(['bouquet'])
@use('App\Models\BouquetFlower')
@use('App\Models\DigitalBouquet')

@php
    $flowerMap = BouquetFlower::imageUrlMap();
    $greeneryMap = [
        'leafy' => 'leafy.png',
        'ferm' => 'ferm.png',
        'eucalyptus' => 'eucalyptus.png',
        'willow' => 'willow.png',
    ];
    $flowers = $bouquet->flowers ?: ($bouquet->flower ? [$bouquet->flower] : []);
    $greenery = collect(explode(',', (string) $bouquet->greenery))
        ->map(fn (string $item): string => trim($item))
        ->filter()
        ->take(2);
    $positions = [
        ['left' => '12%', 'top' => '34%', 'size' => '32%', 'rotate' => '-18deg', 'z' => 2],
        ['left' => '31%', 'top' => '16%', 'size' => '35%', 'rotate' => '-7deg', 'z' => 4],
        ['left' => '54%', 'top' => '34%', 'size' => '32%', 'rotate' => '18deg', 'z' => 3],
        ['left' => '3%', 'top' => '51%', 'size' => '29%', 'rotate' => '-27deg', 'z' => 5],
        ['left' => '68%', 'top' => '51%', 'size' => '29%', 'rotate' => '27deg', 'z' => 5],
        ['left' => '38%', 'top' => '47%', 'size' => '31%', 'rotate' => '4deg', 'z' => 6],
        ['left' => '23%', 'top' => '55%', 'size' => '27%', 'rotate' => '-10deg', 'z' => 7],
        ['left' => '55%', 'top' => '55%', 'size' => '27%', 'rotate' => '10deg', 'z' => 7],
    ];
    $themeBackground = DigitalBouquet::themeBackground($bouquet->theme);
    $isWatercolor = $bouquet->card_style === 'style-watercolor';
@endphp

<div {{ $attributes->merge(['class' => 'relative isolate overflow-hidden']) }}>
    {{-- Latar belakang tema (sama seperti halaman preview) --}}
    <div class="absolute inset-0" style="background: {{ $themeBackground }};"></div>

    @forelse ($greenery as $index => $greeneryKey)
        @if (isset($greeneryMap[$greeneryKey]))
            <img src="{{ '/images/grocery/' . $greeneryMap[$greeneryKey] }}" alt=""
                 class="absolute inset-0 h-full w-full object-contain opacity-90"
                 style="transform: translateX({{ $index ? '8%' : '-8%' }}) rotate({{ $index ? '8deg' : '-8deg' }});">
        @endif
    @empty
        <img src="{{ '/images/grocery/leafy.png' }}" alt=""
             class="absolute inset-0 h-full w-full object-contain opacity-90"
             style="transform: translateX(-8%) rotate(-8deg);">
    @endforelse

    @foreach ($flowers as $index => $flowerKey)
        @php($position = $positions[$index % count($positions)])
        @if (isset($flowerMap[$flowerKey]))
            <img src="{{ $flowerMap[$flowerKey] }}" alt="{{ $flowerKey }} flower"
                 class="absolute object-contain drop-shadow-md"
                 style="left: {{ $position['left'] }}; top: {{ $position['top'] }}; width: {{ $position['size'] }}; height: {{ $position['size'] }}; transform: rotate({{ $position['rotate'] }}); z-index: {{ $position['z'] }};">
        @endif
    @endforeach

    {{-- Kartu pesan, meniru kartu pada halaman preview --}}
    <div class="absolute bottom-[5%] left-1/2 w-[48%] -translate-x-1/2 rounded-lg px-3 py-2 text-center shadow-[0_8px_18px_rgba(0,0,0,0.18)]"
         style="background: linear-gradient(135deg,#fce4ec,#f8bbd0); color:#880e4f; border: 2px solid rgba(255,255,255,.5); z-index: 30;">
        @if ($isWatercolor)
            <span class="pointer-events-none absolute left-1 top-1 h-2 w-2 border-l border-t border-current opacity-40"></span>
            <span class="pointer-events-none absolute right-1 top-1 h-2 w-2 border-r border-t border-current opacity-40"></span>
            <span class="pointer-events-none absolute bottom-1 left-1 h-2 w-2 border-b border-l border-current opacity-40"></span>
            <span class="pointer-events-none absolute bottom-1 right-1 h-2 w-2 border-b border-r border-current opacity-40"></span>
        @endif
        <p class="truncate text-[10px] font-semibold" style="font-family:'Brush Script MT','Segoe Script',cursive;">
            {{ __('To:') }} {{ $bouquet->recipient ?: __('Someone special') }}
        </p>
        <p class="overflow-hidden text-[8px] leading-tight opacity-75" style="max-height: 22px;">
            {{ $bouquet->message ?: __('A bouquet made with love.') }}
        </p>
    </div>
</div>
