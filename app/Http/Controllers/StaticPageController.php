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

    public function sitemap()
    {
        $listings = \App\Models\Listing::live()->latest()->limit(500)->get();
        return response()->view('sitemap', compact('listings'))
            ->header('Content-Type', 'application/xml');
    }
}
