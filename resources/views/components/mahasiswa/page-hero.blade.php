@props([
    'title',
    'kicker' => null,
    'description' => null,
    'compact' => false,
    'titleId' => null,
])

@php
    $titleId = $titleId ?: 'page-hero-'.\Illuminate\Support\Str::slug(\Illuminate\Support\Str::limit(strip_tags($title), 40, ''));
@endphp

<section {{ $attributes->class(['page-hero', 'is-compact' => $compact]) }} aria-labelledby="{{ $titleId }}">
    <div class="page-hero-copy">
        @if ($kicker)
            <p class="page-hero-kicker">{{ $kicker }}</p>
        @endif
        <h2 class="page-hero-title" id="{{ $titleId }}">{{ $title }}</h2>
        @if ($description)
            <p class="page-hero-desc">{{ $description }}</p>
        @endif
        @if (isset($descriptionHtml))
            <p class="page-hero-desc">{{ $descriptionHtml }}</p>
        @endif
        @if (trim($slot) !== '')
            <div class="page-hero-body">{{ $slot }}</div>
        @endif
    </div>

    @isset($actions)
        <div class="page-hero-actions">{{ $actions }}</div>
    @endisset
</section>
