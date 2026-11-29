<?php

namespace Tests\Feature;

use App\Models\ScheduleEvent;
use App\Models\User;
use App\Models\WeddingSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleEventsTest extends TestCase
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
            'ceremony_venue' => 'Kościół',
            'ceremony_city' => 'Miasto',
            'reception_at' => '2027-06-26 16:00:00',
            'reception_venue' => 'Sala',
            'reception_city' => 'Miasto',
            'songs_close_at' => '2027-06-20 21:00:00',
            'games_close_at' => '2027-06-19 21:00:00',
        ]);
    }

    private function admin(WeddingSettings $settings): User
    {
        return User::findOrFail($settings->admin_user_id);
    }

    public function test_admin_can_create_edit_and_delete_schedule_event(): void
    {
        $this->withoutVite();
        $admin = $this->admin($this->configureWedding());

        $this->actingAs($admin)->post('/admin/schedule', [
            'starts_at' => '2027-06-26T18:30',
            'title' => 'Pierwszy taniec',
            'location' => 'Parkiet',
            'description' => 'Pierwszy taniec pary',
        ])->assertRedirect('/admin/schedule');

        $event = ScheduleEvent::query()->firstOrFail();
        $this->assertDatabaseHas('schedule_events', ['title' => 'Pierwszy taniec', 'location' => 'Parkiet']);

        $this->actingAs($admin)->get('/admin/schedule/'.$event->id.'/edit')->assertOk()->assertSee('Pierwszy taniec');
        $this->actingAs($admin)->put('/admin/schedule/'.$event->id, [
            'starts_at' => '2027-06-26T19:00',
            'title' => 'Tort weselny',
            'location' => '',
            'description' => '',
        ])->assertRedirect('/admin/schedule');
        $this->assertDatabaseHas('schedule_events', ['title' => 'Tort weselny', 'location' => null, 'description' => null]);

        $this->actingAs($admin)->get('/admin/schedule/'.$event->id.'/delete')->assertOk()->assertSee('Tort weselny');
        $this->actingAs($admin)->delete('/admin/schedule/'.$event->id)->assertRedirect('/admin/schedule');
        $this->assertDatabaseCount('schedule_events', 0);
    }

    public function test_guests_and_other_users_cannot_manage_schedule(): void
    {
        $this->configureWedding();

        $this->get('/admin/schedule')->assertRedirect('/login');
        $this->post('/admin/schedule', ['starts_at' => '2027-06-26T18:30', 'title' => 'X'])->assertRedirect('/login');

        $other = User::factory()->create();
        $this->actingAs($other)->get('/admin/schedule')->assertForbidden();
        $this->actingAs($other)->post('/admin/schedule', ['starts_at' => '2027-06-26T18:30', 'title' => 'X'])->assertForbidden();
    }

    public function test_validation_rejects_invalid_schedule_data(): void
    {
        $admin = $this->admin($this->configureWedding());

        $this->actingAs($admin)->from('/admin/schedule/create')->post('/admin/schedule', [
            'starts_at' => 'nie-data',
            'title' => '',
            'location' => str_repeat('a', 256),
            'description' => str_repeat('b', 2001),
        ])->assertRedirect('/admin/schedule/create')->assertSessionHasErrors(['starts_at', 'title', 'location', 'description']);

        $this->assertDatabaseCount('schedule_events', 0);
    }

    public function test_unknown_ids_return_not_found(): void
    {
        $admin = $this->admin($this->configureWedding());

        $this->actingAs($admin)->get('/admin/schedule/999/edit')->assertNotFound();
        $this->actingAs($admin)->put('/admin/schedule/999', ['starts_at' => '2027-06-26T18:30', 'title' => 'X'])->assertNotFound();
        $this->actingAs($admin)->get('/admin/schedule/999/delete')->assertNotFound();
        $this->actingAs($admin)->delete('/admin/schedule/999')->assertNotFound();
    }

    public function test_public_schedule_has_automatic_and_manual_entries_in_time_order(): void
    {
        $this->withoutVite();
        $this->configureWedding();
        ScheduleEvent::create(['starts_at' => '2027-06-26 15:30:00', 'title' => 'Powitanie gości', 'location' => 'Ogród']);
        ScheduleEvent::create(['starts_at' => '2027-06-26 17:00:00', 'title' => 'Pierwszy taniec']);

        $this->get('/')->assertOk()->assertSeeInOrder([
            'Ceremonia ślubna',
            'Powitanie gości',
            'Przyjęcie weselne',
            'Pierwszy taniec',
        ], false);
    }

    public function test_public_schedule_escapes_manual_entry_content(): void
    {
        $this->withoutVite();
        $this->configureWedding();
        ScheduleEvent::create([
            'starts_at' => '2027-06-26 15:30:00',
            'title' => '<script>Taniec</script>',
            'location' => '<b>Parkiet</b>',
            'description' => '<i>Opis</i>',
        ]);

        $this->get('/')->assertDontSee('<script>Taniec</script>', false)
            ->assertSee('&lt;script&gt;Taniec&lt;/script&gt;', false)
            ->assertSee('&lt;b&gt;Parkiet&lt;/b&gt;', false)
            ->assertSee('&lt;i&gt;Opis&lt;/i&gt;', false);
    }

    public function test_automatic_times_follow_wedding_settings_and_warsaw_timezone(): void
    {
        $this->withoutVite();
        $settings = $this->configureWedding();

        $this->get('/')->assertSee('16:30')->assertSee('18:00');

        $settings->update([
            'ceremony_at' => '2027-06-27 13:00:00',
            'reception_at' => '2027-06-27 16:00:00',
        ]);

        $this->get('/')->assertSee('15:00')->assertSee('18:00');
    }

    public function test_admin_list_is_paginated_and_shows_local_time(): void
    {
        $this->withoutVite();
        $admin = $this->admin($this->configureWedding());
        for ($i = 1; $i <= 26; $i++) {
            ScheduleEvent::create(['starts_at' => sprintf('2027-06-26 %02d:00:00', 8 + ($i % 12)), 'title' => 'Punkt '.$i]);
        }

        $this->actingAs($admin)->get('/admin/schedule')->assertOk()->assertSee('Strona 1 z 2');
        $this->actingAs($admin)->get('/admin/schedule?page=2')->assertOk()->assertSee('Strona 2 z 2');
    }
}
