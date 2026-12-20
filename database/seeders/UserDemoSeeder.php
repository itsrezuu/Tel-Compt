<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;

/**
 * Akun contoh untuk development lokal.
 * Jalankan: php artisan db:seed --class=UserDemoSeeder
 * Semua akun berpassword: password
 */
class UserDemoSeeder extends Seeder
{
    /**
     * @var list<array{name: string, email: string, nim_nip: string, program_studi: string}>
     */
    private const MAHASISWA = [
        ['name' => 'Nadia Pramesti', 'email' => 'nadia@student.telkomuniversity.ac.id', 'nim_nip' => '1301260001', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Aditya Ramadhan', 'email' => 'aditya@student.telkomuniversity.ac.id', 'nim_nip' => '1301260002', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Aulia Safitri', 'email' => 'aulia@student.telkomuniversity.ac.id', 'nim_nip' => '1301260003', 'program_studi' => 'Informatika'],
        ['name' => 'Bagas Mahendra', 'email' => 'bagas@student.telkomuniversity.ac.id', 'nim_nip' => '1301260004', 'program_studi' => 'Informatika'],
        ['name' => 'Citra Lestari', 'email' => 'citra@student.telkomuniversity.ac.id', 'nim_nip' => '1301260005', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Daffa Pratama', 'email' => 'daffa@student.telkomuniversity.ac.id', 'nim_nip' => '1301260006', 'program_studi' => 'Informatika'],
        ['name' => 'Dinda Maharani', 'email' => 'dinda@student.telkomuniversity.ac.id', 'nim_nip' => '1301260007', 'program_studi' => 'Informatika'],
        ['name' => 'Farhan Akbar', 'email' => 'farhan@student.telkomuniversity.ac.id', 'nim_nip' => '1301260008', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Gita Anggraini', 'email' => 'gita@student.telkomuniversity.ac.id', 'nim_nip' => '1301260009', 'program_studi' => 'Informatika'],
        ['name' => 'Ilham Nugraha', 'email' => 'ilham@student.telkomuniversity.ac.id', 'nim_nip' => '1301260010', 'program_studi' => 'Informatika'],
        ['name' => 'Intan Permata', 'email' => 'intan@student.telkomuniversity.ac.id', 'nim_nip' => '1301260011', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Kevin Alfarizi', 'email' => 'kevin@student.telkomuniversity.ac.id', 'nim_nip' => '1301260012', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Luthfi Kurniawan', 'email' => 'luthfi@student.telkomuniversity.ac.id', 'nim_nip' => '1301260013', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Maya Puspitasari', 'email' => 'maya@student.telkomuniversity.ac.id', 'nim_nip' => '1301260014', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Naufal Hidayat', 'email' => 'naufal@student.telkomuniversity.ac.id', 'nim_nip' => '1301260015', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Putri Amelia', 'email' => 'putri@student.telkomuniversity.ac.id', 'nim_nip' => '1301260016', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Raka Bimantara', 'email' => 'raka@student.telkomuniversity.ac.id', 'nim_nip' => '1301260017', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Salsabila Putri', 'email' => 'salsabila@student.telkomuniversity.ac.id', 'nim_nip' => '1301260018', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Tegar Prakoso', 'email' => 'tegar@student.telkomuniversity.ac.id', 'nim_nip' => '1301260019', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Zahra Fadhilah', 'email' => 'zahra@student.telkomuniversity.ac.id', 'nim_nip' => '1301260020', 'program_studi' => 'Bisnis Digital'],
    ];

    /**
     * @var list<array{name: string, email: string, nim_nip: string, program_studi: string}>
     */
    private const DOSEN = [
        ['name' => 'Dimas Arunika, S.Kom., M.Kom.', 'email' => 'dimasarunika@telkomuniversity.ac.id', 'nim_nip' => '20990001', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Laras Senandika, S.T., M.T.', 'email' => 'larassenandika@telkomuniversity.ac.id', 'nim_nip' => '20990002', 'program_studi' => 'Informatika'],
        ['name' => 'Agus Santoso, S.Kom., M.Kom.', 'email' => 'agussantoso@telkomuniversity.ac.id', 'nim_nip' => '20990003', 'program_studi' => 'Informatika'],
        ['name' => 'Budi Hartono, S.T., M.T.', 'email' => 'budihartono@telkomuniversity.ac.id', 'nim_nip' => '20990004', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Citra Wulandari, S.Kom., M.Kom.', 'email' => 'citrawulandari@telkomuniversity.ac.id', 'nim_nip' => '20990005', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Dewi Anggraini, S.T., M.T.', 'email' => 'dewianggraini@telkomuniversity.ac.id', 'nim_nip' => '20990006', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Eko Prasetyo, S.Kom., M.Kom.', 'email' => 'ekoprasetyo@telkomuniversity.ac.id', 'nim_nip' => '20990007', 'program_studi' => 'Informatika'],
        ['name' => 'Fajar Nugroho, S.T., M.T.', 'email' => 'fajarnugroho@telkomuniversity.ac.id', 'nim_nip' => '20990008', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Galih Permana, S.Kom., M.Kom.', 'email' => 'galihpermana@telkomuniversity.ac.id', 'nim_nip' => '20990009', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Hani Pertiwi, S.T., M.T.', 'email' => 'hanipertiwi@telkomuniversity.ac.id', 'nim_nip' => '20990010', 'program_studi' => 'Informatika'],
        ['name' => 'Indra Saputra, S.Kom., M.Kom.', 'email' => 'indrasaputra@telkomuniversity.ac.id', 'nim_nip' => '20990011', 'program_studi' => 'Informatika'],
        ['name' => 'Joko Wirawan, S.T., M.T.', 'email' => 'jokowirawan@telkomuniversity.ac.id', 'nim_nip' => '20990012', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Kartika Sari, S.Kom., M.Kom.', 'email' => 'kartikasari@telkomuniversity.ac.id', 'nim_nip' => '20990013', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Laila Kusuma, S.T., M.T.', 'email' => 'lailakusuma@telkomuniversity.ac.id', 'nim_nip' => '20990014', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Miko Setiawan, S.Kom., M.Kom.', 'email' => 'mikosetiawan@telkomuniversity.ac.id', 'nim_nip' => '20990015', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Nanda Putri, S.T., M.T.', 'email' => 'nandaputri@telkomuniversity.ac.id', 'nim_nip' => '20990016', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Oki Wibowo, S.Kom., M.Kom.', 'email' => 'okiwibowo@telkomuniversity.ac.id', 'nim_nip' => '20990017', 'program_studi' => 'Informatika'],
        ['name' => 'Rina Maharani, S.T., M.T.', 'email' => 'rinamaharani@telkomuniversity.ac.id', 'nim_nip' => '20990018', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Suryo Wicaksono, S.Kom., M.Kom.', 'email' => 'suryowicaksono@telkomuniversity.ac.id', 'nim_nip' => '20990019', 'program_studi' => 'Bisnis Digital'],
        ['name' => 'Tia Oktaviani, S.T., M.T.', 'email' => 'tiaoktaviani@telkomuniversity.ac.id', 'nim_nip' => '20990020', 'program_studi' => 'Sistem Informasi'],
    ];

    /**
     * @var list<array{name: string, email: string, nim_nip: string, program_studi: string}>
     */
    private const KAPRODI = [
        ['name' => 'Kaprodi Sistem Informasi', 'email' => 'kaprodisisteminformasi@telkomuniversity.ac.id', 'nim_nip' => 'KAPRODI01', 'program_studi' => 'Sistem Informasi'],
        ['name' => 'Kaprodi Informatika', 'email' => 'kaprodiinformatika@telkomuniversity.ac.id', 'nim_nip' => 'KAPRODI02', 'program_studi' => 'Informatika'],
        ['name' => 'Kaprodi Bisnis Digital', 'email' => 'kaprodibisnisdigital@telkomuniversity.ac.id', 'nim_nip' => 'KAPRODI03', 'program_studi' => 'Bisnis Digital'],
    ];

    public function run(): void
    {
        $this->renameLegacyLecturerEmails();
        $this->renameLegacyKaprodiEmail();

        User::unguarded(function (): void {
            foreach (self::MAHASISWA as $mahasiswa) {
                $data = [
                    'name' => $mahasiswa['name'],
                    'password' => 'password',
                    'role' => 'mahasiswa',
                    'nim_nip' => $mahasiswa['nim_nip'],
                    'program_studi' => $mahasiswa['program_studi'],
                ];

                User::updateOrCreate(
                    ['email' => $mahasiswa['email']],
                    $data,
                );
            }

            foreach (self::DOSEN as $dosen) {
                User::updateOrCreate(
                    ['email' => $dosen['email']],
                    [
                        'name' => $dosen['name'],
                        'password' => 'password',
                        'role' => 'dosen',
                        'nim_nip' => $dosen['nim_nip'],
                        'program_studi' => $dosen['program_studi'],
                    ],
                );
            }

            foreach (self::KAPRODI as $kaprodi) {
                User::updateOrCreate(
                    ['email' => $kaprodi['email']],
                    [
                        'name' => $kaprodi['name'],
                        'password' => 'password',
                        'role' => 'kaprodi',
                        'nim_nip' => $kaprodi['nim_nip'],
                        'program_studi' => $kaprodi['program_studi'],
                    ],
                );
            }

            User::updateOrCreate(
                ['email' => 'adminhima@student.telkomuniversity.ac.id'],
                [
                    'name' => 'Admin HIMA',
                    'password' => 'password',
                    'role' => 'admin',
                    'nim_nip' => 'ADMIN001',
                ],
            );
        });
    }

    private function renameLegacyLecturerEmails(): void
    {
        foreach ([
            'dimas.arunika@telkomuniversity.ac.id' => 'dimasarunika@telkomuniversity.ac.id',
            'laras.senandika@telkomuniversity.ac.id' => 'larassenandika@telkomuniversity.ac.id',
        ] as $legacyEmail => $email) {
            $legacyUser = User::query()->where('email', $legacyEmail)->first();

            if ($legacyUser === null) {
                continue;
            }

            $existingUser = User::query()->where('email', $email)->first();

            if ($existingUser !== null && (int) $existingUser->getKey() !== (int) $legacyUser->getKey()) {
                throw new LogicException('Akun dosen '.$legacyEmail.' dan '.$email.' sudah sama-sama ada; rekonsiliasi diperlukan.');
            }

            $legacyUser->forceFill(['email' => $email])->save();
        }
    }

    private function renameLegacyKaprodiEmail(): void
    {
        $legacyEmail = 'kaprodi@telkomuniversity.ac.id';
        $email = 'kaprodisisteminformasi@telkomuniversity.ac.id';
        $legacyUser = User::query()->where('email', $legacyEmail)->first();

        if ($legacyUser === null) {
            return;
        }

        $existingUser = User::query()->where('email', $email)->first();

        if ($existingUser !== null && (int) $existingUser->getKey() !== (int) $legacyUser->getKey()) {
            throw new LogicException('Akun Kaprodi '.$legacyEmail.' dan '.$email.' sudah sama-sama ada; rekonsiliasi diperlukan.');
        }

        $legacyUser->forceFill(['email' => $email])->save();
    }
}
