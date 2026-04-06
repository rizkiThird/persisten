<?php

namespace App\Http\Controllers;

use App\Models\Streak;
use App\Models\StreakCharacter;
use App\Models\UserXpLog;
use App\Services\XpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StreakController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $xpService = new XpService();

        $xpService->checkStreakExpired($user);

        $character = $xpService->getCurrentCharacter($user);


        $todayXp = UserXpLog::where('user_id', $user->id)
            ->whereDate('xp_date', today())
            ->sum('xp');

        $targetXp = 140;

        $xpPercent = min(100, ($todayXp / $targetXp) * 100);



        $loginDone = false;

        if (!$user->skip_login_xp_until || now()->gte($user->skip_login_xp_until)) {
            $loginDone = UserXpLog::where('user_id', $user->id)
                ->where('source', 'login')
                ->whereDate('xp_date', today())
                ->exists();
        }

        $kuisDone = UserXpLog::where('user_id', $user->id)
            ->where('source', 'kuis')
            ->whereDate('xp_date', today())
            ->exists();

        $latihanDone = UserXpLog::where('user_id', $user->id)
            ->where('source', 'latihan')
            ->whereDate('xp_date', today())
            ->exists();

        $tryoutDone = UserXpLog::where('user_id', $user->id)
            ->where('source', 'tryout')
            ->whereDate('xp_date', today())
            ->exists();

        $userLevel = $user->level;

        $currentStreak = StreakCharacter::where('min_level', '<=', $userLevel)
            ->orderByDesc('min_level')
            ->first();


        if (!$currentStreak) {
            $currentStreak = StreakCharacter::where('is_default', true)->first();
        }

        $nextEvolution = StreakCharacter::where('min_level', '>', $userLevel)
            ->orderBy('min_level', 'ASC')
            ->first();

        $userHasNextEvolution = false;

        if ($nextEvolution) {
            $userHasNextEvolution = $userLevel < $nextEvolution->min_level;
        }

        return view('streak.index', compact(
            'user',
            'todayXp',
            'xpPercent',
            'loginDone',
            'kuisDone',
            'latihanDone',
            'tryoutDone',
            'userLevel',
            'currentStreak',
            'nextEvolution',
            'userHasNextEvolution',
            'character'
        ));
    }

    public function restore()
    {
        $user = Auth::user();
        $xpService = new \App\Services\XpService();

        $restored = $xpService->restoreStreak($user);

        if ($restored) {
            return back()->with('success', 'Streak berhasil dipulihkan!');
        }

        return back()->with('error', 'Pemulihan hanya bisa 1x per bulan.');
    }
}
