<?php

namespace App\Models;

use App\Support\LecturerDisplayName;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'program_studi',
    'deskripsi_keahlian',
    'foto_profil',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function name(): Attribute
    {
        return Attribute::make(
            get: static fn (?string $value): ?string => LecturerDisplayName::resolve($value),
        );
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function keahlian(): BelongsToMany
    {
        return $this->belongsToMany(
            BidangKeahlian::class,
            'keahlian_dosen',
            'user_id',
            'bidang_keahlian_id',
            'id',
            'bidang_keahlian_id'
        )->withTimestamps();
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function lombaTersimpan(): BelongsToMany
    {
        return $this->belongsToMany(
            Lomba::class,
            'lomba_bookmarks',
            'user_id',
            'lomba_id',
            'id',
            'lomba_id'
        )->withTimestamps();
    }

    public function minatBidang(): BelongsToMany
    {
        return $this->belongsToMany(
            BidangKeahlian::class,
            'minat_mahasiswa',
            'user_id',
            'bidang_keahlian_id',
            'id',
            'bidang_keahlian_id'
        )->withTimestamps();
    }

    public function prestasiDiajukan(): HasMany
    {
        return $this->hasMany(PengajuanPrestasi::class, 'mahasiswa_id', 'id');
    }
}
