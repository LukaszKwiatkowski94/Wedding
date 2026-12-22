<?php

namespace Tests\Feature;

use App\Models\Photo;
use App\Models\User;
use App\Models\WeddingSettings;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoUploadTest extends TestCase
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

    private function admin(WeddingSettings $settings): User
    {
        return User::findOrFail($settings->admin_user_id);
    }

    public function test_upload_window_includes_both_dates_and_rejects_next_day(): void
    {
        Storage::fake('wedding-photos');
        $this->configureWedding();

        $this->travelTo(now()->parse('2027-06-26 00:00:00 Europe/Warsaw'));
        $this->post('/photos', [
            'guest_name' => 'Gość',
            'photos' => [UploadedFile::fake()->create('pierwsze.jpg', 100, 'image/jpeg')],
        ])->assertRedirect('/#photos')->assertSessionHas('photo_status', 'saved');

        $this->assertDatabaseCount('photos', 1);
        $photo = Photo::query()->firstOrFail();
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('wedding-photos');
        $disk->assertExists($photo->storage_key);

        $this->travelTo(now()->parse('2027-06-28 23:59:59 Europe/Warsaw'));
        $this->post('/photos', [
            'photos' => [UploadedFile::fake()->create('ostatnie.png', 100, 'image/png')],
        ], ['Accept' => 'text/html'])->assertRedirect('/#photos')->assertSessionHas('photo_status', 'saved');
        $this->assertDatabaseCount('photos', 2);

        $this->travelTo(now()->parse('2027-06-29 00:00:00 Europe/Warsaw'));
        $this->post('/photos', [
            'photos' => [UploadedFile::fake()->create('po-terminie.jpg', 100, 'image/jpeg')],
        ], ['Accept' => 'text/html'])->assertRedirect('/#photos')->assertSessionHas('photo_status', 'closed');
        $this->assertDatabaseCount('photos', 2);
    }

    public function test_upload_requires_at_least_one_valid_supported_file(): void
    {
        Storage::fake('wedding-photos');
        $this->configureWedding();
        $this->travelTo(now()->parse('2027-06-27 12:00:00 Europe/Warsaw'));

        $this->from('/')->followingRedirects()->post('/photos', [
            'photos' => [UploadedFile::fake()->create('dokument.pdf', 100, 'application/pdf')],
        ])->assertOk()->assertSee('Dozwolone są zdjęcia JPG, PNG, WebP oraz filmy MP4, MOV i WebM.');

        $this->assertDatabaseCount('photos', 0);
    }

    public function test_php_upload_size_error_shows_an_actionable_message(): void
    {
        Storage::fake('wedding-photos');
        $this->configureWedding();
        $this->travelTo(now()->parse('2027-06-27 12:00:00 Europe/Warsaw'));

        $tempPath = tempnam(sys_get_temp_dir(), 'video-upload-');
        file_put_contents($tempPath, '');
        $file = new UploadedFile($tempPath, 'film.mp4', 'video/mp4', UPLOAD_ERR_INI_SIZE, true);

        try {
            $this->from('/')->followingRedirects()->post('/photos', ['photos' => [$file]])
                ->assertOk()
                ->assertSee('Serwer odrzucił plik przed jego przetworzeniem')
                ->assertDontSee('The photos.0 failed to upload.');
        } finally {
            @unlink($tempPath);
        }

        $this->assertDatabaseCount('photos', 0);
    }

    public function test_upload_accepts_video_and_mixed_media_batch(): void
    {
        Storage::fake('wedding-photos');
        $settings = $this->configureWedding();
        $this->travelTo(now()->parse('2027-06-27 12:00:00 Europe/Warsaw'));

        $this->post('/photos', [
            'guest_name' => 'Gość',
            'photos' => [
                UploadedFile::fake()->create('zdjecie.jpg', 100, 'image/jpeg'),
                UploadedFile::fake()->create('film.mp4', 100, 'video/mp4'),
                UploadedFile::fake()->create('film.mov', 100, 'video/quicktime'),
                UploadedFile::fake()->create('film.webm', 100, 'video/webm'),
            ],
        ])->assertRedirect('/#photos')->assertSessionHas('photo_status', 'saved');

        $this->assertDatabaseCount('photos', 4);
        $this->assertDatabaseHas('photos', ['media_type' => 'image', 'original_name' => 'zdjecie.jpg']);
        $this->assertDatabaseHas('photos', ['media_type' => 'video', 'original_name' => 'film.mp4']);
        $this->assertDatabaseHas('photos', ['media_type' => 'video', 'original_name' => 'film.mov']);
        $this->assertDatabaseHas('photos', ['media_type' => 'video', 'original_name' => 'film.webm']);

        $admin = $this->admin($settings);
        $this->actingAs($admin)->get('/admin/photos?type=video')
            ->assertOk()
            ->assertSee('film.mp4')
            ->assertSee('film.mov')
            ->assertSee('film.webm')
            ->assertDontSee('zdjecie.jpg');

        $admin = $this->admin($settings);
        $this->actingAs($admin)->get('/admin/photos?type=video')
            ->assertOk()
            ->assertSee('film.mp4')
            ->assertDontSee('zdjecie.jpg');
    }

    public function test_upload_limit_rejects_more_than_twenty_files(): void
    {
        Storage::fake('wedding-photos');
        $this->configureWedding();
        $this->travelTo(now()->parse('2027-06-27 12:00:00 Europe/Warsaw'));

        $files = [];
        for ($i = 0; $i < 21; $i++) {
            $files[] = UploadedFile::fake()->create('zdjecie-'.$i.'.jpg', 100, 'image/jpeg');
        }

        $this->post('/photos', ['photos' => $files])->assertSessionHasErrors('photos');
        $this->assertDatabaseCount('photos', 0);
    }

    public function test_admin_can_list_preview_download_and_delete_photo(): void
    {
        Storage::fake('wedding-photos');
        $settings = $this->configureWedding();
        $photo = Photo::create([
            'batch_id' => 'b1e0c3d3-6a4c-4a0d-bf08-1a4eeb2ce111',
            'original_name' => 'zdjecie.jpg',
            'storage_key' => '2027/06/26/test.jpg',
            'mime_type' => 'image/jpeg',
            'size_bytes' => 1234,
            'guest_name' => 'Gość',
        ]);
        Storage::disk('wedding-photos')->put($photo->storage_key, 'fake-image');

        $this->get('/admin/photos')->assertRedirect('/login');

        $admin = $this->admin($settings);
        $this->actingAs($admin)->get('/admin/photos')->assertOk()->assertSee('zdjecie.jpg')->assertSee('Pobierz wszystko (ZIP)');
        $this->actingAs($admin)->get('/admin/photos/'.$photo->id.'/preview')->assertOk();
        $this->actingAs($admin)->get('/admin/photos/'.$photo->id.'/download')->assertOk();
        $this->actingAs($admin)->get('/admin/photos/download-all')->assertOk();
        $this->actingAs($admin)->get('/admin/photos/'.$photo->id.'/delete')->assertOk()->assertSee('zdjecie.jpg');
        $this->actingAs($admin)->delete('/admin/photos/'.$photo->id)->assertRedirect('/admin/photos');

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('wedding-photos');
        $disk->assertMissing($photo->storage_key);
        $this->assertDatabaseCount('photos', 0);
    }

    public function test_other_user_cannot_use_photo_admin_routes_and_unknown_id_returns_not_found(): void
    {
        $settings = $this->configureWedding();
        $other = User::factory()->create();

        $this->actingAs($other)->get('/admin/photos')->assertForbidden();

        $admin = $this->admin($settings);
        $this->actingAs($admin)->get('/admin/photos/999/preview')->assertNotFound();
        $this->actingAs($admin)->get('/admin/photos/999/download')->assertNotFound();
        $this->actingAs($admin)->delete('/admin/photos/999')->assertNotFound();
    }

    public function test_photo_invitation_is_shown_only_when_upload_is_open(): void
    {
        $this->withoutVite();
        $settings = $this->configureWedding();

        $this->travelTo(now()->parse('2027-06-25 12:00:00 Europe/Warsaw'));
        $this->get('/')->assertSee('Nasi goście widzą wesele z wielu perspektyw')->assertSee('Przesyłanie zdjęć i filmów będzie dostępne od')->assertDontSee('name="photos[]"', false);

        $this->travelTo(now()->parse('2027-06-27 12:00:00 Europe/Warsaw'));
        $this->get('/')->assertSee('Nasi goście widzą wesele z wielu perspektyw')->assertSee('name="photos[]"', false);

        $this->travelTo(now()->parse('2027-06-29 12:00:00 Europe/Warsaw'));
        $this->get('/')->assertDontSee('Nasi goście widzą wesele z wielu perspektyw')->assertDontSee('name="photos[]"', false);
    }

    public function test_missing_photo_dates_close_upload_form_and_show_empty_state(): void
    {
        $this->withoutVite();
        $settings = $this->configureWedding();
        $settings->update(['photos_open_on' => null, 'photos_close_on' => null]);

        $this->get('/')->assertSee('Termin przesyłania zdjęć i filmów nie został jeszcze ustawiony')->assertDontSee('name="photos[]"', false);
    }
}
