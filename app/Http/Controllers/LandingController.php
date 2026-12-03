<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    public function industry($slug)
    {
        $d = config('landing.industries.' . $slug);
        abort_if(!$d, 404);

        return view('landing.industry', [
            'slug' => $slug,
            'd'    => $d,
            'all'  => config('landing.industries'),
        ]);
    }

    public function privacy()
    {
        return view('landing.privacy');
    }

    public function terms()
    {
        return view('landing.terms');
    }

    public function checklist()
    {
        return view('landing.checklist');
    }

    public function sitemap()
    {
        $urls = [url('/')];
        foreach (array_keys(config('landing.industries')) as $s) {
            $urls[] = url('/pos-for-' . $s);
        }
        $urls[] = url('/stock-control-checklist');
        $urls[] = url('/privacy-policy');
        $urls[] = url('/terms');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>' . e($u) . '</loc></url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
