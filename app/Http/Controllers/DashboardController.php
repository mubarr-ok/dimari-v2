<?php

namespace App\Http\Controllers;

use App\Helpers\WeekHelper;
use App\Models\Module;
use App\Models\ModuleCompletion;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $userId = auth()->id();
        $monday = WeekHelper::thisWeekMonday();

        $modules      = Module::orderBy('id')->get();
        $totalModules = $modules->count();

        $doneIds = ModuleCompletion::where('user_id', $userId)
            ->whereDate('week_start', $monday)
            ->pluck('module_id')
            ->map(fn($id) => (int) $id)
            ->toArray();

        $completedCount = count($doneIds);

        $weekScore = QuizResult::where('user_id', $userId)
            ->whereDate('week_start', $monday)
            ->sum('score');

        $leaderboard = QuizResult::select('user_id', DB::raw('SUM(score) as total_score'))
            ->with('user')
            ->whereDate('week_start', $monday)
            ->groupBy('user_id')
            ->orderByDesc('total_score')
            ->take(10)
            ->get()
            ->map(fn($item) => (object)[
                'user_id'     => $item->user_id,
                'username'    => $item->user->username ?? '-',
                'total_score' => $item->total_score,
            ]);

        return view('dashboard', compact(
            'modules', 'totalModules', 'completedCount', 'doneIds',
            'weekScore', 'leaderboard'
        ));
    }
}
