@props(['eyebrow' => 'Ruang kerja Admin HIMA', 'title', 'subtitle' => null, 'showDate' => false])

{{-- Banner ungu halaman admin HIMA. Style .dsh-hero sudah ada di admin-hima-workspace-styles. --}}
<section class="dsh-head dsh-hero" style="min-height:140px;margin-bottom:20px">
    <div class="dsh-hero-copy">
        <p class="dsh-eyebrow">{{ $eyebrow }}</p>
        <h2>{{ $title }}</h2>
        @if ($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
        @if ($showDate)
            <p class="dsh-date dsh-hero-date">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
        @endif
    </div>
    @if (! $slot->isEmpty())
        <div style="position:relative;z-index:1">{{ $slot }}</div>
    @endif
</section>
