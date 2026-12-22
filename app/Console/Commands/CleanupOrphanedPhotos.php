<?php

namespace App\Console\Commands;

use App\Models\Photo;
use App\Models\PhotoUpload;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupOrphanedPhotos extends Command
{
    protected $signature = 'photos:cleanup-orphans';

    protected $description = 'Usuwa pliki zdjęć i filmów, które nie mają rekordu w bazie danych.';

    public function handle(): int
    {
        $disk = Storage::disk(PhotoUpload::disk());
        $knownKeys = Photo::query()->pluck('storage_key')->flip();
        $deleted = 0;

        foreach ($disk->allFiles('/') as $key) {
            if (! $knownKeys->has($key) && $disk->delete($key)) {
                $deleted++;
            }
        }

        $this->info("Usunięto {$deleted} osieroconych plików.");

        return self::SUCCESS;
    }
}
