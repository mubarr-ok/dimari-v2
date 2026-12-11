<?php
namespace App\Http\Controllers;

use App\Helpers\WeekHelper;
use App\Models\Module;
use App\Models\ModuleCompletion;
use App\Models\Option;
use App\Models\Question;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $userId  = auth()->id();
        $monday  = WeekHelper::thisWeekMonday();
        $modules = Module::orderBy('id')->get();

        abort_if($modules->isEmpty(), 404, 'Belum ada modul yang tersedia.');

        $selectedId   = $request->integer('module', $modules->first()?->id);
        $activeModule = $modules->firstWhere('id', $selectedId) ?? $modules->first();

        $completedIds = ModuleCompletion::where('user_id', $userId)
            ->whereDate('week_start', $monday)
            ->pluck('module_id')
            ->map(fn($id) => (int)$id)
            ->toArray();

        $hasCompleted = in_array((int)$activeModule->id, $completedIds);

        $quizResult = QuizResult::where('user_id', $userId)
            ->where('module_id', $activeModule->id)
            ->whereDate('week_start', $monday)
            ->first();

        $hasQuiz    = (bool)$quizResult;
        $reviewMode = $hasQuiz && $request->has('review');

        // Review: tampilkan SEMUA soal yang pernah di-load (dari session atau dari answers_json)
        $reviewQuestions = collect();
        if ($hasQuiz && $reviewMode && $quizResult) {
            $savedAnswers = $quizResult->answers_json ?? [];
            $sessionKey   = "quiz_{$userId}_{$activeModule->id}_questions";

            // Coba ambil dari session (jika masih ada)
            $sessionQIds = session($sessionKey, []);

            if (!empty($sessionQIds)) {
                $reviewQuestions = Question::where('module_id', $activeModule->id)
                    ->whereIn('id', $sessionQIds)
                    ->with('options')
                    ->get();
            } elseif (!empty($savedAnswers)) {
                // Fallback: ambil dari answered questions
                $reviewQuestions = Question::where('module_id', $activeModule->id)
                    ->whereIn('id', array_keys($savedAnswers))
                    ->with('options')
                    ->get();
            }
        }

        // Load soal untuk quiz aktif
        $sessionKey = "quiz_{$userId}_{$activeModule->id}";
        if ($hasCompleted && !$hasQuiz && !session()->has($sessionKey)) {
            $questions = Question::where('module_id', $activeModule->id)
                ->with(['options' => fn($q) => $q->inRandomOrder()])
                ->inRandomOrder()
                ->limit(10)
                ->get()
                ->toArray();

            session([$sessionKey => $questions]);

            // Simpan juga ID soal untuk keperluan review
            $qIds = array_column($questions, 'id');
            session(["quiz_{$userId}_{$activeModule->id}_questions" => $qIds]);
        }

        $questions = ($hasCompleted && session()->has($sessionKey))
            ? session($sessionKey)
            : [];

        return view('quiz.index', compact(
            'modules', 'activeModule', 'completedIds',
            'hasCompleted', 'hasQuiz', 'quizResult',
            'reviewMode', 'reviewQuestions', 'questions'
        ));
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'module_id'     => 'required|exists:modules,id',
            'answers'       => 'present|array',
            'answers.*'     => 'required|integer',
        ]);

        $userId = auth()->id();
        $monday = WeekHelper::thisWeekMonday();

        $hasCompleted = ModuleCompletion::where('user_id', $userId)
            ->where('module_id', $validated['module_id'])
            ->whereDate('week_start', $monday)
            ->exists();

        if (!$hasCompleted) {
            return response()->json(['success' => false, 'message' => 'Selesaikan materi modul sebelum mengerjakan quiz.'], 403);
        }

        $existing = QuizResult::where('user_id', $userId)
            ->where('module_id', $validated['module_id'])
            ->whereDate('week_start', $monday)
            ->exists();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz sudah dikerjakan minggu ini.',
            ]);
        }

        $answers = $validated['answers'];
        $sessionKey = "quiz_{$userId}_{$validated['module_id']}";
        $sessionQuestions = session($sessionKey, []);
        $questionIds = array_map('intval', array_column($sessionQuestions, 'id'));

        if (!$questionIds || array_diff(array_map('intval', array_keys($answers)), $questionIds)) {
            return response()->json(['success' => false, 'message' => 'Sesi quiz tidak valid. Muat ulang halaman quiz.'], 422);
        }

        $options = Option::whereIn('question_id', $questionIds)->get()->keyBy('id');
        $correct = 0;

        foreach ($answers as $questionId => $optionId) {
            $option = $options->get((int) $optionId);
            if (!$option || (int) $option->question_id !== (int) $questionId) {
                return response()->json(['success' => false, 'message' => 'Jawaban quiz tidak valid.'], 422);
            }

            if ($option->is_correct) {
                $correct++;
            }
        }

        $totalSoal = count($questionIds);
        $score = round(($correct / $totalSoal) * 100);

        // Simpan juga soal IDs di session untuk review nanti
        $sessionQKey = "quiz_{$userId}_{$validated['module_id']}_questions";
        $qIds        = array_keys($answers);
        session([$sessionQKey => $qIds]);

        // Load semua soal yang di-session agar review bisa tampil semua
        if (session()->has($sessionKey)) {
            $allQIds = array_column(session($sessionKey), 'id');
            session([$sessionQKey => $allQIds]);
        }

        QuizResult::create([
            'user_id'      => $userId,
            'module_id'    => $validated['module_id'],
            'score'        => $score,
            'answers_json' => $answers,
            'week_start'   => $monday,
        ]);

        session()->forget("quiz_{$userId}_{$validated['module_id']}");

        return response()->json(['success' => true, 'score' => $score, 'correct' => $correct, 'total' => $totalSoal]);
    }
}
