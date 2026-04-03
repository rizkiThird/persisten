<?php

namespace App\Http\Controllers;

use App\Models\Kuis;
use App\Models\HasilKuis;
use App\Services\XpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KuisController extends Controller
{
    public function index()
    {
        $allKuis = Kuis::withCount('questions')
            ->with(['hasil' => function ($query) {
                $query->where('user_id', Auth::id());
            }])
            ->where('is_active', true)
            ->orderBy('set_ke', 'asc')
            ->paginate(6);

        return view('kuis.index', compact('allKuis'));
    }


    public function intruksi($id)
    {
        $kuis = Kuis::withCount('questions')->findOrFail($id);

        return view('kuis.intruksi', compact('kuis'));
    }


    public function kerjakan($id)
    {
        $kuis = Kuis::with('questions')->findOrFail($id);
        return view('kuis.soal', compact('kuis'));
    }


    public function submit(Request $request, $id)
    {
        $kuis = Kuis::with('questions')->findOrFail($id);

        $jawabanUser = json_decode($request->input('jawaban'), true) ?? [];

        $benar = 0;
        $salah = 0;
        $kosong = 0;
        $detailHasil = [];

        foreach ($kuis->questions as $q) {
            $userAns = $jawabanUser[$q->id] ?? null;

            if (empty($userAns)) {
                $kosong++;
                $status = 'kosong';
            } elseif (strtolower($userAns) == strtolower($q->jawaban_benar)) {
                $benar++;
                $status = 'benar';
            } else {
                $salah++;
                $status = 'salah';
            }

            $detailHasil[] = [
                'pertanyaan' => $q->pertanyaan,
                'jawaban_user' => $userAns,
                'kunci' => $q->jawaban_benar,
                'status' => $status
            ];
        }

        $totalSoal = $kuis->questions->count();
        $skor = ($totalSoal > 0) ? ($benar / $totalSoal) * 100 : 0;


        HasilKuis::updateOrCreate(
            ['user_id' => Auth::id(), 'kuis_id' => $id],
            [
                'benar'  => $benar,
                'salah'  => $salah,
                'kosong' => $kosong,
                'skor'   => round($skor),
            ]
        );

        session(['terakhir_kuis' => [
            'kuis_id' => $id,
            'benar'   => $benar,
            'salah'   => $salah,
            'kosong'  => $kosong,
            'detail'  => $detailHasil,
            'skor'    => round($skor)
        ]]);

        $xpService = new XpService();
        $xpService->addXp(Auth::user(), 'kuis', 20);

        return redirect()->route('kuis.hasil', $id)->with('success', 'Kuis selesai +20 XP');
    }


    public function hasil($id)
    {
        $kuis = Kuis::findOrFail($id);
        $hasil = session('terakhir_kuis');

        if (!$hasil || $hasil['kuis_id'] != $id) {
            $dbHasil = HasilKuis::where('user_id', Auth::id())
                ->where('kuis_id', $id)
                ->first();

            if (!$dbHasil) return redirect()->route('kuis.index');

            $hasil = [
                'kuis_id' => $dbHasil->kuis_id,
                'benar'   => $dbHasil->benar,
                'salah'   => $dbHasil->salah,
                'kosong'  => $dbHasil->kosong,
                'skor'    => $dbHasil->skor,
                'detail'  => []
            ];
        }

        return view('kuis.hasil', compact('kuis', 'hasil'));
    }
}
