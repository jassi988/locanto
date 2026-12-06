<?php

namespace App\Console\Commands;

use App\Models\Ad;
use App\Support\AdPath;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MoveAdImages extends Command
{
    protected $signature = 'ads:move-images {--dry-run : Show what would move without changing anything}';

    protected $description = 'Move existing ad images into users/user_{id}/ads/ad_{id}/images';

    public function handle(): int
    {
        $disk    = Storage::disk(AdPath::DISK);
        $dry     = (bool) $this->option('dry-run');
        $moved   = 0;
        $skipped = 0;
        $missing = 0;

        Ad::with(['images' => fn($q) => $q->orderBy('sort_order')->orderBy('id')])
            ->orderBy('id')
            ->chunkById(100, function ($ads) use ($disk, $dry, &$moved, &$skipped, &$missing) {
                foreach ($ads as $ad) {
                    // photo numbers follow the real order: 01, 02, 03 ...
                    foreach ($ad->images->values() as $i => $img) {
                        if (AdPath::isInsideAd($ad, $img->path)) {
                            $skipped++;
                            continue;
                        }

                        if (!$disk->exists($img->path)) {
                            $this->warn("Missing file for image #{$img->id}: {$img->path}");
                            $missing++;
                            continue;
                        }

                        $ext     = pathinfo($img->path, PATHINFO_EXTENSION);
                        $newPath = AdPath::image($ad, AdPath::filename($i + 1, $ext));

                        $thumbSeparate = $img->thumbnail_path
                            && $img->thumbnail_path !== $img->path
                            && $disk->exists($img->thumbnail_path);
                        $newThumb = $thumbSeparate ? AdPath::thumb($ad, basename($newPath)) : $newPath;

                        $this->line(($dry ? '[dry] ' : '') . "#{$img->id}  {$img->path}  ->  {$newPath}");

                        if (!$dry) {
                            $disk->makeDirectory(dirname($newPath));
                            $disk->move($img->path, $newPath);

                            if ($thumbSeparate) {
                                $disk->makeDirectory(dirname($newThumb));
                                $disk->move($img->thumbnail_path, $newThumb);
                            }

                            $img->update(['path' => $newPath, 'thumbnail_path' => $newThumb]);
                        }

                        $moved++;
                    }
                }
            });

        $this->info(($dry ? 'Would move' : 'Moved') . " {$moved}, skipped {$skipped}, missing {$missing}.");

        return self::SUCCESS;
    }
}