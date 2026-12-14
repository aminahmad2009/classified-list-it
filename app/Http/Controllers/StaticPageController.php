<?php

namespace App\Http\Controllers;

class StaticPageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function safety()
    {
        return view('pages.safety');
    }

    public function help()
    {
        return view('pages.help');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function robots()
    {
        $body = "User-agent: *\n"
            . "Allow: /\n"
            . "Disallow: /admin\n"
            . "Disallow: /messages\n"
            . "Disallow: /profile\n"
            . "Disallow: /post\n"
            . "Disallow: /favourites\n"
            . "Disallow: /notifications\n"
            . "Disallow: /saved-searches\n"
            . "\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($body)->header('Content-Type', 'text/plain');
    }

    public function sitemap()
    {
        // All live listings and all categories, with lastmod, from the
        // database. No invented counts or URLs.
        $listings = \App\Models\Listing::live()->latest()->limit(1000)->get();
        $categories = \App\Models\Category::whereNull('parent_id')->orderBy('sort_order')->get();
        return response()->view('sitemap', compact('listings', 'categories'))
            ->header('Content-Type', 'application/xml');
    }
}
