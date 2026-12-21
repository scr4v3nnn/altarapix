<?php

namespace App\Console\Commands;

use App\Models\Photo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;

class BackfillFeedVariants extends Command
{
    protected $signature = 'photos:feed-variants {--chunk=100}';

    protected $description = 'Generate the ~1200px feed image variant for photos that do not have one yet.';

    public function handle(): int
    {
        $disk = Storage::disk(photo_disk());
        $manager = new ImageManager(new Driver());

        $done = 0;
        $failed = 0;

        Photo::query()
            ->whereNull('feed_path')
            ->whereNotNull('image_path')
            ->orderBy('id')
            ->chunkById((int) $this->option('chunk'), function ($photos) use ($disk, $manager, &$done, &$failed) {
                foreach ($photos as $photo) {
                    try {
                        $raw = $disk->get($photo->image_path);
                        if (! $raw) {
                            $failed++;
                            continue;
                        }

                        $image = $manager->decodeBinary($raw);
                        $image->scaleDown(width: 1200);

                        $feedPath = 'photos/'.Str::uuid()->toString().'_feed.jpg';
                        $disk->put($feedPath, $image->encode(new JpegEncoder(quality: 80))->toString());

                        $photo->update(['feed_path' => $feedPath]);
                        $done++;
                    } catch (\Throwable $e) {
                        $failed++;
                        $this->warn("Photo {$photo->id}: ".$e->getMessage());
                    }
                }
            });

        $this->info("Feed variants generated: {$done}, failed: {$failed}");

        return self::SUCCESS;
    }
}
