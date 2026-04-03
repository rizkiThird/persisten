<?php

namespace App\Http\Controllers;

use App\Models\IntruksiKuis;
use App\Models\Kuis;
use Illuminate\Http\Request;

class IntruksiKuisController extends Controller
{
    public function index($id)
    {
        $kuis = Kuis::findOrFail($id);

        return view('peserta.kuis.intruksi', compact('kuis'));
    }
}
