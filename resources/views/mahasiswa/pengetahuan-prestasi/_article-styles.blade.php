{{-- Gaya halaman detail cerita (artikel pengetahuan dan prestasi). --}}
@push('styles')
<style>
.pa-wrap{max-width:860px;margin:0 auto}
.pa-back{display:inline-flex;margin-bottom:18px;color:var(--primary);font-weight:600}
.pa-back:hover{text-decoration:underline}
.pa-article{overflow:hidden;border:1px solid var(--line);border-radius:12px;background:#fff}
.pa-cover{aspect-ratio:16/7}
.pa-cover .pp-date{left:24px;bottom:20px}
.pa-cover .pp-date .day{font-size:18px;padding:8px 16px}
.pa-cover .pp-date .year{font-size:15px;padding:7px 16px}
.pa-body{padding:26px 32px 32px}
.pa-title{margin:0 0 14px;color:var(--ink);font-size:var(--type-page-title,24px);line-height:1.35;letter-spacing:-.02em;overflow-wrap:anywhere}
.pa-summary{margin:0 0 4px;padding:14px 18px;border-left:3px solid var(--primary);border-radius:0 8px 8px 0;background:#f7f6ff;line-height:1.65}
.pa-section{margin-top:22px}
.pa-section h3{margin:0 0 8px;color:var(--ink);font-size:16px}
.pa-section p,.pa-text{margin:0;color:#3f4a66;line-height:1.8;white-space:pre-line;overflow-wrap:anywhere}
.pa-files{display:flex;flex-wrap:wrap;gap:10px;margin-top:26px;padding-top:20px;border-top:1px solid var(--line)}
.pa-file{display:inline-flex;align-items:center;padding:12px 16px;border:1px solid var(--line);border-radius:8px;background:#fff;color:var(--ink);font-weight:600}
.pa-file:hover{border-color:var(--primary);color:var(--primary)}
@media(max-width:640px){.pa-cover{aspect-ratio:16/10}.pa-body{padding:20px}}
</style>
@endpush
