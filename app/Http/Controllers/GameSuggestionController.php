<?php

namespace App\Http\Controllers;

use App\Models\GameSuggestion;
use App\Models\User;
use App\Models\WeddingSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class GameSuggestionController extends Controller
{
    public function store(Request $request)
    {
        $request->merge([
            'name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
            'description' => is_string($request->input('description')) ? trim($request->input('description')) : $request->input('description'),
            'guest_name' => is_string($request->input('guest_name')) ? trim($request->input('guest_name')) ?: null : $request->input('guest_name'),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'guest_name' => ['nullable', 'string', 'max:100'],
        ], [
            'required' => 'To pole jest wymagane.',
            'string' => 'Podaj tekst.',
            'max' => 'Przekroczono dopuszczalną liczbę znaków (:max).',
        ]);

        $result = DB::transaction(function () use ($validator) {
            $settings = WeddingSettings::query()->lockForUpdate()->find(WeddingSettings::ID);
            if (! $settings) {
                abort_if(User::query()->exists(), 503);

                return 'not_ready';
            }
            abort_unless($settings->admin_user_id && User::query()->whereKey($settings->admin_user_id)->exists(), 503);

            $today = now(config('wedding.timezone'))->toDateString();
            if ($today > $settings->games_close_at->format('Y-m-d')) {
                return 'closed';
            }
            if ($validator->fails()) {
                return 'invalid';
            }

            GameSuggestion::create($validator->validated());

            return 'saved';
        });

        if ($result === 'not_ready') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Strona wesela nie jest jeszcze skonfigurowana.'], 503);
            }

            return redirect()->route('setup.create');
        }
        if ($result === 'invalid') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sprawdź zaznaczone pola i spróbuj ponownie.',
                    'errors' => $validator->errors()->toArray(),
                ], 422);
            }

            return redirect(route('home', absolute: false) . '#games')->withErrors($validator, 'games')->withInput();
        }
        if ($result === 'closed' && $request->expectsJson()) {
            return response()->json(['message' => 'Przyjmowanie propozycji zabaw zostało zakończone.'], 409);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Dziękujemy! Twoja propozycja trafiła do nas.']);
        }

        return redirect(route('home', absolute: false) . '#games')->with('game_status', $result);
    }
}
