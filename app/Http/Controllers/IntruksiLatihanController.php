<?php

namespace App\Http\Controllers;

use App\Models\IntruksiLatihan;
use Illuminate\Http\Request;

class IntruksiLatihanController extends Controller
{
    public function index()
    {
        return view('latihan.intruksi');
    }
}
