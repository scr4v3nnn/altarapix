<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('bio', 300)->nullable()->after('username');
            $table->string('avatar_url', 500)->nullable()->after('avatar_path');
            $table->string('cover_path')->nullable()->after('avatar_url');
        });

        // Backfill usernames for existing users.
        DB::table('users')->orderBy('id')->get(['id', 'name'])->each(function ($user) {
            $base = Str::slug((string) $user->name);
            if ($base === '') {
                $base = 'user-'.$user->id;
            }

            $candidate = $base;
            $suffix = 2;

            while (DB::table('users')->where('username', $candidate)->exists()) {
                $candidate = $base.'-'.$suffix;
                $suffix++;
            }

            DB::table('users')->where('id', $user->id)->update(['username' => $candidate]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'bio', 'avatar_url', 'cover_path']);
        });
    }
};
