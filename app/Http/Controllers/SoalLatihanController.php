<?php

namespace App\Http\Controllers;

use App\Models\SoalLatihan;
use Illuminate\Http\Request;

class SoalLatihanController extends Controller
{

    public function index()
    {
        return view('latihan.soal');
    }
}
