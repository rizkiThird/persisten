<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Latihan;
use App\Models\LatihanQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\SystemLog;
use Illuminate\Support\Facades\Auth;

class AdminLatihanController extends Controller
{
    public function index(Request $request)
    {
        $query = Latihan::withCount('questions');

        if ($request->has('subtes') && $request->subtes != '') {
            $query->where('subtes', $request->subtes);
        }

        $latihans = $query->orderBy('created_at', 'desc')->get();

        $trash = Latihan::onlyTrashed()
            ->withCount('questions')
            ->latest()
            ->get();

        $allLatihan = Latihan::withCount('questions')->latest()->get();
        $historyData = Latihan::onlyTrashed()->withCount('questions')->latest()->get();

        $subtesMap = [
            'Penalaran Umum' => 'PU',
            'Pengetahuan & Pemahaman Umum' => 'PPU',
            'Pemahaman Bacaan & Menulis' => 'PBM',
            'Pengetahuan Kuantitatif' => 'PK',
            'Penalaran Matematika' => 'PM',
            'Literasi Bahasa Indonesia' => 'LBI',
            'Literasi Bahasa Inggris' => 'LBE',
        ];

        return view('admin.latihan.index', compact('latihans', 'trash', 'allLatihan', 'subtesMap', 'historyData'));
    }

    private function logAktivitas($aksi, $judul, $deskripsi, $status = 'active')
    {
        $fixJudul = $judul ?? 'Aktivitas Latihan';

        SystemLog::create([
            'id_pengguna' => Auth::id(),
            'category'    => $aksi,
            'title'       => $fixJudul,
            'description' => $deskripsi,
            'status'      => $status,
        ]);
    }

    public function edit($id)
    {
        $latihans = Latihan::with('questions')->findOrFail($id);

        $questions = $latihans->questions->map(function ($q) {
            return [
                'id' => $q->id,
                'materi' => $q->materi,
                'gambar' => $q->gambar,
                'subtes' => $q->subtes,
                'pertanyaan' => $q->pertanyaan,

                'opsi_a' => $q->opsi_a,
                'opsi_b' => $q->opsi_b,
                'opsi_c' => $q->opsi_c,
                'opsi_d' => $q->opsi_d,
                'opsi_e' => $q->opsi_e,

                'jawaban_benar' => $q->jawaban_benar,
                'pembahasan' => $q->pembahasan ?? null,

                'status' => 'original'
            ];
        });


        return view('admin.latihan.edit', compact('latihans', 'questions'));
    }

    public function update(Request $request, $id)
    {
        $latihans = Latihan::findOrFail($id);

        $latihans->update([
            'durasi' => $request->durasi ?? $latihans->durasi,
            'materi' => $request->materi ?? $latihans->materi,
            'video_url' => $request->video_url ?? $latihans->video_url,
            'subtes' => $request->subtes ?? $latihans->subtes,
        ]);


        if ($request->filled('questions_json')) {

            $questions = json_decode($request->questions_json, true);

            foreach ($questions as $q) {

                $question = $latihans->questions()->where('id', $q['id'])->first();

                if ($question) {
                    $gambarPath = $question->gambar;


                    if (!empty($q['gambar']) && str_starts_with($q['gambar'], 'data:image')) {

                        if (preg_match('/^data:image\/(\w+);base64,/', $q['gambar'], $type)) {

                            $extension = strtolower($type[1]);
                            if (!in_array($extension, ['png', 'jpg', 'jpeg', 'webp'])) {
                                $extension = 'png';
                            }

                            $imageData = substr($q['gambar'], strpos($q['gambar'], ',') + 1);
                            $imageData = base64_decode($imageData);

                            if ($imageData !== false) {

                                $imageName = 'soal_' . uniqid() . '.' . $extension;

                                Storage::disk('public')->put('latihan/' . $imageName, $imageData);

                                $gambarPath = 'latihan/' . $imageName;
                            }
                        }
                    } elseif (!empty($q['gambar']) && filter_var($q['gambar'], FILTER_VALIDATE_URL)) {

                        $gambarPath = $q['gambar'];
                    }

                    $question->update([
                        'materi' => $q['materi'] ?? null,
                        'subtes' => $q['subtes'] ?? null,
                        'pertanyaan' => $q['pertanyaan'],
                        'gambar' => $gambarPath,

                        'opsi_a' => $q['opsi_a'],
                        'opsi_b' => $q['opsi_b'],
                        'opsi_c' => $q['opsi_c'],
                        'opsi_d' => $q['opsi_d'],
                        'opsi_e' => $q['opsi_e'],

                        'jawaban_benar' => $q['jawaban_benar'],
                        'pembahasan' => $q['pembahasan'] ?? null,
                    ]);
                }
            }
        }

        $this->logAktivitas('UPDATE LATIHAN', $latihans->judul, "Admin memperbarui data latihan");

        return redirect()
            ->route('admin.latihan.index')
            ->with('success', 'Latihan berhasil diperbarui!');
    }

    public function create()
    {
        $lastSet = Latihan::max('set_ke');
        $nextSet = $lastSet ? $lastSet + 1 : 1;

        return view('admin.latihan.create', compact('nextSet'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subtes' => 'required',
            'durasi' => 'required|integer',
            'materi' => 'nullable',
            'video_url' => 'nullable',
            'questions_json' => 'required'
        ]);

        $questions = json_decode($request->questions_json, true);

        if (!$questions || count($questions) < 20) {
            return back()->with('error', 'Harus mengisi minimal 20 soal!');
        }

        $lastSet = Latihan::where('subtes', $request->subtes)
            ->max('set_ke');

        $setKe = $lastSet ? $lastSet + 1 : 1;

        $latihan = Latihan::create([
            'judul'        => "Latihan " . $request->subtes . " Set $setKe",
            'subtes'       => $request->subtes,
            'set_ke'       => $setKe,
            'durasi'       => $request->durasi,
            'materi'       => $request->materi,
            'video_url'    => $request->video_url,
            'is_active'    => true,
            'is_published' => true,
        ]);

        foreach ($questions as $q) {

            $gambarPath = null;

            if (!empty($q['gambar']) && str_starts_with($q['gambar'], 'data:image')) {

                if (preg_match('/^data:image\/(\w+);base64,/', $q['gambar'], $type)) {

                    $extension = strtolower($type[1]);
                    if (!in_array($extension, ['png', 'jpg', 'jpeg', 'webp'])) {
                        $extension = 'png';
                    }

                    $imageData = substr($q['gambar'], strpos($q['gambar'], ',') + 1);
                    $imageData = base64_decode($imageData);

                    if ($imageData !== false) {
                        $imageName = 'soal_' . uniqid() . '.' . $extension;

                        Storage::disk('public')->put('latihan/' . $imageName, $imageData);

                        $gambarPath = 'latihan/' . $imageName;
                    }
                }
            } elseif (!empty($q['gambar']) && filter_var($q['gambar'], FILTER_VALIDATE_URL)) {
                $gambarPath = $q['gambar'];
            }

            $latihan->questions()->create([
                'materi' => $q['materi'] ?? null,
                'gambar' => $gambarPath,
                'pertanyaan' => $q['pertanyaan'],

                'opsi_a' => $q['opsi_a'],
                'opsi_b' => $q['opsi_b'],
                'opsi_c' => $q['opsi_c'],
                'opsi_d' => $q['opsi_d'],
                'opsi_e' => $q['opsi_e'],

                'jawaban_benar' => $q['jawaban_benar'],
                'pembahasan' => $q['pembahasan'] ?? null,
            ]);
        }

        $this->logAktivitas('TAMBAH LATIHAN', $latihan->judul, "Admin menambahkan set latihan baru");
        return redirect()
            ->route('admin.latihan.index')
            ->with('success', 'Set Latihan berhasil dipublish!');
    }

    public function destroy($id)
    {
        $latihan = Latihan::findOrFail($id);
        $deletedSetNumber = $latihan->set_ke;
        $judulLatihan = $latihan->judul;

        $latihan->delete();

        SystemLog::where('title', $judulLatihan)->update(['status' => 'deleted']);

        Latihan::where('set_ke', '>', $deletedSetNumber)->decrement('set_ke');

        return redirect()
            ->route('admin.latihan.index')
            ->with('success', 'Latihan dipindahkan ke sampah dan urutan diperbarui.');
    }

    public function restore($id)
    {
        $latihan = Latihan::onlyTrashed()->findOrFail($id);

        SystemLog::where('title', $latihan->judul)->update(['status' => 'active']);

        $lastSet = Latihan::max('set_ke');
        $newSet = $lastSet ? $lastSet + 1 : 1;

        $latihan->restore();
        $latihan->update([
            'set_ke' => $newSet
        ]);

        return redirect()
            ->route('admin.latihan.index')
            ->with('success', 'Latihan berhasil dipulihkan sebagai Set terakhir.');
    }


    public function forceDelete($id)
    {
        $latihan = Latihan::onlyTrashed()->findOrFail($id);

        foreach ($latihan->questions as $q) {
            if ($q->materi && Storage::disk('public')->exists($q->materi)) {
                Storage::disk('public')->delete($q->materi);
            }
        }

        SystemLog::where('title', $latihan->judul)->delete();

        $latihan->forceDelete();

        return redirect()
            ->route('admin.latihan.index')
            ->with('success', 'Latihan dihapus permanen.');
    }

    public function toggle($id)
    {
        $latihan = Latihan::findOrFail($id);

        $latihan->update([
            'is_active' => !$latihan->is_active
        ]);

        $status = $latihan->is_active ? 'Mengaktifkan' : 'Menyembunyikan';
        $this->logAktivitas('TOGGLE LATIHAN', $latihan->judul, "Admin $status akses latihan");

        return back()->with('success', 'Status latihan berhasil diubah!');
    }
}
