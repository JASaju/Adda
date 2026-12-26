<?php
namespace App\Http\Controllers;
use App\Support\Seo;

/** robots.txt and sitemap.xml. Only the public home page is offered to search engines. */
class SeoController
{
    public function robots()
    {
        $lines = ['User-agent: *'];
        foreach (['/feed', '/u/', '/p/', '/posts/', '/chat/', '/notes', '/friends', '/spaces', '/security', '/profile', '/headers', '/admin'] as $path) {
            $lines[] = 'Disallow: '.$path;
        }
        $lines[] = 'Sitemap: '.Seo::url('sitemap.xml');
        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function sitemap()
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n"
            .'  <url><loc>'.e(Seo::url()).'</loc></url>'."\n"
            .'</urlset>'."\n";
        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }
}
