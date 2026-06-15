<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Question;
use App\Models\QuizResult;

class DashboardController extends Controller
{
    public function index()
    {
        $tab     = request('tab', 'questions');
        $modules = Module::orderBy('id')->get();

        $selectedMod = (int) request('module', $modules->first()?->id ?? 0);

        $questions = Question::with('options')
            ->where('module_id', $selectedMod)
            ->orderBy('id')
            ->get();

        // Edit soal
        $editQ = null;
        if (request()->has('edit_q')) {
            $editQ = Question::with('options')->find((int) request('edit_q'));
        }

        // Edit modul (inline — seperti edit quiz)
        $editMod = null;
        if (request()->has('edit_mod')) {
            $editMod = Module::find((int) request('edit_mod'));
        }

        $quizResults = QuizResult::with(['user', 'module'])->latest()->get();

        return view('mentor.dashboard', compact(
            'tab', 'modules', 'selectedMod',
            'questions', 'editQ', 'editMod', 'quizResults',
        ));
    }
}
