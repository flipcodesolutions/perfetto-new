<?php

use App\Http\Controllers\Visitor\VisitorController;
use Illuminate\Support\Facades\Route;

// Visitor website routes (public pages)
Route::get('/', [VisitorController::class, 'home'])->name('home');
Route::get('/about', [VisitorController::class, 'about'])->name('about');
Route::get('/services', [VisitorController::class, 'services'])->name('services');
Route::get('/technology', [VisitorController::class, 'technology'])->name('technology');
Route::get('/contact', [VisitorController::class, 'contact'])->name('contact');
Route::post('/contact', [VisitorController::class, 'submitContact'])->name('contact.submit');

// SEO: XML sitemap for search engines
Route::get('/sitemap.xml', function () {
    $pages = [
        ['loc' => route('home'), 'priority' => '1.0'],
        ['loc' => route('about'), 'priority' => '0.8'],
        ['loc' => route('services'), 'priority' => '0.9'],
        ['loc' => route('technology'), 'priority' => '0.8'],
        ['loc' => route('contact'), 'priority' => '0.7'],
    ];

    $lastmod = now()->toAtomString();
    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    foreach ($pages as $page) {
        $xml .= '<url>';
        $xml .= '<loc>' . e($page['loc']) . '</loc>';
        $xml .= '<lastmod>' . $lastmod . '</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>' . $page['priority'] . '</priority>';
        $xml .= '</url>';
    }

    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
})->name('sitemap');

// SEO: robots.txt with sitemap reference
Route::get('/robots.txt', function () {
    $robots = "User-agent: *\n";
    $robots .= "Allow: /\n";
    $robots .= "Sitemap: " . route('sitemap') . "\n";

    return response($robots, 200)->header('Content-Type', 'text/plain');
})->name('robots');
