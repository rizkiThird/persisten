<?php

namespace App\Http\Controllers;

use App\Models\Kuis;
use App\Models\SoalKuis;
use Illuminate\Http\Request;

class SoalKuisController extends Controller
{

    public function index($id)
    {
        $kuis = Kuis::with(['questions'])->findOrFail($id);

        $totalSoal = $kuis->questions->count();

        return view('kuis.soal', compact('kuis', 'totalSoal'));
    }
}
