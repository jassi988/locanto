<?php

namespace App\Support;

use App\Models\Ad;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Single source of truth for where ad files live on disk.
 *
 *  storage/app/public/
 *  └── users/
 *      └── user_{user_id}/
 *          └── ads/
 *              └── ad_{ad_id}/
 *                  └── images/
 *                      ├── 01-a8f3k2x9ab.jpg
 *                      ├── 02-q1w2e3r4ty.jpg
 *                      └── thumbs/            (reserved for resized copies)
 *
 * Never build these paths by hand in controllers / views – use this class.
 * The database stores the full relative path, so moving an ad to another
 * user later never breaks existing images.
 */
class AdPath
{
    public const DISK = 'public';

    // ── Directories ───────────────────────────────────────────────────────────

    public static function userDir(int $userId): string
    {
        return 'users/user_' . $userId;
    }

    public static function dir(Ad $ad): string
    {
        return self::userDir($ad->user_id) . '/ads/ad_' . $ad->id;
    }

    public static function imagesDir(Ad $ad): string
    {
        return self::dir($ad) . '/images';
    }

    public static function thumbsDir(Ad $ad): string
    {
        return self::imagesDir($ad) . '/thumbs';
    }

    // ── Files ─────────────────────────────────────────────────────────────────

    public static function image(Ad $ad, string $filename): string
    {
        return self::imagesDir($ad) . '/' . $filename;
    }

    public static function thumb(Ad $ad, string $filename): string
    {
        return self::thumbsDir($ad) . '/' . $filename;
    }

    /** e.g. 01-a8f3k2x9ab.jpg  (position keeps the photo order readable) */
    public static function filename(int $position, ?string $extension): string
    {
        $ext = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) $extension));
        $ext = $ext !== '' ? $ext : 'jpg';

        return sprintf('%02d-%s.%s', $position, Str::lower(Str::random(10)), $ext);
    }

    // ── Actions ───────────────────────────────────────────────────────────────

    /** Saves an uploaded image into the ad's folder and returns its relative path. */
    public static function storeImage(Ad $ad, UploadedFile $file, int $position): string
    {
        $name = self::filename($position, $file->getClientOriginalExtension());
        $file->storeAs(self::imagesDir($ad), $name, self::DISK);

        return self::image($ad, $name);
    }

    public static function url(?string $path): ?string
    {
        return $path ? Storage::disk(self::DISK)->url($path) : null;
    }

    public static function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /** Removes the whole ad folder (all images + thumbs). */
    public static function deleteAd(Ad $ad): void
    {
        Storage::disk(self::DISK)->deleteDirectory(self::dir($ad));
    }

    /** Removes everything a user ever uploaded (use when deleting an account). */
    public static function deleteUser(int $userId): void
    {
        Storage::disk(self::DISK)->deleteDirectory(self::userDir($userId));
    }

    /** True when the path already lives inside this ad's folder. */
    public static function isInsideAd(Ad $ad, ?string $path): bool
    {
        return $path !== null && str_starts_with($path, self::dir($ad) . '/');
    }
}