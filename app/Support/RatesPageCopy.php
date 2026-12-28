<?php

namespace App\Support;

use App\Models\CmsPage;
use App\Models\Plan;
use Illuminate\Support\Collection;

class RatesPageCopy
{
    private HomePageCopy $home;

    /**
     * @param  Collection<int, Plan>|null  $plans
     */
    public function __construct(
        private ?CmsPage $page = null,
        private ?Collection $plans = null,
        ?CmsPage $homePage = null,
    ) {
        $this->home = new HomePageCopy($homePage, $plans);
    }

    public function line(string $key, ?string $transKey = null): string
    {
        $layout = $this->layout();
        if (array_key_exists($key, $layout) && is_string($layout[$key])) {
            return $layout[$key];
        }

        $transKey ??= 'oriel.rates_page.'.$key;
        $value = __($transKey);

        return is_string($value) && $value !== $transKey ? $value : '';
    }

    /**
     * @return list<array{key: string, name: string, text: string, count: string, delay: string, delay_sub: string, modes: string, modes_sub: string, price: string, id: int|null}>
     */
    public function cards(): array
    {
        $cards = [];
        foreach ($this->subscriptions() as $index => $plan) {
            $card = $this->home->subscriptionCards()[$index] ?? null;
            if (! is_array($card)) {
                continue;
            }
            $card['id'] = $plan->id;
            $cards[] = $card;
        }

        return $cards;
    }

    public function oncePrice(): string
    {
        return $this->home->oncePrice();
    }

    public function extraPrice(): string
    {
        return $this->home->extraPrice();
    }

    public function oncePlanId(): ?int
    {
        return $this->onDemand()?->id;
    }

    public function extraPlanId(): ?int
    {
        return $this->sellable()->first(fn (Plan $plan) => $plan->plan_type === Plan::TYPE_ADDON)?->id;
    }

    public function onceCount(): string
    {
        $custom = $this->stored('once_count');
        if ($custom !== null && $custom !== '') {
            return $custom;
        }

        $plan = $this->onDemand();
        $fallback = $this->line('once_count');
        if ($plan && $plan->exchange_quota !== null && preg_match('/^\d+/', $fallback) === 1) {
            return (string) preg_replace('/^\d+/', (string) $plan->exchange_quota, $fallback, 1);
        }

        return $fallback;
    }

    /**
     * @return array{columns: list<string>, rows: list<array{label: string, strong: bool, checks: list<bool>|null, cells: list<string>|null}>}
     */
    public function table(): array
    {
        $plans = $this->columnPlans();
        $month = trim(str_replace('/', '', (string) __('oriel.pricing.per_month_price')));
        $responseFallback = $this->rowCells(1);
        $daysFallback = $this->rowCells(2);
        $extraNa = $this->rowCells(6)[0] ?? '';

        $columns = [];
        $included = [];
        $response = [];
        $days = [];
        $text = [];
        $dictation = [];
        $audio = [];
        $extra = [];
        $price = [];

        foreach ($plans as $index => $plan) {
            $columns[] = $this->columnName($plan, $index);
            $quota = (string) ($plan->exchange_quota ?? '');
            $included[] = $plan->isSubscription() && $month !== '' ? trim($quota.' / '.$month) : $quota;
            $response[] = $this->stored('rates_response_'.str_replace('-', '_', (string) $plan->slug)) ?: (string) ($responseFallback[$index] ?? '');
            $days[] = $this->stored('rates_days_'.str_replace('-', '_', (string) $plan->slug)) ?: (string) ($daysFallback[$index] ?? '');
            $text[] = $plan->allowsChannel(Plan::CHANNEL_TEXT);
            $dictation[] = $plan->allowsChannel(Plan::CHANNEL_DICTATION);
            $audio[] = $plan->allowsChannel(Plan::CHANNEL_AUDIO);
            $extra[] = $plan->isSubscription() ? $this->extraPrice() : $extraNa;
            $money = trim($plan->displayPrice().' '.$plan->currency);
            $price[] = $plan->isSubscription()
                ? trim($money.' '.__('oriel.pricing.per_month_price'))
                : trim($money.' '.$this->line('once_unit'));
        }

        return [
            'columns' => $columns,
            'rows' => [
                $this->textRow('row_exchanges', $included, false, 'oriel.rates_page.rows.0.label'),
                $this->textRow('row_response', $response, false, 'oriel.rates_page.rows.1.label'),
                $this->textRow('row_days', $days, false, 'oriel.rates_page.rows.2.label'),
                $this->checkRow('row_text', $text, 'oriel.rates_page.rows.3.label'),
                $this->checkRow('row_dictation', $dictation, 'oriel.rates_page.rows.4.label'),
                $this->checkRow('row_audio', $audio, 'oriel.rates_page.rows.5.label'),
                $this->textRow('row_extra', $extra, false, 'oriel.rates_page.rows.6.label'),
                $this->textRow('row_price', $price, true, 'oriel.rates_page.rows.7.label'),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function layout(): array
    {
        $layout = $this->page?->layout();

        return is_array($layout) ? $layout : [];
    }

    private function onDemand(): ?Plan
    {
        return $this->sellable()->first(fn (Plan $plan) => $plan->plan_type === Plan::TYPE_ON_DEMAND);
    }

    /**
     * @return Collection<int, Plan>
     */
    private function subscriptions(): Collection
    {
        return $this->sellable()
            ->filter(fn (Plan $plan) => $plan->isSubscription())
            ->values();
    }

    /**
     * @return list<Plan>
     */
    private function columnPlans(): array
    {
        return collect([$this->onDemand()])
            ->filter()
            ->merge($this->subscriptions())
            ->values()
            ->all();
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

    private function columnName(Plan $plan, int $index): string
    {
        $stored = $this->stored('rates_name_'.$plan->slug);
        if ($stored !== null && $stored !== '') {
            return $stored;
        }

        if ($plan->plan_type === Plan::TYPE_ON_DEMAND) {
            $name = $this->line('once_name');

            return $name !== '' ? $name : (string) $plan->name;
        }

        foreach ($this->cards() as $card) {
            if (($card['id'] ?? null) === $plan->id && is_string($card['name'] ?? null) && $card['name'] !== '') {
                return $card['name'];
            }
        }

        $columns = trans('oriel.rates_page.columns');
        if (is_array($columns) && is_string($columns[$index] ?? null) && $columns[$index] !== '') {
            return $columns[$index];
        }

        return (string) $plan->name;
    }

    private function stored(string $key): ?string
    {
        $layout = $this->layout();
        if (! array_key_exists($key, $layout) || ! is_string($layout[$key])) {
            return null;
        }

        return $layout[$key];
    }

    /**
     * @return list<string>
     */
    private function rowCells(int $index): array
    {
        $rows = trans('oriel.rates_page.rows');
        $cells = is_array($rows) ? ($rows[$index]['cells'] ?? []) : [];

        return is_array($cells) ? array_values($cells) : [];
    }

    /**
     * @param  list<string>  $cells
     * @return array{label: string, strong: bool, checks: null, cells: list<string>}
     */
    private function textRow(string $labelKey, array $cells, bool $strong = false, ?string $transKey = null): array
    {
        return [
            'label' => $this->line($labelKey, $transKey),
            'strong' => $strong,
            'checks' => null,
            'cells' => $cells,
        ];
    }

    /**
     * @param  list<bool>  $checks
     * @return array{label: string, strong: bool, checks: list<bool>, cells: null}
     */
    private function checkRow(string $labelKey, array $checks, ?string $transKey = null): array
    {
        return [
            'label' => $this->line($labelKey, $transKey),
            'strong' => false,
            'checks' => $checks,
            'cells' => null,
        ];
    }
}
