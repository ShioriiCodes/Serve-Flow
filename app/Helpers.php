<?php

if (! function_exists('media_url')) {
    /**
     * URL for a file in public storage (menu images, etc.).
     * When APP_MEDIA_PATH=getimg, returns /getimg.php?f=... (no mod_rewrite needed).
     */
    function media_url(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }
        // Remove control chars/newlines so the path encodes correctly (e.g. no %0A instead of /)
        $path = trim(preg_replace('/[\x00-\x1F\x7F]/', '', $path));
        if ($path === '') {
            return '';
        }
        $base = config('app.media_path');
        // Use getimg only when explicitly set or in production; local default is /media/
        $useGetimg = $base === 'getimg'
            || (app()->environment('production') && $base !== 'media')
            || (request()->secure() && str_contains(config('app.url', ''), 'serve-flow'));
        if ($useGetimg) {
            $url = url('/getimg') . '?f=' . rawurlencode($path);
            if (config('app.media_nocache', false)) {
                $url .= '&t=' . time();
            } else {
                // Stable version param so cached 404s from old URLs are not reused (set MEDIA_VERSION in .env to bust cache)
                $url .= '&rv=' . rawurlencode((string) config('app.media_version', '1'));
            }
            return $url;
        }
        return url('/' . $base . '/' . $path);
    }
}

if (! function_exists('menu_image_placeholder')) {
    /**
     * Data URI for a gray placeholder when menu image fails to load (valid SVG, no path errors).
     */
    function menu_image_placeholder(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><rect width="24" height="24" fill="#9ca3af"/></svg>';

        return 'data:image/svg+xml,' . rawurlencode($svg);
    }
}
