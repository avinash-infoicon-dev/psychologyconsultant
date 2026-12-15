<?php

namespace App\Http\Controllers\Backend\Cms;

use App\Http\Controllers\Controller;
use App\Services\Cms\CmsRatesPageService;
use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RatesContentController extends Controller
{
    public function __construct(
        protected CmsRatesPageService $rates,
    ) {}

    public function edit(): View
    {
        return view('backend.cms.site.rates', [
            'page' => $this->rates->ensure(),
            'locales' => Locales::codes(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $page = $this->rates->ensure();
        $data = $this->validated($request);

        DB::transaction(function () use ($page, $data) {
            $page->load('translations');

            foreach (Locales::codes() as $locale) {
                $row = $data['translations'][$locale] ?? [];
                $existing = $page->translations->firstWhere('locale', $locale);
                $layout = is_array($existing?->layout) ? $existing->layout : [];
                $layout = array_merge($layout, $row['layout'] ?? []);
                unset($row['layout']);

                $page->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $row['title'] ?? $existing?->title,
                        'content' => $existing?->content,
                        'meta_title' => $row['meta_title'] ?? $existing?->meta_title,
                        'meta_description' => $row['meta_description'] ?? $existing?->meta_description,
                        'layout' => $layout,
                    ]
                );
            }
        });

        return redirect()->route('admin.cms.rates.edit')
            ->with('success', __('backend.cms.pages.rates_updated'));
    }

    /**
     * @return array{translations: array<string, array<string, mixed>>}
     */
    protected function validated(Request $request): array
    {
        $localeRules = [];
        foreach (Locales::codes() as $locale) {
            $localeRules["translations.{$locale}.title"] = ['required', 'string', 'max:255'];
            $localeRules["translations.{$locale}.meta_title"] = ['nullable', 'string', 'max:255'];
            $localeRules["translations.{$locale}.meta_description"] = ['nullable', 'string', 'max:500'];
            $localeRules["translations.{$locale}.layout"] = ['nullable', 'array'];
            $localeRules["translations.{$locale}.layout.*"] = ['nullable', 'string', 'max:8000'];
        }

        return $request->validate(array_merge([
            'translations' => ['required', 'array'],
        ], $localeRules));
    }
}
