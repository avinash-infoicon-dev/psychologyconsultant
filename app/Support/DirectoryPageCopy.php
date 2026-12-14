<?php

namespace App\Support;

use App\Models\CmsPage;

class DirectoryPageCopy
{
    public function __construct(private ?CmsPage $page = null) {}

    public function line(string $key): string
    {
        $layout = $this->page?->layout();
        $layout = is_array($layout) ? $layout : [];
        if (array_key_exists($key, $layout) && is_string($layout[$key])) {
            return $layout[$key];
        }

        $transKey = CmsDirectoryDefaults::transMap()[$key] ?? null;
        if ($transKey === null) {
            return '';
        }

        $value = __($transKey);

        return is_string($value) && $value !== $transKey ? $value : '';
    }

    public function image(string $key, string $fallbackRelative): string
    {
        $url = $this->page?->layoutUrl($key);
        if (is_string($url) && $url !== '') {
            return $url;
        }

        $path = public_path($fallbackRelative);
        $version = is_file($path) ? '?v='.filemtime($path) : '';

        return asset($fallbackRelative).$version;
    }
}
