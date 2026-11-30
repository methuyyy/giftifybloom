@props(['bouquet'])

@php
    $flowerMap = [
        'rose' => 'mawar.png',
        'lily' => 'lily.png',
        'tulip' => 'tulip.png',
        'matahari' => 'matahari.png',
        'anyelir' => 'anyelir.png',
        'hydrangea' => 'hydrangea.png',
        'orchid' => 'orchid.png',
        'daisy' => 'daisy.png',
    ];
    $greeneryMap = [
        'leafy' => 'leafy.png',
        'ferm' => 'ferm.png',
        'eucalyptus' => 'eucalyptus.png',
        'willow' => 'willow.png',
    ];
    $flowers = $bouquet->flowers ?: [$bouquet->flower];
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
@endphp

<div {{ $attributes->merge(['class' => 'relative isolate overflow-hidden']) }}>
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
            <img src="{{ '/images/pickflower/' . $flowerMap[$flowerKey] }}" alt="{{ $flowerKey }} flower"
                 class="absolute object-contain drop-shadow-md"
                 style="left: {{ $position['left'] }}; top: {{ $position['top'] }}; width: {{ $position['size'] }}; height: {{ $position['size'] }}; transform: rotate({{ $position['rotate'] }}); z-index: {{ $position['z'] }};">
        @endif
    @endforeach
</div>
