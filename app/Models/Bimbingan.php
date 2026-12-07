<?php

namespace App\Models;

use App\Notifications\ActivityNotification;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Bimbingan extends Model
{
    public const MENUNGGU = 'menunggu';

    public const DISETUJUI = 'disetujui';

    public const DITOLAK = 'ditolak';

    public const SELESAI = 'selesai';

    public const STATUSES = [self::MENUNGGU, self::DISETUJUI, self::DITOLAK, self::SELESAI];

    /** Batas waktu dosen merespons (jam). */
    public const BATAS_RESPONS_JAM = 24;

    protected $table = 'bimbingan';

    protected $primaryKey = 'bimbingan_id';

    protected $fillable = [
        'mahasiswa_id', 'dosen_id', 'lomba_id',
        'topik_judul', 'ringkasan_kebutuhan', 'nama_tim', 'ketua_tim',
        'anggota_tim', 'rencana_kegiatan',
        'status', 'catatan_dosen', 'ditolak_otomatis', 'selesai_otomatis',
        'batas_respons_at', 'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'ditolak_otomatis' => 'boolean',
            'selesai_otomatis' => 'boolean',
            'batas_respons_at' => 'datetime',
            'responded_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    /**
     * Mahasiswa yang dipilih sebagai anggota tim.
     */
    public function anggotaTim(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bimbingan_anggota_tim', 'bimbingan_id', 'user_id');
    }

    public function lomba(): BelongsTo
    {
        return $this->belongsTo(Lomba::class, 'lomba_id', 'lomba_id');
    }

    public function konsultasi(): HasMany
    {
        return $this->hasMany(Konsultasi::class, 'bimbingan_id');
    }

    /** Jumlah anggota = ketua + jumlah baris pada kolom anggota. */
    public function getAnggotaJumlahAttribute(): int
    {
        $baris = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->anggota_tim)));

        return count($baris) + 1;
    }

    /** Pengajuan yang masih "mengunci" mahasiswa: menunggu atau disetujui. */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereNull('archived_at')
            ->whereIn('status', [self::MENUNGGU, self::DISETUJUI]);
    }

    /** Contoh: B-012 */
    public function getKodeAttribute(): string
    {
        return 'B-'.str_pad((string) $this->getKey(), 3, '0', STR_PAD_LEFT);
    }

    public function getLombaJudulAttribute(): ?string
    {
        return $this->lomba?->judul_lomba;
    }

    /**
     * Tanggal final lomba terkait (WIB), hari terakhir lomba. Null bila bimbingan tidak terkait lomba
     * atau lomba lama itu belum punya tanggal final (sekarang wajib diisi admin untuk lomba baru).
     */
    public function getTanggalAkhirLombaAttribute(): ?Carbon
    {
        $tanggal = $this->lomba?->tanggal_final;

        return $tanggal ? Carbon::parse($tanggal->toDateString(), 'Asia/Jakarta')->startOfDay() : null;
    }

    /**
     * Format tanggal Indonesia dalam WIB, contoh "09 Okt 2026" atau "10 Okt 2026, 09.10".
     */
    public static function formatWaktu(?CarbonInterface $waktu, bool $denganJam = false): string
    {
        if ($waktu === null) {
            return '-';
        }

        return $waktu->copy()
            ->setTimezone('Asia/Jakarta')
            ->locale('id')
            ->translatedFormat($denganJam ? 'd M Y, H.i' : 'd M Y');
    }

    /**
     * Selesaikan otomatis bimbingan yang disetujui bila lomba terkaitnya sudah berakhir
     * (hari ini sudah melewati tanggal final lomba, WIB). Bimbingan tanpa lomba, lomba lama yang
     * belum punya tanggal final, dan bimbingan yang sudah diarsipkan tidak disentuh. Dosen tetap bisa menyelesaikan lebih awal lewat tombol
     * "Tandai bimbingan selesai". Dipanggil dari tolakKadaluarsa(), jadi ikut jalan di setiap
     * halaman bimbingan dan di scheduler.
     */
    public static function selesaikanOtomatis(): int
    {
        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        $ids = static::query()
            ->join('lomba', 'lomba.lomba_id', '=', 'bimbingan.lomba_id')
            ->whereNull('bimbingan.archived_at')
            ->where('bimbingan.status', self::DISETUJUI)
            ->where('lomba.tanggal_final', '<', $hariIni)
            ->pluck('bimbingan.bimbingan_id')
            ->all();

        if ($ids === []) {
            return 0;
        }

        $waktu = now()->startOfSecond();

        $updated = static::whereKey($ids)
            ->whereNull('archived_at')
            ->where('status', self::DISETUJUI)
            ->update([
                'status' => self::SELESAI,
                'selesai_otomatis' => true,
                'updated_at' => $waktu,
            ]);

        if ($updated === 0) {
            return 0;
        }

        $selesai = static::query()
            ->whereKey($ids)
            ->where('status', self::SELESAI)
            ->where('selesai_otomatis', true)
            ->where('updated_at', $waktu)
            ->get();

        $notifyMahasiswa = static function () use ($selesai): void {
            foreach ($selesai as $bimbingan) {
                User::find($bimbingan->mahasiswa_id)?->notify(new ActivityNotification(
                    'Bimbingan selesai otomatis',
                    "Bimbingan {$bimbingan->kode} selesai otomatis karena lomba terkait telah berakhir. Pengajuan untuk lomba lain tetap dapat dibuat.",
                    'bimbingan_status',
                    (int) $bimbingan->getKey(),
                    route('bimbingan.show', $bimbingan),
                ));
            }
        };

        if (DB::transactionLevel() > 0) {
            DB::afterCommit($notifyMahasiswa);
        } else {
            $notifyMahasiswa();
        }

        return $updated;
    }

    /**
     * Tolak otomatis semua pengajuan yang sudah lewat batas respons.
     * Dipanggil oleh scheduler (tiap menit) dan di awal setiap halaman/aksi bimbingan.
     */
    public static function tolakKadaluarsa(): int
    {
        // Titik masuk tunggal pemeliharaan status otomatis: sekalian tutup bimbingan yang lombanya sudah berakhir.
        static::selesaikanOtomatis();

        $respondedAt = now();
        $expired = static::query()
            ->whereNull('archived_at')
            ->where('status', self::MENUNGGU)
            ->where('batas_respons_at', '<=', $respondedAt)
            ->get(['bimbingan_id', 'mahasiswa_id']);

        if ($expired->isEmpty()) {
            return 0;
        }

        $ids = $expired->modelKeys();
        $updated = static::whereKey($ids)
            ->whereNull('archived_at')
            ->where('status', self::MENUNGGU)
            ->where('batas_respons_at', '<=', $respondedAt)
            ->update([
                'status' => self::DITOLAK,
                'ditolak_otomatis' => true,
                'catatan_dosen' => 'Ditolak otomatis: dosen tidak merespons dalam '.(self::BATAS_RESPONS_JAM / 24).' hari.',
                'responded_at' => $respondedAt,
                'updated_at' => $respondedAt,
            ]);

        if ($updated === 0) {
            return 0;
        }

        $updatedBimbingan = static::query()
            ->whereKey($ids)
            ->where('ditolak_otomatis', true)
            ->where('responded_at', $respondedAt)
            ->get();

        $notifyMahasiswa = static function () use ($updatedBimbingan): void {
            foreach ($updatedBimbingan as $bimbingan) {
                User::find($bimbingan->mahasiswa_id)?->notify(new ActivityNotification(
                    'Bimbingan ditolak otomatis',
                    "Permohonan bimbingan {$bimbingan->kode} ditolak otomatis karena dosen tidak merespons dalam 1 hari.",
                    'bimbingan_status',
                    (int) $bimbingan->getKey(),
                    route('bimbingan.show', $bimbingan),
                ));
            }
        };

        if (DB::transactionLevel() > 0) {
            DB::afterCommit($notifyMahasiswa);
        } else {
            $notifyMahasiswa();
        }

        return $updated;
    }
}
