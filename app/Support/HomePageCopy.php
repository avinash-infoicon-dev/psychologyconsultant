<?php

namespace App\Support;

use App\Models\CmsPage;
use App\Models\Plan;
use Illuminate\Support\Collection;

class HomePageCopy
{
    /**
     * @param  Collection<int, Plan>|null  $plans
     */
    public function __construct(
        private ?CmsPage $page = null,
        private ?Collection $plans = null,
    ) {}

    public function line(string $key, ?string $transKey = null): string
    {
        $layout = $this->layout();
        if (array_key_exists($key, $layout) && is_string($layout[$key])) {
            return $layout[$key];
        }

        $transKey ??= CmsHomeDefaults::transMap()[$key] ?? null;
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

    public function oncePrice(): string
    {
        $plan = $this->sellable()->first(fn (Plan $plan) => $plan->plan_type === Plan::TYPE_ON_DEMAND);

        return $plan ? $this->money($plan) : $this->line('pricing_once_price', 'oriel.pricing.once_price');
    }

    public function extraPrice(): string
    {
        $plan = $this->sellable()->first(fn (Plan $plan) => $plan->plan_type === Plan::TYPE_ADDON);

        return $plan ? $this->money($plan) : $this->line('pricing_extra_price', 'oriel.pricing.extra_price');
    }

    /**
     * @return list<array{key: string, name: string, text: string, count: string, delay: string, delay_sub: string, modes: string, modes_sub: string, price: string}>
     */
    public function subscriptionCards(): array
    {
        $cards = [];
        foreach ($this->sellable()->filter(fn (Plan $plan) => $plan->isSubscription())->values() as $plan) {
            $slug = (string) $plan->slug;
            $oriel = match ($slug) {
                'essential', 'essentiel' => 'essentiel',
                'standard' => 'standard',
                'intensive', 'intensif' => 'intensif',
                default => null,
            };
            $style = $oriel ?? $slug;
            $prefix = 'plan_'.$slug.'_';
            $base = $oriel ? 'oriel.pricing.plans.'.$oriel.'.' : null;

            $cards[] = [
                'key' => $style,
                'name' => $this->planLine($prefix.'name', $base ? $base.'name' : null, (string) $plan->name),
                'text' => $this->planLine($prefix.'text', $base ? $base.'text' : null, (string) ($plan->motto ?: '')),
                'count' => (string) ($plan->exchange_quota ?? ($base ? $this->line($prefix.'count', $base.'count') : '')),
                'delay' => $this->planLine($prefix.'delay', $base ? $base.'delay' : null, (string) ($plan->response_time_label ?: '')),
                'delay_sub' => $this->planLine($prefix.'delay_sub', $base ? $base.'delay_sub' : null, ''),
                'modes' => $this->planLine($prefix.'modes', $base ? $base.'modes' : null, ''),
                'modes_sub' => $this->planLine($prefix.'modes_sub', $base ? $base.'modes_sub' : null, ''),
                'price' => $this->money($plan),
            ];
        }

        if ($cards !== []) {
            return $cards;
        }

        $fallback = __('oriel.pricing.plans');
        if (! is_array($fallback)) {
            return [];
        }

        $cards = [];
        foreach ($fallback as $key => $plan) {
            if (! is_array($plan)) {
                continue;
            }
            $cards[] = [
                'key' => (string) $key,
                'name' => (string) ($plan['name'] ?? ''),
                'text' => (string) ($plan['text'] ?? ''),
                'count' => (string) ($plan['count'] ?? ''),
                'delay' => (string) ($plan['delay'] ?? ''),
                'delay_sub' => (string) ($plan['delay_sub'] ?? ''),
                'modes' => (string) ($plan['modes'] ?? ''),
                'modes_sub' => (string) ($plan['modes_sub'] ?? ''),
                'price' => (string) ($plan['price'] ?? ''),
            ];
        }

        return $cards;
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
     * @return Collection<int, Plan>
     */
    private function sellable(): Collection
    {
        return ($this->plans ?? collect())
            ->filter(fn (Plan $plan) => $plan->isSellable())
            ->values();
    }

    private function money(Plan $plan): string
    {
        return trim($plan->displayPrice().' '.$plan->currency);
    }

    private function planLine(string $key, ?string $transKey, string $fallback): string
    {
        $layout = $this->layout();
        if (array_key_exists($key, $layout) && is_string($layout[$key])) {
            return $layout[$key];
        }

        if ($transKey !== null) {
            $value = __($transKey);
            if (is_string($value) && $value !== $transKey) {
                return $value;
            }
        }

        return $fallback;
    }
}
