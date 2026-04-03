<?php

namespace App\Http\Controllers;

use App\Models\IntruksiTryout;
use Illuminate\Http\Request;

class IntruksiTryoutController extends Controller
{
    public function index()
    {
        return view('tryout.intruksi');
    }
}
