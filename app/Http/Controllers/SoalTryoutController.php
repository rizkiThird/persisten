<?php

namespace App\Http\Controllers;

use App\Models\SoalTryout;
use Illuminate\Http\Request;

class SoalTryoutController extends Controller
{

    public function index()
    {
        return view('tryout.soal');
    }
}
