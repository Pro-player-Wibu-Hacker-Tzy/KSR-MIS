<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProgramWebController extends Controller
{
    public function index(): View
    {
        $programs = Program::orderByDesc('id')->paginate(10);

        return view('programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:255'],
            'penanggung_jawab' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'target_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', 'in:Akan Datang,Berlangsung,Selesai'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'deskripsi' => ['required', 'string'],
        ]);

        Program::create($validated);

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program berhasil ditambahkan.');
    }

    public function show(Program $program): View
    {
        return view('programs.show', compact('program'));
    }

    public function edit(Program $program): View
    {
        return view('programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:255'],
            'penanggung_jawab' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'target_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', 'in:Akan Datang,Berlangsung,Selesai'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'deskripsi' => ['required', 'string'],
        ]);

        $program->update($validated);

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program berhasil dihapus.');
    }
}
