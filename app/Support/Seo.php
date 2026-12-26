<?php
namespace App\Support;

class Seo
{
    /** Public address of a path. Uses APP_URL when it is an https address, so proxies cannot turn it into http. */
    public static function url(string $path = ''): string
    {
        $base = (string) config('app.url');
        if (! str_starts_with($base, 'https://')) $base = url('/');
        return rtrim($base, '/').'/'.ltrim($path, '/');
    }

    /** Structured data for the home page. Built here because Blade would treat "@context" as its own directive. */
    public static function jsonLd(string $name, string $description): string
    {
        return json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $name,
            'url' => static::url(),
            'description' => $description,
            'inLanguage' => 'bn-BD',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
