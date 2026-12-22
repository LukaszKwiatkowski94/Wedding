<?php

namespace App\Http\Controllers;

use App\Models\SongSuggestion;
use App\Models\User;
use App\Models\WeddingSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SongSuggestionController extends Controller
{
    public function store(Request $request)
    {
        $request->merge([
            'title' => is_string($request->input('title')) ? trim($request->input('title')) : $request->input('title'),
            'artist' => is_string($request->input('artist')) ? trim($request->input('artist')) : $request->input('artist'),
            'guest_name' => is_string($request->input('guest_name')) ? trim($request->input('guest_name')) ?: null : $request->input('guest_name'),
            'comment' => is_string($request->input('comment')) ? trim($request->input('comment')) ?: null : $request->input('comment'),
        ]);

        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'guest_name' => ['nullable', 'string', 'max:100'],
            'comment' => ['nullable', 'string', 'max:2000'],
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
            if ($today > $settings->songs_close_at->format('Y-m-d')) {
                return 'closed';
            }
            if ($validator->fails()) {
                return 'invalid';
            }

            SongSuggestion::create($validator->validated());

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

            return redirect(route('home', absolute: false) . '#songs')->withErrors($validator, 'songs')->withInput();
        }
        if ($result === 'closed' && $request->expectsJson()) {
            return response()->json(['message' => 'Przyjmowanie propozycji piosenek zostało zakończone.'], 409);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Dziękujemy! Twoja propozycja trafiła do nas.']);
        }

        return redirect(route('home', absolute: false) . '#songs')->with('song_status', $result);
    }
}
