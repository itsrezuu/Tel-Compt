@extends('layouts.mahasiswa')
@section('title', $article->judul)
@section('page_title', 'Basis Pengetahuan')

@include('mahasiswa.pengetahuan-prestasi._story-styles')
@include('mahasiswa.pengetahuan-prestasi._article-styles')

@section('content')
<div class="pa-wrap">
    <a class="pa-back" href="{{ route('mahasiswa.pengetahuan.index') }}">
        ← Kembali ke Pengetahuan &amp; Prestasi
    </a>

    <article class="pa-article">
        <div class="pp-cover pa-cover is-pengetahuan">
            <span class="pp-cover-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </span>
            @if ($article->published_at)
                <span class="pp-date">
                    <span class="day">{{ $article->published_at->locale('id')->translatedFormat('d M') }}</span>
                    <span class="year">{{ $article->published_at->format('Y') }}</span>
                </span>
            @endif
        </div>

        <div class="pa-body">
            <span class="pp-kind pengetahuan">Pengetahuan · {{ $article->kategori }}</span>
            <h2 class="pa-title">{{ $article->judul }}</h2>

            <p class="pp-meta">
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Oleh {{ $article->kontributor ?: 'Tim Tel-Compt' }}
                </span>
                @if ($article->lomba)
                    <span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10l-1 8-4 3-4-3-1-8Z"/></svg>
                        {{ $article->lomba }}
                    </span>
                @endif
            </p>
            <hr class="pp-rule">

            <p class="pa-summary">{{ $article->ringkasan }}</p>
            <div class="pa-section">
                <p class="pa-text">{{ $article->isi }}</p>
            </div>
        </div>
    </article>
</div>
@endsection
