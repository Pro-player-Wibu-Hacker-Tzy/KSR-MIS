<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Program::query()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
        ]);

        $program = Program::create($validated + [
            'kategori' => 'Umum',
            'penanggung_jawab' => '-',
            'tanggal_mulai' => today()->toDateString(),
            'target_selesai' => today()->toDateString(),
            'status' => 'Akan Datang',
            'progress' => 0,
        ]);

        return response()->json([
            'message' => 'Berhasil',
            'data' => $program,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $program = Program::find($id);

        if ($program === null) {
            return response()->json(['message' => 'Program tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $program]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $program = Program::find($id);

        if ($program === null) {
            return response()->json(['message' => 'Program tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
        ]);

        $program->update($validated);

        return response()->json(['data' => $program->refresh()]);
    }

    public function destroy(string $id): JsonResponse
    {
        $program = Program::find($id);

        if ($program === null) {
            return response()->json(['message' => 'Program tidak ditemukan.'], 404);
        }

        $image = $program->image;
        $program->delete();

        if ($image !== null) {
            Storage::disk('public')->delete($image);
        }

        return response()->json([
            'message' => 'Program berhasil dihapus.',
        ]);
    }
}
