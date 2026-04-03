<?php

namespace App\Http\Controllers;

use App\Models\Ranking;
use Illuminate\Http\Request;

class RankingController extends Controller
{

    public function index()
    {
        return view('tryout.ranking');
    }
}
