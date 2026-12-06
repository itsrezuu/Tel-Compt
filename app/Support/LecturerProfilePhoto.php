<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

final class LecturerProfilePhoto
{
    public static function pathFor(User $user): ?string
    {
        $path = $user->foto_profil;

        if ($user->role !== 'dosen') {
            return $path;
        }

        $staffNumber = trim((string) $user->nim_nip);
        $overrides = config('lecturer-profile-photos', []);
        $mapping = $staffNumber !== ''
            ? ($overrides['by_nip'][$staffNumber] ?? null)
            : ($overrides['by_name'][mb_strtolower(trim($user->name))] ?? null);

        if (! is_array($mapping)
            || ! array_key_exists('when', $mapping)
            || $path !== $mapping['when']) {
            return $path;
        }

        return $mapping['path'] ?? null;
    }

    public static function urlFor(User $user): ?string
    {
        $path = self::pathFor($user);

        if (! is_string($path) || $path === '') {
            return null;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return null;
        }

        return $disk->url($path);
    }
}
