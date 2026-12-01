<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_can_be_created_read_updated_and_deleted(): void
    {
        $payload = [
            'nama' => 'Program Uji CRUD',
            'kategori' => 'Teknologi',
            'penanggung_jawab' => 'Divisi IT',
            'tanggal_mulai' => '2026-11-24',
            'target_selesai' => '2026-12-24',
            'status' => 'Berlangsung',
            'progress' => 50,
            'deskripsi' => 'Pengujian CRUD Program Prioritas.',
        ];

        $this->post(route('programs.store'), $payload)
            ->assertRedirect(route('programs.index'));

        $program = Program::where('nama', 'Program Uji CRUD')->firstOrFail();

        $this->get(route('programs.show', $program))
            ->assertOk()
            ->assertSee('Program Uji CRUD');

        $this->put(route('programs.update', $program), [
            ...$payload,
            'nama' => 'Program Uji CRUD Diperbarui',
            'progress' => 75,
        ])->assertRedirect(route('programs.index'));

        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'nama' => 'Program Uji CRUD Diperbarui',
            'progress' => 75,
        ]);

        $this->delete(route('programs.destroy', $program))
            ->assertRedirect(route('programs.index'));

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
    }
}
