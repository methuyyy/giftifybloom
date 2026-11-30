@props(['icon' => null, 'color' => '#8b5cf6', 'size' => '1.5rem'])

@php
    $icon = trim((string) $icon);
    $isFa = $icon !== '' && preg_match('/^(?:fa[srlbd]?\s+)?fa-[a-z0-9-]+(?:\s+fa-[a-z0-9-]+)*$/i', $icon);
    $faClass = $isFa ? (str_starts_with($icon, 'fa-') ? 'fas ' . $icon : $icon) : '';
    $style = "color: {$color}; font-size: {$size}; line-height: 1;";
@endphp

@if ($isFa)
    <i {{ $attributes->merge(['class' => $faClass]) }} style="{{ $style }}"></i>
@else
    <span {{ $attributes }} style="{{ $style }}">{{ $icon !== '' ? $icon : '🌷' }}</span>
@endif
