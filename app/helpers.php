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