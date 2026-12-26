<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('photo_disk')) {
    /**
     * The disk photos are stored on.
     * Priority:
     * 1. PHOTO_DISK (.env)
     * 2. FILESYSTEM_DISK (.env, default from config)
     * 3. 'public' (fallback for local dev)
     */
    function photo_disk(): string
    {
        return (string) env('PHOTO_DISK', config('filesystems.default', 'public'));
    }
}

if (! function_exists('photo_url')) {
    /**
     * Resolve a stored photo path to a public URL for the configured disk.
     */
    function photo_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk(photo_disk())->url($path);
    }
}

if (! function_exists('user_avatar_url')) {
    /**
     * Avatar display URL with priority:
     * 1. users.avatar_url (external URL)
     * 2. users.avatar_path (stored file, resolved via photo_url)
     * 3. local default avatar
     */
    function user_avatar_url(?object $user): string
    {
        if ($user) {
            if (! empty($user->avatar_url)) {
                return $user->avatar_url;
            }

            if (! empty($user->avatar_path)) {
                $url = photo_url($user->avatar_path);

                if ($url) {
                    return $url;
                }
            }
        }

        return asset('images/default-avatar.png');
    }
}


if (! function_exists('event_theme')) {
    /**
     * Slug event accent yang aktif (null kalau tidak ada / sudah lewat `until`).
     */
    function event_theme(): ?string
    {
        $active = config('event.active');

        if (! $active || $active === 'none') {
            return null;
        }

        $preset = config('event.presets.'.$active);

        if (! is_array($preset)) {
            return null;
        }

        if (! empty($preset['until']) && now()->greaterThan(\Illuminate\Support\Carbon::parse($preset['until'])->endOfDay())) {
            return null;
        }

        return $active;
    }
}

if (! function_exists('event_setting')) {
    /**
     * Ambil nilai dari preset event yang aktif (label / greeting / until).
     */
    function event_setting(string $key, mixed $default = null): mixed
    {
        $theme = event_theme();

        return $theme ? config("event.presets.{$theme}.{$key}", $default) : $default;
    }
}
