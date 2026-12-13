<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\BidangKeahlian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    /**
     * Menampilkan profil mahasiswa.
     */
    public function index()
    {
        $mahasiswa = auth()->user();

        abort_unless($mahasiswa && $mahasiswa->role === 'mahasiswa', 403);

        $mahasiswa->loadMissing('programStudi');
        $programStudiLabel = $mahasiswa->programStudi
            ? $mahasiswa->programStudi->nama_prodi.' ('.$mahasiswa->programStudi->jenjang.')'
            : $mahasiswa->program_studi;

        return view('mahasiswa.profil.index', [
            'mahasiswa' => $mahasiswa,
            'programStudiLabel' => $programStudiLabel,
            'availableTags' => BidangKeahlian::orderBy('nama_bidang')
                ->pluck('nama_bidang')
                ->toArray(),
            'selectedTags' => $mahasiswa->minatBidang()
                ->pluck('nama_bidang')
                ->toArray(),
        ]);
    }

    /**
     * Memperbarui bidang minat mahasiswa.
     */
    public function update(Request $request)
    {
        $mahasiswa = $request->user();

        abort_unless($mahasiswa && $mahasiswa->role === 'mahasiswa', 403);

        $tags = $request->input('tags', []);

        if (is_array($tags)) {
            $tags = array_map(function ($tag) {
                return is_string($tag)
                    ? trim(preg_replace('/\s+/', ' ', $tag))
                    : $tag;
            }, $tags);
        }

        $request->merge(['tags' => $tags]);

        $validated = $request->validate([
            'tags' => [
                'nullable',
                'array',
            ],
            'tags.*' => [
                'required',
                'string',
                'max:100',
                'distinct:ignore_case',
            ],
        ], [
            'tags.*.required' => 'Tag bidang minat tidak boleh kosong.',
            'tags.*.max' => 'Nama bidang minat maksimal 100 karakter.',
            'tags.*.distinct' => 'Bidang minat tidak boleh dipilih dua kali.',
        ]);

        DB::transaction(function () use ($mahasiswa, $validated) {
            $tagIds = [];

            foreach ($validated['tags'] ?? [] as $namaTag) {
                $tag = BidangKeahlian::firstOrCreate([
                    'nama_bidang' => $namaTag,
                ]);

                $tagIds[] = $tag->bidang_keahlian_id;
            }

            $mahasiswa->minatBidang()->sync($tagIds);
        });

        return redirect()
            ->route('mahasiswa.profil.index')
            ->with('success', 'Profil dan bidang minat berhasil diperbarui.');
    }
}
