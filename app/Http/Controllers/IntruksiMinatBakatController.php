<?php

namespace App\Http\Controllers;

use App\Models\IntruksiMinatBakat;
use Illuminate\Http\Request;

class IntruksiMinatBakatController extends Controller
{
    public function index()
    {
        return view('minatbakat.intruksi');
    }
}
