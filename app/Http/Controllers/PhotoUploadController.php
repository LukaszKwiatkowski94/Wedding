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

    private const MAX_IMAGE_BYTES = 10 * 1024 * 1024;

    private const MAX_VIDEO_BYTES = 250 * 1024 * 1024;

    private const MAX_BATCH_BYTES = 500 * 1024 * 1024;

    private const MAX_TOTAL_STORAGE_BYTES = 10 * 1024 * 1024 * 1024;

    public function store(Request $request)
    {
        $settingsOpen = DB::transaction(function () {
            $settings = WeddingSettings::query()->lockForUpdate()->find(WeddingSettings::ID);

            return $settings ? $this->photosOpen($settings) : false;
        });
        if (! $settingsOpen) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Przesyłanie zdjęć i filmów jest teraz zamknięte.'], 409);
            }

            return redirect(route('home', absolute: false) . '#photos')->with('photo_status', 'closed');
        }

        $request->merge([
            'guest_name' => is_string($request->input('guest_name')) ? trim($request->input('guest_name')) ?: null : $request->input('guest_name'),
        ]);

        $request->validate([
            'guest_name' => ['nullable', 'string', 'max:100'],
            'photos' => ['required', 'array', 'min:1', 'max:' . self::MAX_FILES],
            'photos.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov,webm', 'mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm', 'max:256000'],
        ], [
            'photos.required' => 'Wybierz co najmniej jedno zdjęcie lub film.',
            'photos.max' => 'Możesz przesłać maksymalnie ' . self::MAX_FILES . ' plików naraz.',
            'photos.*.file' => 'To nie jest prawidłowy plik.',
            'photos.*.uploaded' => 'Serwer odrzucił plik przed jego przetworzeniem. Spróbuj mniejszego filmu lub skontaktuj się z administratorem, aby zwiększyć limit przesyłania.',
            'photos.*.mimes' => 'Dozwolone są zdjęcia JPG, PNG, WebP oraz filmy MP4, MOV i WebM.',
            'photos.*.mimetypes' => 'Dozwolone są zdjęcia JPG, PNG, WebP oraz filmy MP4, MOV i WebM.',
            'photos.*.max' => 'Pojedynczy film może mieć maksymalnie 250 MB, a zdjęcie 10 MB.',
        ]);

        $files = $request->file('photos', []);
        $batchSize = array_sum(array_map(static fn($file) => $file->getSize(), $files));
        if ($batchSize > self::MAX_BATCH_BYTES) {
            throw ValidationException::withMessages([
                'photos' => 'Łączny rozmiar zdjęć i filmów nie może przekraczać 500 MB.',
            ]);
        }

        foreach ($files as $file) {
            $extension = strtolower($file->getClientOriginalExtension());
            $serverMimeType = $file->getMimeType();
            $extensionMimeTypes = [
                'jpg' => ['image/jpeg'],
                'jpeg' => ['image/jpeg'],
                'png' => ['image/png'],
                'webp' => ['image/webp'],
                'mp4' => ['video/mp4'],
                'mov' => ['video/quicktime'],
                'webm' => ['video/webm'],
            ];

            if (! isset($extensionMimeTypes[$extension]) || ! in_array($serverMimeType, $extensionMimeTypes[$extension], true)) {
                throw ValidationException::withMessages([
                    'photos' => 'Typ pliku nie zgadza się z dozwolonym formatem zdjęcia lub filmu.',
                ]);
            }

            $mediaType = PhotoUpload::mediaType($file->getClientOriginalName());
            $limit = $mediaType === 'video' ? self::MAX_VIDEO_BYTES : self::MAX_IMAGE_BYTES;

            if (! $mediaType) {
                throw ValidationException::withMessages([
                    'photos' => 'Dozwolone są zdjęcia JPG, PNG, WebP oraz filmy MP4, MOV i WebM.',
                ]);
            }

            if ($file->getSize() > $limit) {
                throw ValidationException::withMessages([
                    'photos' => $mediaType === 'video'
                        ? 'Pojedynczy film może mieć maksymalnie 250 MB.'
                        : 'Pojedyncze zdjęcie może mieć maksymalnie 10 MB.',
                ]);
            }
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

                $batchSize = array_sum(array_map(static fn($file) => $file->getSize(), $files));
                $existingSize = (int) Photo::query()->sum('size_bytes');
                if ($existingSize + $batchSize > self::MAX_TOTAL_STORAGE_BYTES) {
                    throw ValidationException::withMessages([
                        'photos' => 'Osiągnięto limit 10 GB miejsca dla zdjęć i filmów.',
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
                        'media_type' => PhotoUpload::mediaType($file->getClientOriginalName()),
                        'guest_name' => $request->input('guest_name') ?: null,
                    ]);
                }
            });
        } catch (ValidationException $exception) {
            foreach ($storedKeys as $key) {
                Storage::disk(PhotoUpload::disk())->delete($key);
            }

            $message = $exception->errors()['photos'][0] ?? 'Termin przesyłania zdjęć został zamknięty.';
            $status = str_contains($message, 'zamknięty') ? 409 : 422;

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'errors' => $exception->errors(),
                ], $status);
            }

            return redirect(route('home', absolute: false) . '#photos')->withErrors([
                'photos' => $message,
            ]);
        } catch (\Throwable $exception) {
            foreach ($storedKeys as $key) {
                Storage::disk(PhotoUpload::disk())->delete($key);
            }

            report($exception);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Nie udało się zapisać wszystkich zdjęć i filmów. Spróbuj ponownie.',
                ], 500);
            }

            return redirect(route('home', absolute: false) . '#photos')->withErrors([
                'photos' => 'Nie udało się zapisać wszystkich zdjęć i filmów. Spróbuj ponownie.',
            ]);
        }

        $count = count($files);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Dziękujemy! Przesłano {$count} plików ze zdjęciami i filmami.",
                'count' => $count,
            ]);
        }

        return redirect(route('home', absolute: false) . '#photos')->with('photo_status', 'saved')->with('photo_count', $count);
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
