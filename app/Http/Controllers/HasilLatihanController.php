<?php

namespace App\Http\Controllers;

use App\Models\HasilLatihan;
use Illuminate\Http\Request;

class HasilLatihanController extends Controller
{
    public function index()
    {
        return view('latihan.hasil');
    }
}
