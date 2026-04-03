<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use Illuminate\Http\Request;

class HasilKuisController extends Controller
{
    public function index()
    {
        return view('kuis.hasil');
    }
}
