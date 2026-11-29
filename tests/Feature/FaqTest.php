<?php

namespace Tests\Feature;

use App\Models\FaqGroup;
use App\Models\FaqItem;
use App\Models\User;
use App\Models\WeddingSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTest extends TestCase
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
            'songs_close_at' => '2027-06-20 21:00:00',
            'games_close_at' => '2027-06-19 21:00:00',
        ]);
    }

    private function admin(WeddingSettings $settings): User
    {
        return User::findOrFail($settings->admin_user_id);
    }

    private function group(): FaqGroup
    {
        return FaqGroup::create(['name' => 'Dojazd i logistyka', 'position' => 1]);
    }

    public function test_admin_can_create_edit_move_confirm_and_delete_faq_item(): void
    {
        $this->withoutVite();
        $admin = $this->admin($this->configureWedding());
        $group = $this->group();

        $this->actingAs($admin)->post('/admin/faq', [
            'faq_group_id' => $group->id,
            'question' => 'Gdzie zaparkować?',
            'answer' => 'Na miejscu są miejsca parkingowe.',
        ])->assertRedirect('/admin/faq');

        $item = FaqItem::query()->firstOrFail();
        $this->actingAs($admin)->put('/admin/faq/'.$item->id, [
            'faq_group_id' => $group->id,
            'question' => 'Jak dojechać?',
            'answer' => 'Prosimy o kontakt w razie pytań.',
        ])->assertRedirect('/admin/faq');

        $this->assertDatabaseHas('faq_items', ['id' => $item->id, 'question' => 'Jak dojechać?']);

        $second = FaqItem::create(['faq_group_id' => $group->id, 'question' => 'Druga opcja', 'answer' => 'Odpowiedź', 'position' => 2]);
        $this->actingAs($admin)->patch('/admin/faq/'.$second->id.'/up')->assertRedirect('/admin/faq');
        $this->assertSame(1, $second->fresh()->position);
        $this->assertSame(2, $item->fresh()->position);

        $this->actingAs($admin)->get('/admin/faq/'.$item->id.'/delete')->assertOk()->assertSee('Jak dojechać?');
        $this->actingAs($admin)->delete('/admin/faq/'.$item->id)->assertRedirect('/admin/faq');
        $this->assertDatabaseMissing('faq_items', ['id' => $item->id]);
    }

    public function test_guests_and_other_users_cannot_manage_faq(): void
    {
        $this->configureWedding();

        $this->get('/admin/faq')->assertRedirect('/login');
        $this->post('/admin/faq', ['faq_group_id' => 1, 'question' => 'X', 'answer' => 'Y'])->assertRedirect('/login');

        $other = User::factory()->create();
        $this->actingAs($other)->get('/admin/faq')->assertForbidden();
        $this->actingAs($other)->post('/admin/faq', ['faq_group_id' => 1, 'question' => 'X', 'answer' => 'Y'])->assertForbidden();
    }

    public function test_validation_rejects_missing_or_too_long_data(): void
    {
        $admin = $this->admin($this->configureWedding());

        $this->actingAs($admin)->from('/admin/faq')->post('/admin/faq', [
            'faq_group_id' => 999,
            'question' => '',
            'answer' => str_repeat('a', 5001),
        ])->assertRedirect('/admin/faq')->assertSessionHasErrors(['faq_group_id', 'question', 'answer']);

        $this->assertDatabaseCount('faq_items', 0);
    }

    public function test_unknown_item_ids_return_not_found(): void
    {
        $admin = $this->admin($this->configureWedding());

        $this->actingAs($admin)->put('/admin/faq/999', ['faq_group_id' => 1, 'question' => 'X', 'answer' => 'Y'])->assertNotFound();
        $this->actingAs($admin)->get('/admin/faq/999/delete')->assertNotFound();
        $this->actingAs($admin)->delete('/admin/faq/999')->assertNotFound();
    }

    public function test_public_faq_is_grouped_ordered_and_escaped(): void
    {
        $this->withoutVite();
        $this->configureWedding();
        $first = FaqGroup::create(['name' => 'Dojazd i logistyka', 'position' => 1]);
        $second = FaqGroup::create(['name' => 'Na sali', 'position' => 2]);
        FaqItem::create(['faq_group_id' => $second->id, 'question' => 'Drugi blok', 'answer' => 'Odpowiedź druga', 'position' => 1]);
        FaqItem::create(['faq_group_id' => $first->id, 'question' => '<b>Pierwsze pytanie</b>', 'answer' => '<script>Odpowiedź</script>', 'position' => 1]);

        $this->get('/')->assertOk()->assertSeeInOrder([
            'Dojazd i logistyka',
            '&lt;b&gt;Pierwsze pytanie&lt;/b&gt;',
            'Na sali',
            'Drugi blok',
        ], false)->assertDontSee('<script>Odpowiedź</script>', false)
            ->assertSee('&lt;script&gt;Odpowiedź&lt;/script&gt;', false);
    }

    public function test_public_faq_has_empty_state(): void
    {
        $this->withoutVite();
        $this->configureWedding();

        $this->get('/')->assertOk()->assertSee('Odpowiedzi pojawią się tutaj później');
    }
}
