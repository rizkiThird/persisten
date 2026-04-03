<?php

namespace App\Http\Controllers;

use App\Models\AdminTryout;
use App\Models\Beranda;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\StreakCharacter;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\XpService;

class BerandaController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $user = Auth::user();

        $activeTryoutsQuery = AdminTryout::where('is_active', true);

        $activeTryoutsIds = (clone $activeTryoutsQuery)
            ->orderBy('id', 'asc')
            ->pluck('id')
            ->toArray();

        $userResults = DB::table('tryout_jawaban_peserta')
            ->join('soal_tryouts', 'tryout_jawaban_peserta.soal_id', '=', 'soal_tryouts.id')
            ->join('tryout_categories', 'soal_tryouts.category_id', '=', 'tryout_categories.id')
            ->where('tryout_jawaban_peserta.user_id', $user->id)
            ->distinct()
            ->pluck('tryout_categories.admin_tryout_id')
            ->toArray();

        $tos = (clone $activeTryoutsQuery)
            ->orderBy('id', 'desc')
            ->take(3)
            ->get()
            ->map(function ($to) use ($now, $user, $activeTryoutsIds, $userResults) {

                $index = array_search($to->id, $activeTryoutsIds);
                $to->nomor_urut = ($index !== false) ? ($index + 1) : null;

                $to->sudah_dikerjakan = in_array($to->id, $userResults);

                $hasTarget = DB::table('user_target_tryouts')
                    ->where('user_id', $user->id)
                    ->exists();

                $to->is_locked = !$hasTarget;

                $to->is_open = ($to->tanggal <= $now && $to->tanggal_akhir >= $now) && !$to->sudah_dikerjakan;

                return $to;
            });

        $xpService = new \App\Services\XpService();
        $xpService->checkStreakExpired($user);
        $character = $xpService->getCurrentCharacter($user);
        $setting = \App\Models\Setting::first();
        $snbtDate = $setting->snbt_date ?? null;

        return view('beranda', compact('setting', 'snbtDate', 'tos', 'character'));
    }
}
