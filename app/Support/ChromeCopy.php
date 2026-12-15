<?php

namespace App\Support;

use App\Models\CmsPage;

class ChromeCopy
{
    private static ?self $current = null;

    public function __construct(private ?CmsPage $page = null) {}

    public static function current(): self
    {
        if (self::$current instanceof self) {
            return self::$current;
        }

        $page = CmsPage::query()
            ->where('slug', 'chrome')
            ->with('translations')
            ->first();

        return self::$current = new self($page);
    }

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

    /**
     * @return array<string, string>
     */
    public function legalLinks(): array
    {
        $slugs = [
            'terms-and-conditions' => 'oriel.footer.terms',
            'cookie-policy' => 'oriel.footer.cookies',
            'privacy-policy' => 'oriel.footer.privacy',
            'gdpr-policy' => 'oriel.footer.gdpr',
            'legal-notice' => 'oriel.footer.legal',
        ];

        $pages = CmsPage::query()
            ->published()
            ->whereIn('slug', array_keys($slugs))
            ->with('translations')
            ->get()
            ->keyBy('slug');

        $links = [];
        foreach ($slugs as $slug => $transKey) {
            $title = trim((string) ($pages->get($slug)?->title ?? ''));
            $fallback = __($transKey);
            $links[$slug] = $title !== '' ? $title : (is_string($fallback) ? $fallback : $slug);
        }

        return $links;
    }
}
