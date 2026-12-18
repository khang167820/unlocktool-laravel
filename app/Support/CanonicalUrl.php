<?php

namespace App\Support;

class CanonicalUrl
{
    /**
     * Build a clean canonical absolute URL without any /public front-controller prefix.
     */
    public static function to(string $path = '/'): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return preg_replace('#^(https?://[^/]+)/public(?=/|$)#i', '$1', $path) ?? $path;
        }

        $root = rtrim((string) url('/'), '/');
        $root = preg_replace('#/public$#i', '', $root) ?? $root;

        $cleanPath = '/' . ltrim($path, '/');
        $cleanPath = preg_replace('#^/public(?=/|$)#i', '', $cleanPath) ?? $cleanPath;

        if ($cleanPath === '' || $cleanPath === '/') {
            return $root . '/';
        }

        return $root . $cleanPath;
    }

    /**
     * Clean canonical URL for the current request path (without query string or /public prefix).
     */
    public static function current(): string
    {
        $path = '/' . ltrim((string) request()->path(), '/');

        return static::to($path === '//' ? '/' : $path);
    }
}
