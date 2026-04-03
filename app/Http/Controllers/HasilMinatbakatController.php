<?php

namespace App\Http\Controllers;

use App\Models\HasilMinatbakat;
use Illuminate\Http\Request;

class HasilMinatbakatController extends Controller
{
    public function index()
    {
        return view('minatbakat.hasil');
    }
}
