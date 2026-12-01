<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WeddingSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function configureWedding(): WeddingSettings
    {
        return WeddingSettings::create([
            'id' => WeddingSettings::ID,
            'admin_user_id' => User::factory()->create()->id,
            'first_name' => 'Diana',
            'second_name' => 'Łukasz',
            'ceremony_at' => '2027-06-26 14:30:00',
            'ceremony_venue' => 'Kościół',
            'ceremony_city' => 'Białystok',
            'reception_at' => '2027-06-26 16:00:00',
            'reception_venue' => 'Sala',
            'reception_city' => 'Porosły',
            'songs_close_at' => '2027-06-20',
            'games_close_at' => '2027-06-19',
            'photos_open_on' => '2027-06-26',
            'photos_close_on' => '2027-06-28',
        ]);
    }

    public function test_guest_and_other_user_cannot_open_dashboard(): void
    {
        $this->configureWedding();

        $this->get('/admin')->assertRedirect('/login');

        $other = User::factory()->create();
        $this->actingAs($other)->get('/admin')->assertForbidden();
    }

    public function test_admin_sees_dashboard_and_sidebar(): void
    {
        $this->withoutVite();
        $settings = $this->configureWedding();
        $admin = User::findOrFail($settings->admin_user_id);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('Przegląd')
            ->assertSee('Piosenki')
            ->assertSee('Zabawy')
            ->assertSee('Zdjęcia')
            ->assertSee('Ustawienia wesela')
            ->assertSee('Zobacz stronę wesela');
    }

    public function test_login_redirects_to_dashboard(): void
    {
        $settings = $this->configureWedding();
        $admin = User::findOrFail($settings->admin_user_id);
        $admin->update(['password' => bcrypt('correct-password')]);

        $this->post('/login', ['email' => $admin->email, 'password' => 'correct-password'])
            ->assertRedirect('/admin');
    }
}
