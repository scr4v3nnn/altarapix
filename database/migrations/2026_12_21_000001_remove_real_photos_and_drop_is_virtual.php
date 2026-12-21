<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        // Guardrail: report counts before deleting anything.
        $total = DB::table('photos')->count();
        $virtual = DB::table('photos')->where('is_virtual', 1)->count();
        $real = DB::table('photos')
            ->where('is_virtual', 0)
            ->orWhereNull('is_virtual')
            ->count();

        Log::warning('AltaraPix full-virtual migration: '.json_encode(compact('total', 'virtual', 'real')));

        if (app()->runningInConsole()) {
            echo "  full-virtual: total={$total} virtual={$virtual} real_to_delete={$real}\n";
        }

        // Delete ONLY real photos (is_virtual = 0 / null). Virtual photos MUST stay.
        $realPhotos = DB::table('photos')
            ->where('is_virtual', 0)
            ->orWhereNull('is_virtual')
            ->get(['id', 'image_path', 'thumbnail_path']);

        if ($realPhotos->isNotEmpty()) {
            $disk = Storage::disk(photo_disk());

            foreach ($realPhotos as $photo) {
                foreach (array_filter([$photo->image_path, $photo->thumbnail_path]) as $path) {
                    try {
                        $disk->delete($path);
                    } catch (\Throwable $e) {
                        Log::warning("full-virtual: could not delete file {$path}: ".$e->getMessage());
                    }
                }
            }

            // FK cascades clean likes, comments, reports and weekly_winners.
            DB::table('photos')->whereIn('id', $realPhotos->pluck('id'))->delete();
        }

        if (Schema::hasColumn('photos', 'is_virtual')) {
            Schema::table('photos', function (Blueprint $table) {
                $table->dropColumn('is_virtual');
            });
        }

        if (Schema::hasColumn('airlines', 'is_virtual')) {
            Schema::table('airlines', function (Blueprint $table) {
                $table->dropColumn('is_virtual');
            });
        }

        // Clear cached pages (home etc.) after deletion.
        Cache::flush();
    }

    public function down(): void
    {
        // Data deletion is irreversible; restore the columns only.
        if (! Schema::hasColumn('photos', 'is_virtual')) {
            Schema::table('photos', function (Blueprint $table) {
                $table->boolean('is_virtual')->default(true)->after('registration');
            });
        }

        if (! Schema::hasColumn('airlines', 'is_virtual')) {
            Schema::table('airlines', function (Blueprint $table) {
                $table->boolean('is_virtual')->default(false)->after('icao');
            });
        }
    }
};
