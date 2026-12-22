<?php

namespace Tests\Feature;

use App\Models\Photo;
use App\Models\User;
use App\Models\WeddingSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function configureWedding(): WeddingSettings
    {
        return WeddingSettings::create([
            'id' => WeddingSettings::ID,
            'admin_user_id' => User::factory()->create()->id,
            'first_name' => 'Anna',
            'second_name' => 'Jan',
            'ceremony_at' => '2027-06-26 14:30:00',
            'ceremony_venue' => 'Ceremonia',
            'ceremony_city' => 'Miasto',
            'reception_at' => '2027-06-26 16:00:00',
            'reception_venue' => 'Przyjęcie',
            'reception_city' => 'Miasto',
            'songs_close_at' => '2027-06-20',
            'games_close_at' => '2027-06-19',
            'photos_open_on' => '2027-06-26',
            'photos_close_on' => '2027-06-28',
        ]);
    }

    public function test_public_responses_include_security_headers(): void
    {
        $response = $this->get('/login');

        $response->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_login_limiter_tracks_email_and_ip(): void
    {
        $settings = $this->configureWedding();
        $admin = User::findOrFail($settings->admin_user_id);
        $admin->update(['password' => bcrypt('correct-password')]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => $admin->email, 'password' => 'wrong-password'])
                ->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => $admin->email, 'password' => 'wrong-password'])
            ->assertStatus(429);
    }

    public function test_upload_rejects_batch_when_total_storage_limit_is_reached(): void
    {
        Storage::fake('wedding-photos');
        $this->configureWedding();
        $this->travelTo(now()->parse('2027-06-27 12:00:00 Europe/Warsaw'));

        Photo::create([
            'batch_id' => 'b1e0c3d3-6a4c-4a0b-be00-111111111111',
            'original_name' => 'istniejace.jpg',
            'storage_key' => '2027/06/27/istniejace.jpg',
            'mime_type' => 'image/jpeg',
            'size_bytes' => 10 * 1024 * 1024 * 1024,
            'media_type' => 'image',
        ]);

        $this->postJson('/photos', [
            'photos' => [UploadedFile::fake()->create('nowe.jpg', 100, 'image/jpeg')],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photos']);

        $this->assertDatabaseCount('photos', 1);
    }

    public function test_orphan_cleanup_removes_files_without_database_record(): void
    {
        Storage::fake('wedding-photos');
        Storage::disk('wedding-photos')->put('2027/06/27/orphan.jpg', 'orphan');

        Artisan::call('photos:cleanup-orphans');

        $this->assertFalse(Storage::disk('wedding-photos')->exists('2027/06/27/orphan.jpg'));
        $this->assertStringContainsString('Usunięto 1 osieroconych plików.', Artisan::output());
    }
}
