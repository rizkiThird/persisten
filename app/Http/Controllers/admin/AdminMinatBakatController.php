<?php

namespace App\Http\Controllers\admin;

use App\Models\admin\AdminMinatBakat;
use App\Models\MinatBakatKategori;
use App\Models\MinatBakatPartisipan;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MinatBakatSoal;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\SystemLog;
use Illuminate\Support\Facades\Auth;

class AdminMinatBakatController extends Controller
{
    public function index()
{
    $categories = MinatBakatKategori::withCount('soals')
        ->latest('updated_at') 
        ->get(); 
        
    $participants = MinatBakatPartisipan::latest()->get();
    
    $trashedCategories = MinatBakatKategori::onlyTrashed()
        ->latest('deleted_at')
        ->get();

    return view('admin.minatBakat.index', compact('categories', 'participants', 'trashedCategories'));
}

    private function logAktivitas($aksi, $judul, $deskripsi, $status = 'active')
    {
        $fixJudul = $judul ?? 'Aktivitas Minat Bakat';
        SystemLog::create([
            'id_pengguna' => Auth::id(),
            'category'    => $aksi,
            'title'       => $fixJudul, 
            'description' => $deskripsi,
            'status'      => $status,
        ]);
    }

        public function store(Request $request)
        {
            $request->validate([
                'name' => 'required|string',
                'description' => 'required|string',
                'color' => 'required'
            ]);

            $category = MinatBakatKategori::create([
                'name' => $request->name,
                'color' => $request->color,
                'description' => $request->description,
                'soal' => 0
            ]);

            $this->logAktivitas('TAMBAH MINAT BAKAT', $category->name, "Admin menambah kategori minat bakat baru");

            return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
        }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
        'description' => 'required|string',
        'color' => 'required'
        ]);

        $kategori = MinatBakatKategori::findOrFail($id);
        $kategori->update([
            'name' => $request->name,
            'description' => $request->description,
            'color' => $request->color
        ]);

        $this->logAktivitas('UPDATE MINAT BAKAT', $kategori->name, "Admin memperbarui deskripsi/warna kategori");

        return redirect()->back()->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        $category = MinatBakatKategori::find($id);
        if ($category) {
            $namaKategori = $category->name;
            // Soft delete soal terkait agar sinkron di history
            MinatBakatSoal::where('kategori_name', $namaKategori)->delete();
            $category->delete();
            
            $this->logAktivitas('HAPUS MINAT BAKAT', $namaKategori, "Admin menghapus kategori ke history", 'deleted');
           return redirect()->back()->with('success', 'Kategori dipindahkan ke history');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan');
    }

    public function restore($id)
{
    $category = MinatBakatKategori::onlyTrashed()->find($id);
    if ($category) {
        MinatBakatSoal::onlyTrashed()->where('kategori_name', $category->name)->restore();
        
        $category->restore();
        $category->touch(); 

        return redirect()->back()->with('success', 'Kategori berhasil dipulihkan');
    }
    return redirect()->back()->with('error', 'Data tidak ditemukan');
}

    public function forceDelete($id)
    {
        $category = MinatBakatKategori::onlyTrashed()->find($id);
        if ($category) {
            // Hapus permanen soal terkait
            MinatBakatSoal::onlyTrashed()->where('kategori_name', $category->name)->forceDelete();
            $category->forceDelete();
           return redirect()->back()->with('success', 'Kategori berhasil dihapus permanen');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan');
    }

    public function manajemenSoal(Request $request) 
    {
        $categoryName = $request->query('category', 'Umum');
        $questions = MinatBakatSoal::where('kategori_name', $categoryName)->latest()->get();

        $allCategories = MinatBakatKategori::select('name')->pluck('name');


        return view('admin.minatBakat.soal', compact('questions', 'categoryName', 'allCategories'));
    }

    public function storeSoal(Request $request)
    {
        $request->validate(['text' => 'required', 'category' => 'required']);
        $soal = MinatBakatSoal::create([
            'kategori_name' => $request->category,
            'text' => $request->text
        ]);
        return response()->json($soal);
    }

    public function destroySoal($id)
    {
        MinatBakatSoal::destroy($id);
        return response()->json(['success' => true]);
    }

    public function restoreSoal(Request $request)
{
    try {
        // Validasi data yang dikirim dari Alpine.js
        $request->validate([
            'text' => 'required',
            'category' => 'required'
        ]);

        // Simpan kembali ke database
        $soal = MinatBakatSoal::create([
            'kategori_name' => $request->category,
            'text' => $request->text
        ]);

        // Mengembalikan data soal dalam bentuk JSON (PENTING untuk Alpine.js)
        return response()->json($soal);
        
    } catch (\Exception $e) {
        return response()->json(['error' => 'Gagal memulihkan data'], 500);
    }
}

    public function exportPartisipan()
    {
        $fileName = 'laporan-partisipan-' . date('Y-m-d') . '.csv';
        $participants = MinatBakatPartisipan::all();
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];
        $columns = ['ID', 'Nama', 'Hasil', 'Tanggal'];
        $callback = function() use($participants, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($participants as $p) {
                fputcsv($file, [$p->id, $p->name, $p->hasil, $p->created_at]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function resetPartisipan()
    {
        MinatBakatPartisipan::truncate();
        DB::table('hasil_minat_bakats')->truncate();
        $this->logAktivitas('RESET DATA MINAT BAKAT', 'Database Partisipan', 'Admin membersihkan seluruh data hasil tes minat bakat peserta', 'deleted');
        return back()->with('success', 'Semua data peserta dan hasil berhasil direset!');
    }

    public function generatePdf($id)
    {
        $participant = MinatBakatPartisipan::findOrFail($id);
        $hasilTable = DB::table('hasil_minat_bakats')->where('id', $id)->first();
        $top_categories = [];
        if ($hasilTable) {
            $top_names = [$hasilTable->top_1, $hasilTable->top_2, $hasilTable->top_3];
            foreach ($top_names as $name) {
                if (!empty($name)) {
                    $catInfo = MinatBakatKategori::where('name', 'like', trim($name))->first();
                    $top_categories[] = (object)[
                        'name' => strtoupper($name),
                        'description' => $catInfo->description ?? "Memiliki potensi yang sangat baik pada bidang " . strtoupper($name) . "."
                    ];
                }
            }
        }
        $data = [
            'nama' => $participant->name,
            'tanggal' => $participant->created_at->format('d F Y'),
            'hasil' => strtoupper($participant->hasil),
            'top_categories' => $top_categories
        ];
        $pdf = Pdf::loadView('admin.minatBakat.cetak_pdf', $data);
        return $pdf->stream('Laporan_'.$participant->name.'.pdf');
    }

    public function importSoalBulk(Request $request)
{
    try {
        $rows = $request->data;
        $mode = $request->mode;
        $currentCategory = trim($request->current_category);
        
        $categoriesFromDb = MinatBakatKategori::pluck('name')->toArray();
        $validCategoriesLower = array_map(fn($item) => strtolower(trim($item)), $categoriesFromDb);
        $categoryMap = array_combine($validCategoriesLower, $categoriesFromDb);

        $count = 0;
        DB::beginTransaction();

        foreach ($rows as $index => $row) {
            if (empty($row) || !isset($row[0])) continue;

            $pertanyaan = null;
            $kategoriRaw = null;

            if ($mode === 'single') {
                $pertanyaan = $row[0] ?? ($row[1] ?? null);
                $kategoriRaw = $currentCategory;
            } else {
                $kategoriRaw = $row[0] ?? null;
                $pertanyaan = $row[1] ?? null;
            }

            $cleanPertanyaan = trim(preg_replace('/\s+/', ' ', (string)$pertanyaan));
            $cleanKategori = strtolower(trim((string)$kategoriRaw));

            $isHeader = in_array(strtolower($cleanPertanyaan), ['pertanyaan', 'soal', 'no', 'nama', 'text']);
            $isTooShort = strlen($cleanPertanyaan) < 8;
            
            if (
                $cleanPertanyaan !== '' && 
                !$isHeader && 
                !$isTooShort && 
                isset($categoryMap[$cleanKategori])
            ) {
                $exists = MinatBakatSoal::where('text', $cleanPertanyaan)
                            ->where('kategori_name', $categoryMap[$cleanKategori])
                            ->exists();

                if (!$exists) {
                    MinatBakatSoal::create([
                        'text' => $cleanPertanyaan,
                        'kategori_name' => $categoryMap[$cleanKategori]
                    ]);
                    $count++;
                }
            }
        }

        DB::commit();

        if ($count > 0) {
            return response()->json([
                'success' => true,
                'message' => "Berhasil mengimpor $count soal."
            ], 200);
        } else {
            // Notifikasi jika tidak ada data yang masuk
            return response()->json([
                'success' => false,
                'message' => "Gagal mengimpor soal! Periksa kembali format file atau kategori."
            ], 422);
        }

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false, 
            'message' => 'Terjadi kesalahan sistem.'
        ], 500);
    }
}
}