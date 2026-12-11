<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QuizManagementController extends Controller
{
    // List semua quiz/question
    public function index()
    {
        $questions = Question::with(['module', 'options'])->latest()->get();
        return view('admin.quizzes.index', compact('questions'));
    }

    // Form tambah quiz
    public function create()
    {
        $modules = Module::orderBy('title')->get();

        return view('admin.quizzes.create', compact('modules'));
    }

    // Simpan quiz baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:500',
            'correct_option' => 'required|integer|min:0',
        ]);
        $this->ensureCorrectOptionExists($validated);
        $question = Question::create([
            'module_id'    => $validated['module_id'],
            'question_text'=> $validated['question_text'],
        ]);
        foreach ($validated['options'] as $index => $optionText) {
            Option::create([
                'question_id' => $question->id,
                'option_text' => $optionText,
                'is_correct' => (
                    $index == $validated['correct_option']
                ),
            ]);
        }
        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Quiz berhasil ditambahkan.');
    }

    // Detail quiz
    public function show(Question $quiz)
    {
        $quiz->load(['module', 'options']);
        return view('admin.quizzes.show', ['question' => $quiz]);
    }

    // Form edit quiz
    public function edit(Question $quiz)
    {
        $quiz->load('options');
        $modules = Module::orderBy('title')->get();
        return view('admin.quizzes.edit', [
            'question' => $quiz,
            'modules'  => $modules,
        ]);
    }

    // Update quiz
    public function update(Request $request, Question $quiz)
    {
        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:500',
            'correct_option' => 'required|integer|min:0',
        ]);
        $this->ensureCorrectOptionExists($validated);
        $quiz->update([
            'module_id' => $validated['module_id'],
            'question_text' => $validated['question_text'],
        ]);
        $quiz->options()->delete();
        foreach ($validated['options'] as $index => $optionText) {
            Option::create([
                'question_id' => $quiz->id,
                'option_text' => $optionText,
                'is_correct' => (
                    $index == $validated['correct_option']
                ),
            ]);
        }
        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Quiz berhasil diperbarui.');
    }

    // Hapus quiz
    public function destroy(Question $quiz)
    {
        $quiz->options()->delete();
        $quiz->delete();
        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Quiz berhasil dihapus.');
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
