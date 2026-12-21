<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('sitemap.xml', 600, fn () => $this->build());

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    private function build(): string
    {
        $now = now()->toAtomString();

        $urls = [
            ['loc' => route('home'), 'changefreq' => 'hourly', 'priority' => '1.0', 'lastmod' => $now],
            ['loc' => route('feed'), 'changefreq' => 'hourly', 'priority' => '0.8', 'lastmod' => $now],
            ['loc' => route('explore'), 'changefreq' => 'daily', 'priority' => '0.7', 'lastmod' => $now],
            ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.3', 'lastmod' => $now],
        ];

        Photo::query()
            ->visible()
            ->orderByDesc('updated_at')
            ->select(['id', 'updated_at'])
            ->chunk(500, function ($photos) use (&$urls) {
                foreach ($photos as $photo) {
                    $urls[] = [
                        'loc' => route('photos.show', $photo),
                        'changefreq' => 'weekly',
                        'priority' => '0.6',
                        'lastmod' => $photo->updated_at?->toAtomString(),
                    ];
                }
            });

        User::query()
            ->whereNotNull('username')
            ->orderByDesc('updated_at')
            ->select(['id', 'username', 'updated_at'])
            ->chunk(500, function ($users) use (&$urls) {
                foreach ($users as $user) {
                    $urls[] = [
                        'loc' => route('profile.show', $user->username),
                        'changefreq' => 'weekly',
                        'priority' => '0.5',
                        'lastmod' => $user->updated_at?->toAtomString(),
                    ];
                }
            });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($u['loc'])."</loc>\n";
            if (! empty($u['lastmod'])) {
                $xml .= '    <lastmod>'.$u['lastmod']."</lastmod>\n";
            }
            $xml .= '    <changefreq>'.$u['changefreq']."</changefreq>\n";
            $xml .= '    <priority>'.$u['priority']."</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>'."\n";

        return $xml;
    }
}
