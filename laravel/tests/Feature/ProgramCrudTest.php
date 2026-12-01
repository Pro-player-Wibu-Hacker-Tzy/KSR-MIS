<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_can_be_created_read_updated_and_deleted(): void
    {
        Storage::fake('public');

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

        $this->get(route('programs.create'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false);

        $this->post(route('programs.store'), $payload + [
            'image' => UploadedFile::fake()->image('program.png'),
        ])
            ->assertRedirect(route('programs.index'));

        $program = Program::where('nama', 'Program Uji CRUD')->firstOrFail();
        $originalImage = $program->image;

        $this->assertNotNull($originalImage);
        Storage::disk('public')->assertExists($originalImage);

        $this->get(route('programs.show', $program))
            ->assertOk()
            ->assertSee('Program Uji CRUD')
            ->assertSee('storage/'.$originalImage);

        $this->get(route('programs.index'))
            ->assertOk()
            ->assertSee('storage/'.$originalImage);

        $this->put(route('programs.update', $program), [
            ...$payload,
            'nama' => 'Program Uji CRUD Diperbarui',
            'progress' => 75,
        ])->assertRedirect(route('programs.index'));

        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'nama' => 'Program Uji CRUD Diperbarui',
            'progress' => 75,
            'image' => $originalImage,
        ]);

        $this->post(route('programs.update', $program), [
            ...$payload,
            '_method' => 'PUT',
            'nama' => 'Program Uji CRUD Diperbarui',
            'image' => UploadedFile::fake()->image('program-baru.png'),
        ])->assertRedirect(route('programs.index'));

        $program->refresh();
        $newImage = $program->image;
        $this->assertNotSame($originalImage, $newImage);
        Storage::disk('public')->assertMissing($originalImage);
        Storage::disk('public')->assertExists($newImage);

        $this->delete(route('programs.destroy', $program))
            ->assertRedirect(route('programs.index'));

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_program_image_is_required_and_must_be_an_image(): void
    {
        Storage::fake('public');

        $payload = [
            'nama' => 'Program Tanpa Foto',
            'kategori' => 'Teknologi',
            'penanggung_jawab' => 'Divisi IT',
            'tanggal_mulai' => '2026-11-24',
            'target_selesai' => '2026-12-24',
            'status' => 'Akan Datang',
            'progress' => 0,
            'deskripsi' => 'Tes validasi foto program.',
        ];

        $this->from(route('programs.create'))
            ->post(route('programs.store'), $payload)
            ->assertRedirect(route('programs.create'))
            ->assertSessionHasErrors('image');

        $this->from(route('programs.create'))
            ->post(route('programs.store'), $payload + [
                'image' => UploadedFile::fake()->create('not-image.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('programs.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('programs', 0);
    }
}
