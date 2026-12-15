<?php

namespace App\Support;

use App\Models\CmsPage;

class FaqPageCopy
{
    public function __construct(private ?CmsPage $page = null) {}

    public function line(string $key, string $transKey): string
    {
        $layout = $this->page?->layout();
        $layout = is_array($layout) ? $layout : [];
        if (array_key_exists($key, $layout) && is_string($layout[$key]) && $layout[$key] !== '') {
            return $layout[$key];
        }

        $value = __($transKey);

        return is_string($value) && $value !== $transKey ? $value : '';
    }
}
