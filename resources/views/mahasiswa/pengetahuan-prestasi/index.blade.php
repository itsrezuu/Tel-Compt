@extends('layouts.mahasiswa')
@section('title', 'Pengetahuan & Prestasi')
@section('page_title', 'Pengetahuan & Prestasi')

@push('styles')
<style>
.pp-toolbar{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:14px;margin-bottom:22px}
.pp-search{display:grid;flex:1 1 360px;gap:8px;margin:0}
.pp-search label{font-weight:600}
.pp-search input{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:8px;background:#fff;color:var(--ink);font:inherit}
.pp-search input:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(81,68,197,.12)}
.pp-filters{display:flex;flex-wrap:wrap;gap:8px}
.pp-filters a{display:inline-flex;min-height:44px;align-items:center;padding:0 14px;border:1px solid var(--line);border-radius:8px;background:#fff;color:var(--muted);font-weight:700}
.pp-filters a:hover{border-color:var(--primary);color:var(--primary)}
.pp-filters a.active{border-color:#d8d4ff;background:#f3f2ff;color:#5144bc}

.pp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:20px}
.pp-story{display:flex;min-width:0;flex-direction:column;overflow:hidden;border:1px solid var(--line);border-radius:12px;background:#fff;transition:box-shadow .18s ease,transform .18s ease}
.pp-story:hover{box-shadow:0 12px 28px rgba(31,47,89,.08);transform:translateY(-2px)}
.pp-cover{position:relative;display:block;aspect-ratio:16/10;overflow:hidden;background:linear-gradient(120deg,#34278f 0%,#5144c5 58%,#756be0 100%)}
.pp-cover img{width:100%;height:100%;object-fit:cover;display:block}
.pp-cover-icon{position:absolute;inset:0;display:grid;place-items:center;color:rgba(255,255,255,.88)}
.pp-cover-icon svg{width:54px;height:54px;fill:none;stroke:currentColor;stroke-width:1.4;stroke-linecap:round;stroke-linejoin:round}
.pp-cover.is-pengetahuan{background:linear-gradient(120deg,#26326f 0%,#3f51b5 60%,#6f82e0 100%)}
.pp-date{position:absolute;left:14px;bottom:14px;overflow:hidden;border-radius:8px;box-shadow:0 6px 16px rgba(20,16,70,.25);text-align:center;line-height:1.15}
.pp-date span{display:block;padding:6px 12px}
.pp-date .day{background:#5144c5;color:#fff;font-size:15px;font-weight:800}
.pp-date .year{background:#fff;color:var(--ink);font-size:13px;font-weight:700}
.pp-body{display:flex;flex:1;flex-direction:column;padding:18px 20px 20px}
.pp-kind{display:inline-flex;align-self:flex-start;margin-bottom:10px;padding:4px 9px;border-radius:999px;font-size:12px;font-weight:700}
.pp-kind.prestasi{background:#f3f2ff;color:#5144bc}
.pp-kind.pengetahuan{background:#effbf3;color:#14803f}
.pp-story h3{margin:0 0 10px;color:var(--ink);font-size:18px;line-height:1.4;overflow-wrap:anywhere}
.pp-story h3 a:hover{color:var(--primary)}
.pp-meta{display:flex;flex-wrap:wrap;gap:6px 14px;margin:0 0 12px;color:var(--muted);font-size:13px}
.pp-meta span{display:inline-flex;align-items:center;gap:5px}
.pp-meta svg{width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.pp-rule{width:44px;height:3px;margin:0 0 12px;border:0;border-radius:3px;background:#c9c5f6}
.pp-excerpt{margin:0 0 16px;color:#4b5875;line-height:1.6}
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
    title="Basis Pengetahuan & Galeri Prestasi"
    description="Cerita prestasi dan arsip pengalaman mahasiswa yang telah ditinjau HIMA."
/>

<div class="pp-toolbar">
    <form class="pp-search" method="GET" action="{{ route('mahasiswa.pengetahuan.index') }}">
        <label for="q">Cari pengetahuan atau prestasi</label>
        @if ($jenis !== 'semua')
            <input type="hidden" name="jenis" value="{{ $jenis }}">
        @endif
        <input id="q" name="q" type="search" value="{{ $search }}"
               placeholder="Cari judul, lomba atau nama mahasiswa">
    </form>

    <nav class="pp-filters" aria-label="Jenis konten">
        @foreach (['semua' => 'Semua', 'prestasi' => 'Prestasi', 'pengetahuan' => 'Pengetahuan'] as $value => $label)
            <a href="{{ route('mahasiswa.pengetahuan.index', array_filter(['q' => $search, 'jenis' => $value === 'semua' ? null : $value])) }}"
               class="{{ $jenis === $value ? 'active' : '' }}"
               @if ($jenis === $value) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
</div>

@if ($stories->isEmpty())
    <div class="pp-empty">
        {{ $search ? 'Tidak ada cerita yang cocok dengan pencarian.' : 'Belum ada prestasi atau arsip pengalaman yang dipublikasikan.' }}
    </div>
@else
    <div class="pp-grid">
        @foreach ($stories as $story)
            <article class="pp-story">
                <a href="{{ $story['url'] }}" class="pp-cover {{ $story['gambar'] ? '' : 'is-'.$story['jenis'] }}" tabindex="-1" aria-hidden="true">
                    @if ($story['gambar'])
                        <img src="{{ $story['gambar'] }}" alt="" loading="lazy">
                    @else
                        <span class="pp-cover-icon">
                            @if ($story['jenis'] === 'prestasi')
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                            @else
                                <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            @endif
                        </span>
                    @endif
                    @if ($story['tanggal'])
                        <span class="pp-date">
                            <span class="day">{{ $story['tanggal']->locale('id')->translatedFormat('d M') }}</span>
                            <span class="year">{{ $story['tanggal']->format('Y') }}</span>
                        </span>
                    @endif
                </a>

                <div class="pp-body">
                    <span class="pp-kind {{ $story['jenis'] }}">
                        {{ $story['jenis'] === 'prestasi' ? $story['label'] : 'Pengetahuan · '.$story['label'] }}
                    </span>
                    <h3><a href="{{ $story['url'] }}">{{ $story['judul'] }}</a></h3>
                    <p class="pp-meta">
                        <span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Oleh {{ $story['penulis'] }}
                        </span>
                        @if ($story['lomba'])
                            <span>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10l-1 8-4 3-4-3-1-8Z"/></svg>
                                {{ $story['lomba'] }}
                            </span>
                        @endif
                    </p>
                    <hr class="pp-rule">
                    <p class="pp-excerpt">{{ \Illuminate\Support\Str::limit($story['ringkasan'], 170) }}</p>
                    <a class="pp-more" href="{{ $story['url'] }}">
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
