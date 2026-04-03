<?php

namespace App\Http\Controllers;

use App\Models\JedaTryout;
use Illuminate\Http\Request;

class JedaTryoutController extends Controller
{
    public function index()
    {
        return view('tryout.jeda');
    }
}
