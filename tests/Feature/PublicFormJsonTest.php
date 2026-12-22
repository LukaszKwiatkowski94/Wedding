<?php

namespace Tests\Feature;

use App\Models\SongSuggestion;
use App\Models\User;
use App\Models\WeddingSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicFormJsonTest extends TestCase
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

    public function test_song_and_game_json_validate_and_save(): void
    {
        $this->configureWedding();
        $this->travelTo(now()->parse('2027-06-19 12:00:00 Europe/Warsaw'));

        $this->postJson('/songs', ['title' => '  ', 'artist' => 'Wykonawca'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
        $this->assertDatabaseCount('song_suggestions', 0);

        $this->postJson('/songs', [
            'title' => '  Tytuł  ',
            'artist' => '  Wykonawca  ',
            'guest_name' => '  ',
        ])
            ->assertOk()
            ->assertJson(['message' => 'Dziękujemy! Twoja propozycja trafiła do nas.']);
        $this->assertDatabaseHas('song_suggestions', ['title' => 'Tytuł', 'artist' => 'Wykonawca', 'guest_name' => null]);

        $this->postJson('/games', ['name' => '', 'description' => 'Zasady'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
        $this->assertDatabaseCount('game_suggestions', 0);

        $this->postJson('/games', ['name' => '  Zabawa  ', 'description' => '  Zasady  '])
            ->assertOk()
            ->assertJson(['message' => 'Dziękujemy! Twoja propozycja trafiła do nas.']);
        $this->assertDatabaseHas('game_suggestions', ['name' => 'Zabawa', 'description' => 'Zasady']);
    }

    public function test_closed_json_returns_conflict_without_saving(): void
    {
        $this->configureWedding();
        $this->travelTo(now()->parse('2027-06-21 00:00:00 Europe/Warsaw'));

        $this->postJson('/songs', ['title' => 'Tytuł', 'artist' => 'Wykonawca'])
            ->assertStatus(409)
            ->assertJson(['message' => 'Przyjmowanie propozycji piosenek zostało zakończone.']);
        $this->assertDatabaseCount('song_suggestions', 0);

        $this->postJson('/games', ['name' => 'Zabawa', 'description' => 'Zasady'])
            ->assertStatus(409);
        $this->assertDatabaseCount('game_suggestions', 0);

        $this->postJson('/photos', ['photos' => []])->assertStatus(409);
        $this->assertDatabaseCount('photos', 0);
    }

    public function test_photo_json_accepts_supported_file_and_rejects_mime_mismatch(): void
    {
        Storage::fake('wedding-photos');
        $this->configureWedding();
        $this->travelTo(now()->parse('2027-06-27 12:00:00 Europe/Warsaw'));

        $this->postJson('/photos', [
            'guest_name' => '  Gość  ',
            'photos' => [UploadedFile::fake()->create('zdjecie.jpg', 100, 'image/jpeg')],
        ])
            ->assertOk()
            ->assertJson(['count' => 1]);
        $this->assertDatabaseCount('photos', 1);

        $this->postJson('/photos', [
            'photos' => [UploadedFile::fake()->create('zdjecie.jpg', 100, 'application/pdf')],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photos.0']);
        $this->assertDatabaseCount('photos', 1);
    }
}
