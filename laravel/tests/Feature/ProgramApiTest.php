<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_api_requires_a_valid_jwt_and_returns_json(): void
    {
        $this->get('/api/programs')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Unauthorized']);

        $this->withHeader('Authorization', 'Bearer invalid-token')
            ->get('/api/programs')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Unauthorized']);
    }

    public function test_login_and_program_api_crud(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $login = $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ])->assertOk()
            ->assertJsonPath('token_type', 'bearer')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', $user->email);

        $token = $login->json('access_token');

        $this->withToken($token)
            ->post('/api/programs', [
                'nama' => '',
                'deskripsi' => '',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'deskripsi']);

        $create = $this->withToken($token)
            ->postJson('/api/programs', [
                'nama' => 'Pendidikan',
                'deskripsi' => 'Program di bidang pendidikan.',
            ])
            ->assertCreated()
            ->assertJsonPath('message', 'Berhasil')
            ->assertJsonPath('data.nama', 'Pendidikan')
            ->assertJsonPath('data.deskripsi', 'Program di bidang pendidikan.');

        $programId = $create->json('data.id');

        $this->withToken($token)
            ->getJson('/api/programs')
            ->assertOk()
            ->assertJsonPath('data.0.id', $programId);

        $this->withToken($token)
            ->getJson('/api/programs/'.$programId)
            ->assertOk()
            ->assertJsonPath('data.nama', 'Pendidikan');

        $this->withToken($token)
            ->putJson('/api/programs/'.$programId, [
                'nama' => 'Pendidikan dan Pelatihan',
                'deskripsi' => 'Program yang sudah diperbarui.',
            ])
            ->assertOk()
            ->assertJsonPath('data.nama', 'Pendidikan dan Pelatihan');

        $this->withToken($token)
            ->deleteJson('/api/programs/'.$programId)
            ->assertOk()
            ->assertExactJson(['message' => 'Program berhasil dihapus.']);

        $this->assertDatabaseMissing('programs', ['id' => $programId]);
    }

    public function test_login_rejects_invalid_credentials_and_program_not_found_is_json(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
        ])->assertUnauthorized();

        $token = auth('api')->login(User::where('email', 'user@example.com')->firstOrFail());

        $this->withToken($token)
            ->get('/api/programs/999999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Program tidak ditemukan.']);
    }
}
