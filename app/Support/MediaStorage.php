<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    public static function disk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    public static function store(?UploadedFile $file, string $directory = 'uploads'): ?string
    {
        if (! $file) {
            return null;
        }

        $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
        $path = trim($directory, '/').'/'.$filename;

        Storage::disk(self::disk())->putFileAs(
            trim($directory, '/'),
            $file,
            $filename,
            ['visibility' => 'public']
        );

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        $disk = Storage::disk(self::disk());
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $diskName = self::disk();

        if ($diskName === 'supabase') {
            $publicBase = rtrim((string) config('filesystems.disks.supabase.public_url', ''), '/');
            if ($publicBase !== '') {
                return $publicBase.'/'.ltrim($path, '/');
            }
        }

        return Storage::disk($diskName)->url($path);
    }
}
