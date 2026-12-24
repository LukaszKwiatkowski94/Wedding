<?php

namespace Database\Seeders;

use App\Models\TimelineEvent;
use Illuminate\Database\Seeder;

class TimelineSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'event_date' => '2022-02-14',
                'title' => 'Pierwsza randka',
                'description' => 'Wieczór pełen rozmów i wzajemnego poznawania się.',
            ],
            [
                'event_date' => '2023-07-15',
                'title' => 'Pierwsza wspólna podróż',
                'description' => 'Wyjazd, podczas którego powstało mnóstwo wspólnych wspomnień.',
            ],
            [
                'event_date' => '2024-09-01',
                'title' => 'Pierwsze wspólne mieszkanie',
                'description' => 'Nowy etap życia i codzienność dzielona pod jednym dachem.',
            ],
            [
                'event_date' => '2026-05-23',
                'title' => 'Zaręczyny',
                'description' => 'Pierścień, bliscy i decyzja o wspólnej przyszłości.',
            ],
        ];

        foreach ($events as $event) {
            TimelineEvent::query()->updateOrCreate([
                'title' => $event['title'],
            ], [
                'event_date' => $event['event_date'],
                'description' => $event['description'],
            ]);
        }
    }
}
