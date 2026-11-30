<?php

namespace Database\Factories;

use App\Models\WeddingSettings;
use Illuminate\Database\Eloquent\Factories\Factory;

class WeddingSettingsFactory extends Factory
{
    protected $model = WeddingSettings::class;

    public function definition(): array
    {
        return [
            'id' => WeddingSettings::ID,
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
        ];
    }
}
