<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleManagementController extends Controller
{
    // List semua module
    public function index()
    {
        $modules = Module::latest()->get();
        return view('admin.modules.index', compact('modules'));
    }

    // Form tambah module    
    public function create()
    {
        return view('admin.modules.create');
    }

    // Simpan module baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'content'     => 'nullable|string',
        ]);

        Module::create($validated);

        return redirect()
            ->route('admin.index')
            ->with('success', 'Module berhasil ditambahkan.');
    }

    // Detail module
    public function show(Module $module)
    {
        return view('admin.modules.show', compact('module'));
    }

    // Form edit module
    public function edit(Module $module)
    {
        return view('admin.modules.edit', compact('module'));
    }

    // Update module
    public function update(Request $request, Module $module)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'content'     => 'nullable|string',
        ]);

        $module->update($validated);

        return redirect()
            ->route('admin.index')
            ->with('success', 'Module berhasil diperbarui.');
    }

    // Hapus module
    public function destroy(Module $module)
    {
        $module->delete();

        return redirect()
            ->route('admin.modules.index')
            ->with('success', 'Module berhasil dihapus.');
    }
}
