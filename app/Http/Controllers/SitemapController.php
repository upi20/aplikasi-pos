<?php

namespace App\Http\Controllers;

use App\Models\Artikel\Artikel;
use App\Models\Keanggotaan\Anggota;
use App\Models\Menu\Frontend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    public function index(Request $request)
    {
        // menu front
        $frontMenu = Frontend::all();
        $frontMenu->map(function ($item) {
            $item->route = $this->routeBuild($item->route);
            return $item;
        });

        $sitemap = Sitemap::create();
        $sitemap->add(
            Url::create(url(''))
                ->setPriority(1)
                ->addImage(asset('favicon/android-icon-192x192.png'), config('app.name'))
        );

        foreach ($frontMenu as $menu) {
            if ($menu->route != url('')) {
                $sitemap->add(Url::create($menu->route)->setLastModificationDate($menu->updated_at));
            }
        }

        // Anggota
        $articles = Artikel::orderBy('date', 'desc')->get();

        foreach ($articles as $article) {
            $sitemap->add(
                Url::create(route('article.detail', $article->slug))
                    ->setLastModificationDate($article->updated_at)
                    ->addImage($article->fotoUrl(), $article->nama)
                    ->setPriority(0.9)
            );
        }

        $sitemap->writeToFile(public_path('sitemap.xml'));
        return response(file_get_contents(public_path('sitemap.xml')), 200, [
            'Content-Type' => 'application/xml'
        ]);
    }

    private function routeBuild(?string $route): ?string
    {
        if (Route::has($route)) {
            return route($route);
        } else {
            if ($route == '' || $route == '#') {
                return url('');
            } else {
                return str_parse($route);
            }
        }
    }
}
