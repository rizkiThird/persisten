<?php

namespace App\Http\Controllers;

use App\Models\HasilTryout;
use Illuminate\Http\Request;

class HasilTryoutController extends Controller
{
    public function index()
    {
        return view('tryout.hasil');
    }
}
