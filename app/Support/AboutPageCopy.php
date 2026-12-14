<?php

namespace App\Support;

use App\Models\CmsPage;
use App\Models\Plan;

class AboutPageCopy
{
    public function __construct(private ?CmsPage $page = null) {}

    public function line(string $key, ?string $transKey = null): string
    {
        $layout = $this->layout();
        if (array_key_exists($key, $layout) && is_string($layout[$key])) {
            return $layout[$key];
        }

        $transKey ??= CmsAboutDefaults::transMap()[$key] ?? null;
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

    public function offerPrice(): string
    {
        $plan = Plan::query()
            ->where('plan_type', Plan::TYPE_ON_DEMAND)
            ->where('is_active', true)
            ->where('status', Plan::STATUS_ACTIVE)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($plan) {
            return trim($plan->displayPrice().' '.$plan->currency);
        }

        return $this->line('guide_offer_price', 'oriel.guide.offer_price');
    }

    /**
     * @return list<array{title: string, text: string}>
     */
    public function steps(): array
    {
        return $this->pairs('guide_step_', 4, 'oriel.guide.steps');
    }

    /**
     * @return list<array{title: string, text: string}>
     */
    public function benefits(): array
    {
        return $this->pairs('guide_benefit_', 4, 'oriel.guide.benefits');
    }

    /**
     * @return list<string>
     */
    public function offerPoints(): array
    {
        $layout = $this->layout();
        $stored = false;
        for ($n = 1; $n <= 4; $n++) {
            if (array_key_exists('guide_offer_'.$n, $layout)) {
                $stored = true;
                break;
            }
        }

        if ($stored) {
            $points = [];
            for ($n = 1; $n <= 4; $n++) {
                $point = trim((string) ($layout['guide_offer_'.$n] ?? ''));
                if ($point !== '') {
                    $points[] = $point;
                }
            }

            return $points;
        }

        $fallback = __('oriel.guide.offer_points');
        if (! is_array($fallback)) {
            return [];
        }

        return array_values(array_filter($fallback, 'is_string'));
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
    private function pairs(string $prefix, int $count, string $transKey): array
    {
        $layout = $this->layout();
        $stored = false;
        for ($n = 1; $n <= $count; $n++) {
            if (array_key_exists($prefix.$n.'_title', $layout) || array_key_exists($prefix.$n.'_text', $layout)) {
                $stored = true;
                break;
            }
        }

        if ($stored) {
            $items = [];
            for ($n = 1; $n <= $count; $n++) {
                $title = trim((string) ($layout[$prefix.$n.'_title'] ?? ''));
                $text = trim((string) ($layout[$prefix.$n.'_text'] ?? ''));
                if ($title === '' && $text === '') {
                    continue;
                }
                $items[] = ['title' => $title, 'text' => $text];
            }

            return $items;
        }

        $fallback = __($transKey);
        if (! is_array($fallback)) {
            return [];
        }

        $items = [];
        foreach ($fallback as $item) {
            if (! is_array($item)) {
                continue;
            }
            $items[] = [
                'title' => (string) ($item['title'] ?? ''),
                'text' => (string) ($item['text'] ?? ''),
            ];
        }

        return $items;
    }
}
