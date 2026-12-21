{{-- Gaya bersama kartu cerita Pengetahuan & Prestasi (daftar dan detail). --}}
@push('styles')
<style>
.pp-cover{position:relative;display:block;aspect-ratio:16/10;overflow:hidden;background:linear-gradient(120deg,#34278f 0%,#5144c5 58%,#756be0 100%)}
.pp-cover img{width:100%;height:100%;object-fit:cover;display:block}
.pp-cover-icon{position:absolute;inset:0;display:grid;place-items:center;color:rgba(255,255,255,.88)}
.pp-cover-icon svg{width:54px;height:54px;fill:none;stroke:currentColor;stroke-width:1.4;stroke-linecap:round;stroke-linejoin:round}
.pp-cover.is-pengetahuan{background:linear-gradient(120deg,#26326f 0%,#3f51b5 60%,#6f82e0 100%)}
.pp-date{position:absolute;left:14px;bottom:14px;overflow:hidden;border-radius:8px;box-shadow:0 6px 16px rgba(20,16,70,.25);text-align:center;line-height:1.15}
.pp-date span{display:block;padding:6px 12px}
.pp-date .day{background:#5144c5;color:#fff;font-size:15px;font-weight:800}
.pp-date .year{background:#fff;color:var(--ink);font-size:13px;font-weight:700}
.pp-kind{display:inline-flex;align-self:flex-start;margin-bottom:10px;padding:4px 9px;border-radius:999px;font-size:12px;font-weight:700}
.pp-kind.prestasi{background:#f3f2ff;color:#5144bc}
.pp-kind.pengetahuan{background:#effbf3;color:#14803f}
.pp-meta{display:flex;flex-wrap:wrap;gap:6px 14px;margin:0 0 12px;color:var(--muted);font-size:13px}
.pp-meta span{display:inline-flex;align-items:center;gap:5px}
.pp-meta svg{width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.pp-rule{width:44px;height:3px;margin:0 0 12px;border:0;border-radius:3px;background:#c9c5f6}
</style>
@endpush
