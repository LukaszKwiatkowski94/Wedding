<?php

namespace Database\Seeders;

use App\Models\FaqGroup;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        if (FaqGroup::query()->exists()) {
            return;
        }

        $groups = [
            'Dojazd i logistyka',
            'Ślub i potwierdzenie obecności',
            'Program',
            'Na sali',
            'Po weselu',
        ];

        foreach ($groups as $position => $name) {
            FaqGroup::create([
                'name' => $name,
                'position' => $position + 1,
            ]);
        }
    }
}
