@extends($layout)

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')

@section('content')
@if (in_array($layout, ['layouts.dosen', 'layouts.kaprodi'], true))
    <header class="notification-page-heading">
        <div>
            <p class="notification-page-kicker">Pembaruan aktivitas</p>
            <h2>Pusat notifikasi</h2>
            <p>{{ $layout === 'layouts.kaprodi' ? 'Pantau aktivitas konsultasi dan bimbingan dosen serta pendampingan mahasiswa.' : 'Ikuti permintaan dan perubahan terbaru terkait pendampingan mahasiswa.' }}</p>
        </div>
        <div class="notification-unread-summary"><strong>{{ $unreadCount }}</strong><span>belum dibaca</span></div>
    </header>
@elseif ($layout === 'layouts.admin-hima')
    <header class="notification-page-heading">
        <div>
            <p class="notification-page-kicker">Pembaruan aktivitas</p>
            <h2>Pusat notifikasi</h2>
            <p>Pantau usulan, verifikasi, dan publikasi yang perlu ditindaklanjuti.</p>
        </div>
        <div class="notification-unread-summary"><strong>{{ $unreadCount }}</strong><span>belum dibaca</span></div>
    </header>
@endif
<style>
    .notification-center { max-width: 980px; margin: 0 auto; }
    .notification-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
    .notification-toolbar > form { margin: 0; }
    .notification-filters { display: flex; gap: 8px; flex-wrap: wrap; }
    .notification-filters a, .notification-action { display: inline-flex; min-height: 38px; align-items: center; justify-content: center; border: 1px solid var(--line); border-radius: 8px; padding: 8px 12px; background: var(--surface); color: var(--ink); font: inherit; text-decoration: none; cursor: pointer; }
    .notification-filters a.active { border-color: var(--primary); background: var(--primary); color: #fff; }
    .notification-list { display: grid; gap: 12px; }
    .notification-center .notification-card { display: flex; min-width: 0; align-items: center; justify-content: space-between; gap: 18px; padding: 18px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface); }
    .notification-card.unread { border-left: 4px solid var(--primary); }
    .notification-card-content { flex: 1 1 auto; min-width: 0; }
    .notification-center .notification-card h2 { margin: 0 0 6px; color: var(--ink); font-size: 15px; font-weight: 700; }
    .notification-center .notification-card p { margin: 0 0 8px; color: var(--muted); line-height: 1.5; overflow-wrap: anywhere; }
    .notification-center .notification-card time { color: var(--muted); font-size: 12px; }
    .notification-center .notification-card-actions { display: flex; flex: 0 0 auto; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: nowrap; }
    .notification-card-actions form { margin: 0; }
    .notification-center .notification-card-actions a,
    .notification-center .notification-card-actions .notification-action { display: inline-flex; min-height: 38px; align-items: center; justify-content: center; padding: 8px 12px; border: 1px solid #dedbfa; border-radius: 9px; font-size: 13px; font-weight: 700; line-height: 1.25; text-decoration: none; white-space: nowrap; transition: background .15s ease, border-color .15s ease, color .15s ease; }
    .notification-center .notification-card-actions a { border-color: var(--primary); color: #fff; background: var(--primary); }
    .notification-center .notification-card-actions a:hover { border-color: var(--primary-dark, var(--primary)); background: var(--primary-dark, var(--primary)); }
    .notification-center .notification-card-actions .notification-action { color: var(--primary); background: #f7f6ff; }
    .notification-center .notification-card-actions .notification-action:hover { border-color: #c9c5f6; background: #efedff; }
    .notification-empty { padding: 36px 18px; border: 1px dashed var(--line); border-radius: 12px; text-align: center; color: var(--muted); }

    @media (max-width: 680px) {
        .notification-center .notification-card { align-items: stretch; flex-direction: column; gap: 14px; }
        .notification-center .notification-card-actions { width: 100%; justify-content: flex-start; flex-wrap: wrap; }
        .notification-center .notification-card-actions a,
        .notification-center .notification-card-actions form { flex: 1 1 130px; }
        .notification-center .notification-card-actions form { display: flex; }
        .notification-center .notification-card-actions .notification-action { width: 100%; }
    }
</style>

<div class="notification-center {{ in_array($layout, ['layouts.dosen', 'layouts.kaprodi'], true) ? 'notification-center--dosen' : ($layout === 'layouts.admin-hima' ? 'notification-center--admin-hima' : '') }}">
    <div class="notification-toolbar">
        <nav class="notification-filters" aria-label="Filter notifikasi">
            @foreach (['all' => 'Semua', 'unread' => 'Belum dibaca', 'read' => 'Sudah dibaca'] as $value => $label)
                <a href="{{ route($routePrefix.'.index', ['filter' => $value]) }}"
                   class="{{ $filter === $value ? 'active' : '' }}"
                   @if ($filter === $value) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        @if ($unreadCount > 0)
            <form method="POST" action="{{ route($routePrefix.'.read-all') }}">
                @csrf
                <button class="notification-action" type="submit">Tandai semua dibaca</button>
            </form>
        @endif
    </div>

    <div class="notification-list">
        @forelse ($notifications as $notification)
            <article class="notification-card {{ $notification->read_at ? '' : 'unread' }}">
                <div class="notification-card-content">
                    @if (in_array($layout, ['layouts.dosen', 'layouts.kaprodi'], true))
                        <span class="notification-state">{{ $notification->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}</span>
                    @elseif ($layout === 'layouts.admin-hima')
                        <span class="notification-state">{{ $notification->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}</span>
                    @endif
                    <h2>{{ $notification->data['title'] ?? 'Notifikasi' }}</h2>
                    <p>{{ $notification->data['message'] ?? '' }}</p>
                    <time datetime="{{ $notification->created_at?->toIso8601String() }}">
                        {{ $notification->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }}
                    </time>
                </div>

                @if (! empty($notification->data['url']) || ! $notification->read_at)
                    <div class="notification-card-actions">
                        @if (! empty($notification->data['url']))
                            <a href="{{ $notification->data['url'] }}">Buka detail</a>
                        @endif
                        @if (! $notification->read_at)
                            <form method="POST" action="{{ route($routePrefix.'.read', ['notification' => $notification->id]) }}">
                                @csrf
                                <button class="notification-action" type="submit">Tandai dibaca</button>
                            </form>
                        @endif
                    </div>
                @endif
            </article>
        @empty
            <div class="notification-empty">Belum ada notifikasi untuk filter ini.</div>
        @endforelse
    </div>

    <div style="margin-top: 20px">
        @include('partials.pager', ['paginator' => $notifications])
    </div>
</div>
@endsection
