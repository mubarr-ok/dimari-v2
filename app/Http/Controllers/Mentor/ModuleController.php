<?php

namespace App\Http\Controllers\Mentor;

use App\Helpers\ContentRenderer;
use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'content'     => 'nullable|string',
        ]);

        Module::create([
            'title'       => $request->title,
            'description' => $request->description,
            'content'     => ContentRenderer::toPlain($request->content),
        ]);

        return redirect()
            ->route('mentor.index', ['tab' => 'modules'])
            ->with('success', 'Modul berhasil ditambahkan!');
    }

    public function update(Request $request, Module $module)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'content'     => 'nullable|string',
        ]);

        $module->update([
            'title'       => $request->title,
            'description' => $request->description,
            'content'     => ContentRenderer::toPlain($request->content),
        ]);

        return redirect()
            ->route('mentor.index', ['tab' => 'modules'])
            ->with('success', 'Modul berhasil diupdate!');
    }

    public function destroy(Module $module)
    {
        foreach ($module->questions as $question) {
            $question->options()->delete();
            $question->delete();
        }
        $module->delete();

        return redirect()
            ->route('mentor.index', ['tab' => 'modules'])
            ->with('success', 'Modul dihapus.');
    }
}
