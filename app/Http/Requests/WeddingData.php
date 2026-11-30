<?php

namespace App\Http\Requests;

use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class WeddingData
{
    public const DATES = ['ceremony_at', 'reception_at'];

    public const SUGGESTION_DATES = ['songs_close_at', 'games_close_at'];

    public const PHOTO_DATES = ['photos_open_on', 'photos_close_on'];

    public static function validate(Request $request, array $extraRules = []): array
    {
        $dateRules = ['required', 'date_format:Y-m-d\TH:i', function (string $attribute, mixed $value, Closure $fail): void {
            try {
                $date = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $value, config('wedding.timezone'));
                if (! $date || $date->format('Y-m-d\TH:i') !== $value) {
                    $fail('Podaj prawidłową datę i godzinę w strefie Europe/Warsaw.');
                }
            } catch (\Throwable) {
                $fail('Podaj prawidłową datę i godzinę w strefie Europe/Warsaw.');
            }
        }];

        $rules = [
            'first_name' => ['required', 'string', 'max:100'],
            'second_name' => ['required', 'string', 'max:100'],
            'ceremony_at' => $dateRules,
            'ceremony_venue' => ['required', 'string', 'max:255'],
            'ceremony_city' => ['required', 'string', 'max:255'],
            'ceremony_address' => ['nullable', 'string', 'max:255'],
            'ceremony_map_url' => ['nullable', 'url:http,https', 'max:2048'],
            'reception_at' => $dateRules,
            'reception_venue' => ['required', 'string', 'max:255'],
            'reception_city' => ['required', 'string', 'max:255'],
            'reception_address' => ['nullable', 'string', 'max:255'],
            'reception_map_url' => ['nullable', 'url:http,https', 'max:2048'],
            'songs_close_at' => ['required', 'date_format:Y-m-d'],
            'games_close_at' => ['required', 'date_format:Y-m-d'],
            'photos_open_on' => ['nullable', 'date_format:Y-m-d'],
            'photos_close_on' => ['nullable', 'date_format:Y-m-d'],
        ];

        $validated = Validator::make($request->all(), array_merge($rules, $extraRules))->validate();

        foreach (self::DATES as $field) {
            $validated[$field] = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $validated[$field], config('wedding.timezone'))->utc();
        }
        foreach (self::SUGGESTION_DATES as $field) {
            $validated[$field] = CarbonImmutable::createFromFormat('!Y-m-d', $validated[$field], config('wedding.timezone'))->format('Y-m-d');
        }
        $open = $validated['photos_open_on'] ?? null;
        $close = $validated['photos_close_on'] ?? null;
        if (($open === null) !== ($close === null)) {
            throw ValidationException::withMessages([
                'photos_open_on' => 'Ustaw obie daty przesyłania zdjęć albo pozostaw obie pola puste.',
                'photos_close_on' => 'Ustaw obie daty przesyłania zdjęć albo pozostaw obie pola puste.',
            ]);
        }
        if ($open && $close && $close < $open) {
            throw ValidationException::withMessages([
                'photos_close_on' => 'Data końcowa nie może być wcześniejsza niż data początkowa.',
            ]);
        }

        return $validated;
    }
}
