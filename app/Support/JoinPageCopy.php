<?php

namespace App\Support;

use App\Models\CmsPage;

class JoinPageCopy
{
    public function __construct(private ?CmsPage $page = null) {}

    public function line(string $key, ?string $transKey = null): string
    {
        $layout = $this->layout();
        if (array_key_exists($key, $layout) && is_string($layout[$key])) {
            return $layout[$key];
        }

        $transKey ??= CmsJoinDefaults::transMap()[$key] ?? null;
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

    /**
     * @return list<array{title: string, text: string}>
     */
    public function reasons(): array
    {
        return $this->pairs('reason_', 4, 'oriel.join_page.reasons');
    }

    /**
     * @return list<array{title: string, text: string}>
     */
    public function steps(): array
    {
        return $this->pairs('step_', 4, 'oriel.join_page.steps');
    }

    /**
     * @return list<string>
     */
    public function points(): array
    {
        $items = [];
        for ($i = 1; $i <= 4; $i++) {
            $items[] = $this->line('point_'.$i, 'oriel.join_page.who_points.'.($i - 1));
        }

        return $items;
    }

    /**
     * @return array<string, mixed>
     */
    private function layout(): array
    {
        $layout = $this->page?->layout();

        return is_array($layout) ? $layout : [];
    }

    /**
     * @return list<array{title: string, text: string}>
     */
    private function pairs(string $prefix, int $count, string $transBase): array
    {
        $items = [];
        for ($i = 1; $i <= $count; $i++) {
            $items[] = [
                'title' => $this->line($prefix.$i.'_title', $transBase.'.'.($i - 1).'.title'),
                'text' => $this->line($prefix.$i.'_text', $transBase.'.'.($i - 1).'.text'),
            ];
        }

        return $items;
    }
}
