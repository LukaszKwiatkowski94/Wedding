<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\PhotoUpload;
use App\Models\WeddingSettings;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
        $photos = Photo::query()->orderByDesc('created_at')->orderByDesc('id')->paginate(24);

        return view('admin.photos.index', compact('photos'));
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

        return redirect()->route('admin.photos.index')->with('status', 'Zdjęcie zostało usunięte.');
    }
}
