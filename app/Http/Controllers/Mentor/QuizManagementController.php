<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Option;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QuizManagementController extends Controller
{
    public function index()
    {
        $questions = Question::with(['module', 'options'])->latest()->get();

        return view('mentor.quizzes.index', compact('questions'));
    }

    public function create()
    {
        $modules = Module::orderBy('title')->get();

        return view('mentor.quizzes.create', compact('modules'));
    }

    public function show(Question $quiz)
    {
        $quiz->load(['module', 'options']);

        return view('mentor.quizzes.show', ['question' => $quiz]);
    }

    public function edit(Question $quiz)
    {
        $quiz->load('options');
        $modules = Module::orderBy('title')->get();

        return view('mentor.quizzes.edit', ['question' => $quiz, 'modules' => $modules]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'module_id'      => 'required|exists:modules,id',
            'question_text'  => 'required|string',
            'options'        => 'required|array|min:2',
            'options.*'      => 'required|string|max:500',
            'correct_option' => 'required|integer|min:0',
        ]);

        $this->ensureCorrectOptionExists($validated);

        $question = Question::create([
            'module_id'     => $validated['module_id'],
            'question_text' => $validated['question_text'],
        ]);

        foreach ($validated['options'] as $i => $text) {
            Option::create([
                'question_id' => $question->id,
                'option_text' => $text,
                'is_correct'  => ($i == $validated['correct_option']),
            ]);
        }

        return redirect()
            ->route('mentor.index', ['tab' => 'questions', 'module' => $validated['module_id']])
            ->with('success', 'Soal berhasil ditambahkan!');
    }

    public function update(Request $request, Question $quiz)
    {
        $validated = $request->validate([
            'module_id'      => 'nullable|exists:modules,id',
            'question_text'  => 'required|string',
            'options'        => 'required|array|min:2',
            'options.*'      => 'required|string|max:500',
            'correct_option' => 'required|integer|min:0',
        ]);

        $this->ensureCorrectOptionExists($validated);

        $quiz->update([
            'module_id' => $validated['module_id'] ?? $quiz->module_id,
            'question_text' => $validated['question_text'],
        ]);

        $quiz->options()->delete();
        foreach ($validated['options'] as $i => $text) {
            Option::create([
                'question_id' => $quiz->id,
                'option_text' => $text,
                'is_correct'  => ($i == $validated['correct_option']),
            ]);
        }

        return redirect()
            ->route('mentor.index', ['tab' => 'questions', 'module' => $quiz->module_id])
            ->with('success', 'Soal berhasil diupdate!');
    }

    public function destroy(Question $quiz)
    {
        $moduleId = $quiz->module_id;
        $quiz->options()->delete();
        $quiz->delete();

        return redirect()
            ->route('mentor.index', ['tab' => 'questions', 'module' => $moduleId])
            ->with('success', 'Soal dihapus.');
    }

    private function ensureCorrectOptionExists(array $validated): void
    {
        if (!array_key_exists($validated['correct_option'], $validated['options'])) {
            throw ValidationException::withMessages([
                'correct_option' => 'Pilih salah satu opsi sebagai jawaban yang benar.',
            ]);
        }
    }
}
