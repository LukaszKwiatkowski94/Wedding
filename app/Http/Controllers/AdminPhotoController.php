<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\PhotoUpload;
use App\Models\WeddingSettings;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class AdminPhotoController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        $settings = WeddingSettings::query()->findOrFail(WeddingSettings::ID);
        abort_unless($request->user()->id === $settings->admin_user_id, 403);
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin($request);
        $filter = $request->string('type')->toString();
        $query = Photo::query()->orderByDesc('created_at')->orderByDesc('id');

        if (in_array($filter, ['image', 'video'], true)) {
            $query->where('media_type', $filter);
        } else {
            $filter = 'all';
        }

        $photos = $query->paginate(24)->withQueryString();

        return view('admin.photos.index', compact('photos', 'filter'));
    }

    public function preview(Request $request, int $photo): StreamedResponse
    {
        $this->authorizeAdmin($request);
        $record = Photo::query()->findOrFail($photo);
        abort_unless(Storage::disk(PhotoUpload::disk())->exists($record->storage_key), 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk(PhotoUpload::disk());

        return $disk->response(
            $record->storage_key,
            $record->original_name,
            ['Cache-Control' => 'private, no-store', 'Content-Disposition' => 'inline']
        );
    }

    public function download(Request $request, int $photo): StreamedResponse
    {
        $this->authorizeAdmin($request);
        $record = Photo::query()->findOrFail($photo);
        abort_unless(Storage::disk(PhotoUpload::disk())->exists($record->storage_key), 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk(PhotoUpload::disk());

        return $disk->download(
            $record->storage_key,
            $record->original_name,
            ['Cache-Control' => 'private, no-store']
        );
    }

    public function downloadAll(Request $request): StreamedResponse
    {
        $this->authorizeAdmin($request);

        $tempPath = tempnam(sys_get_temp_dir(), 'wedding-media-');
        abort_if($tempPath === false, 500, 'Nie udało się utworzyć archiwum.');

        $zip = new ZipArchive;
        abort_unless($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true, 500, 'Nie udało się utworzyć archiwum.');

        $disk = Storage::disk(PhotoUpload::disk());
        $usedNames = [];

        foreach (Photo::query()->orderBy('created_at')->orderBy('id')->get() as $record) {
            if (! $disk->exists($record->storage_key)) {
                continue;
            }

            /** @var FilesystemAdapter $disk */
            $path = $disk->path($record->storage_key);
            if (! is_file($path)) {
                continue;
            }

            $baseName = $this->safeZipName($record->original_name);
            $name = $baseName;
            $counter = 2;

            while (isset($usedNames[$name])) {
                $extension = pathinfo($baseName, PATHINFO_EXTENSION);
                $stem = pathinfo($baseName, PATHINFO_FILENAME);
                $name = $stem.'-'.$counter.($extension ? '.'.$extension : '');
                $counter++;
            }

            $usedNames[$name] = true;
            $zip->addFile($path, $name);
        }

        $zip->close();

        $filename = 'wedding-zdjecia-i-filmy-'.now()->format('Y-m-d-His').'.zip';

        return response()->streamDownload(
            static function () use ($tempPath) {
                $handle = fopen($tempPath, 'rb');
                if (is_resource($handle)) {
                    fpassthru($handle);
                    fclose($handle);
                }
                @unlink($tempPath);
            },
            $filename,
            ['Content-Type' => 'application/zip', 'Cache-Control' => 'private, no-store']
        );
    }

    private function safeZipName(string $originalName): string
    {
        $baseName = basename(str_replace('\\', '/', $originalName));
        $baseName = preg_replace('/[^a-zA-Z0-9._-]+/', '-', $baseName) ?: 'plik';

        return trim($baseName, '-.') ?: 'plik';
    }

    public function confirmDelete(Request $request, int $photo)
    {
        $this->authorizeAdmin($request);

        return view('admin.photos.delete', ['photo' => Photo::query()->findOrFail($photo)]);
    }

    public function destroy(Request $request, int $photo)
    {
        $this->authorizeAdmin($request);
        $record = Photo::query()->findOrFail($photo);

        if (! Storage::disk(PhotoUpload::disk())->delete($record->storage_key)) {
            return redirect()->route('admin.photos.index')->withErrors([
                'photo' => 'Nie udało się usunąć pliku. Spróbuj ponownie.',
            ]);
        }

        $record->delete();

        return redirect()->route('admin.photos.index')->with('status', 'Zdjęcie lub film został usunięty.');
    }
}
