<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\PhotoUpload;
use App\Models\WeddingSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PhotoUploadController extends Controller
{
    private const MAX_FILES = 20;

    private const MAX_FILE_BYTES = 10 * 1024 * 1024;

    public function store(Request $request)
    {
        $settingsOpen = DB::transaction(function () {
            $settings = WeddingSettings::query()->lockForUpdate()->find(WeddingSettings::ID);

            return $settings ? $this->photosOpen($settings) : false;
        });
        if (! $settingsOpen) {
            return redirect(route('home', absolute: false).'#photos')->with('photo_status', 'closed');
        }

        $request->validate([
            'guest_name' => ['nullable', 'string', 'max:100'],
            'photos' => ['required', 'array', 'min:1', 'max:'.self::MAX_FILES],
            'photos.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:10240'],
        ], [
            'photos.required' => 'Wybierz co najmniej jedno zdjęcie.',
            'photos.max' => 'Możesz przesłać maksymalnie '.self::MAX_FILES.' zdjęć naraz.',
            'photos.*.file' => 'To nie jest prawidłowy plik.',
            'photos.*.mimes' => 'Dozwolone są tylko pliki JPG, PNG i WebP.',
            'photos.*.mimetypes' => 'Dozwolone są tylko zdjęcia JPG, PNG i WebP.',
            'photos.*.max' => 'Pojedyncze zdjęcie może mieć maksymalnie 10 MB.',
        ]);

        $files = $request->file('photos', []);
        $batchSize = array_sum(array_map(static fn ($file) => $file->getSize(), $files));
        if ($batchSize > 100 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'photos' => 'Łączny rozmiar zdjęć nie może przekraczać 100 MB.',
            ]);
        }

        $batchId = (string) Str::uuid();
        $storedKeys = [];

        try {
            DB::transaction(function () use ($request, $files, $batchId, &$storedKeys) {
                $settings = WeddingSettings::query()->lockForUpdate()->find(WeddingSettings::ID);
                if (! $settings || ! $this->photosOpen($settings)) {
                    throw ValidationException::withMessages([
                        'photos' => 'Termin przesyłania zdjęć został zamknięty.',
                    ]);
                }

                foreach ($files as $file) {
                    $key = PhotoUpload::storageKey($file->getClientOriginalName());
                    $stored = Storage::disk(PhotoUpload::disk())->putFileAs(
                        dirname($key),
                        $file,
                        basename($key)
                    );
                    if (! $stored) {
                        throw new \RuntimeException('Nie udało się zapisać zdjęcia.');
                    }
                    $storedKeys[] = $key;

                    Photo::create([
                        'batch_id' => $batchId,
                        'original_name' => $file->getClientOriginalName(),
                        'storage_key' => $key,
                        'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
                        'size_bytes' => $file->getSize(),
                        'guest_name' => $request->input('guest_name') ?: null,
                    ]);
                }
            });
        } catch (\Throwable) {
            foreach ($storedKeys as $key) {
                Storage::disk(PhotoUpload::disk())->delete($key);
            }

            return redirect(route('home', absolute: false).'#photos')->withErrors([
                'photos' => 'Nie udało się zapisać wszystkich zdjęć. Spróbuj ponownie.',
            ]);
        }

        $count = count($files);

        return redirect(route('home', absolute: false).'#photos')->with('photo_status', 'saved')->with('photo_count', $count);
    }

    private function photosOpen(WeddingSettings $settings): bool
    {
        if (! $settings->photos_open_on || ! $settings->photos_close_on) {
            return false;
        }

        $timezone = config('wedding.timezone');
        $today = Carbon::now($timezone)->startOfDay();
        $open = Carbon::createFromFormat('Y-m-d', $settings->photos_open_on->format('Y-m-d'), $timezone)->startOfDay();
        $close = Carbon::createFromFormat('Y-m-d', $settings->photos_close_on->format('Y-m-d'), $timezone)->endOfDay();

        return $today->greaterThanOrEqualTo($open) && $today->lessThanOrEqualTo($close);
    }
}
