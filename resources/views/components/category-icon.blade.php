@props(['icon' => null, 'color' => '#8b5cf6', 'size' => '1.5rem'])

@php
    $icon = trim((string) $icon);
    $flowerSvg = \App\Support\FlowerIconLibrary::resolve($icon);
    $isFa = $flowerSvg === null && $icon !== '' && preg_match('/^(?:fa[srlbd]?\s+)?fa-[a-z0-9-]+(?:\s+fa-[a-z0-9-]+)*$/i', $icon);
    $faClass = $isFa ? (str_starts_with($icon, 'fa-') ? 'fas ' . $icon : $icon) : '';
    $style = "color: {$color}; font-size: {$size}; line-height: 1;";
    $flowerStyle = $style . ' display: inline-flex; align-items: center; justify-content: center;';
@endphp

@if ($flowerSvg !== null)
    <span {{ $attributes }} style="{{ $flowerStyle }}" aria-hidden="true">{!! $flowerSvg !!}</span>
@elseif ($isFa)
    <i {{ $attributes->merge(['class' => $faClass]) }} style="{{ $style }}"></i>
@elseif ($icon !== '')
    <span {{ $attributes }} style="{{ $style }}">{{ $icon }}</span>
@else
    <span {{ $attributes }} style="{{ $flowerStyle }}" aria-hidden="true">{!! \App\Support\FlowerIconLibrary::resolve('flr:flower') !!}</span>
@endif
