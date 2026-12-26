@extends('layouts.mahasiswa')
@section('title', 'Galeri Prestasi')
@section('page_title', 'Galeri Prestasi')

@include('mahasiswa.pengetahuan-prestasi._story-styles')
@push('styles')
<style>
.pp-toolbar{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:14px;margin-bottom:22px}
.pp-search{display:grid;flex:1 1 360px;gap:8px;margin:0}
.pp-search label{font-weight:600}
.pp-search input{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:8px;background:#fff;color:var(--ink);font:inherit}
.pp-search input:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(81,68,197,.12)}

.pp-grid{display:grid;grid-template-columns:repeat(auto-fill,min(100%,320px));gap:20px}
.pp-story{display:flex;min-width:0;flex-direction:column;overflow:hidden;border:1px solid var(--line);border-radius:12px;background:#fff;transition:box-shadow .18s ease,transform .18s ease}
.pp-story:hover{box-shadow:0 12px 28px rgba(31,47,89,.08);transform:translateY(-2px)}
.pp-body{display:flex;flex:1;flex-direction:column;padding:18px 20px 20px}
.pp-story h3{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;overflow:hidden;min-height:2.8em;margin:0 0 10px;color:var(--ink);font-size:18px;line-height:1.4;overflow-wrap:anywhere}
.pp-story h3 a:hover{color:var(--primary)}
.pp-excerpt{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:4;overflow:hidden;height:6.4em;margin:0 0 16px;color:#4b5875;line-height:1.6}
.pp-story .pp-kind{display:inline-block;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pp-story .pp-meta{flex-direction:column;flex-wrap:nowrap;gap:6px;height:calc(2.8em + 6px);line-height:1.4}
.pp-story .pp-meta span{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pp-story .pp-meta svg{margin-right:5px;vertical-align:-2px}
.pp-more{display:inline-flex;align-items:center;gap:6px;margin-top:auto;color:var(--primary);font-weight:700}
.pp-more:hover{text-decoration:underline}
.pp-empty{padding:36px 18px;border:1px dashed var(--line);border-radius:12px;background:#fff;color:var(--muted);text-align:center}
.pp-pager{display:flex;justify-content:flex-end;margin-top:22px}
.pp-foot{margin-top:26px;color:var(--muted);font-size:13px}
@media(max-width:640px){.pp-grid{grid-template-columns:1fr}.pp-body{padding:16px}}
</style>
@endpush

@section('content')
<x-mahasiswa.page-hero
    kicker="Referensi mahasiswa"
    title="Galeri Prestasi"
    description="Cerita prestasi dan arsip pengalaman mahasiswa yang telah ditinjau HIMA."
/>

<div class="pp-toolbar">
    <form class="pp-search" method="GET" action="{{ route('mahasiswa.pengetahuan.index') }}">
        <label for="q">Cari prestasi</label>
        <input id="q" name="q" type="search" value="{{ $search }}"
               placeholder="Cari hasil, lomba atau nama mahasiswa">
    </form>
</div>

@if ($stories->isEmpty())
    <div class="pp-empty">
        {{ $search ? 'Tidak ada prestasi yang cocok dengan pencarian.' : 'Belum ada prestasi yang dipublikasikan.' }}
    </div>
@else
    <div class="pp-grid">
        @foreach ($stories as $story)
            @php
                $url = route('mahasiswa.pengetahuan.prestasi', $story);
            @endphp
            <article class="pp-story">
                <a href="{{ $url }}" class="pp-cover" tabindex="-1" aria-hidden="true">
                    <span class="pp-cover-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                    </span>
                    @if ($story->foto_publik_url)
                        <img class="pp-photo" src="{{ $story->foto_publik_url }}" alt="" loading="lazy" onerror="this.remove()">
                    @endif
                    @if ($story->tanggal_pencapaian)
                        <span class="pp-date">
                            <span class="day">{{ $story->tanggal_pencapaian->locale('id')->translatedFormat('d M') }}</span>
                            <span class="year">{{ $story->tanggal_pencapaian->format('Y') }}</span>
                        </span>
                    @endif
                </a>

                <div class="pp-body">
                    <span class="pp-kind prestasi">{{ $story->prestasi_hasil }}</span>
                    <h3><a href="{{ $url }}">{{ $story->judul_publik }}</a></h3>
                    <p class="pp-meta">
                        <span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Oleh {{ $story->mahasiswa?->name ?? $story->peserta_tim }}
                        </span>
                        @if ($story->lomba)
                            <span>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10l-1 8-4 3-4-3-1-8Z"/></svg>
                                {{ $story->lomba }}
                            </span>
                        @endif
                    </p>
                    <hr class="pp-rule">
                    <p class="pp-excerpt">{{ \Illuminate\Support\Str::limit($story->cerita_publik ?? 'Prestasi ini telah diverifikasi HIMA.', 170) }}</p>
                    <a class="pp-more" href="{{ $url }}">
                        Baca selengkapnya
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    @if ($stories->hasPages())
        <div class="pp-pager">
            @include('partials.pager', ['paginator' => $stories])
        </div>
    @endif
@endif

<p class="pp-foot">
    Semua identitas, kompetisi dan hasil merupakan data yang disetujui untuk publikasi oleh pemilik dan telah ditinjau HIMA.
</p>
@endsection
