<?php

namespace App\Http\Controllers\Backend\Cms;

use App\Http\Controllers\Controller;
use App\Services\Cms\CmsLayoutPageService;
use App\Support\CmsChromeDefaults;
use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChromeContentController extends Controller
{
    public function __construct(protected CmsLayoutPageService $pages) {}

    public function edit(): View
    {
        return view('backend.cms.site.chrome', [
            'page' => $this->pages->ensure(
                'chrome',
                'Navigation',
                'Navigation',
                fn (string $locale) => CmsChromeDefaults::orielLayout($locale),
            ),
            'locales' => Locales::codes(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $page = $this->pages->ensure(
            'chrome',
            'Navigation',
            'Navigation',
            fn (string $locale) => CmsChromeDefaults::orielLayout($locale),
        );
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($page, $data) {
            $page->load('translations');

            foreach (Locales::codes() as $locale) {
                $row = $data['translations'][$locale] ?? [];
                $existing = $page->translations->firstWhere('locale', $locale);
                $layout = is_array($existing?->layout) ? $existing->layout : [];
                $layout = array_merge($layout, $row['layout'] ?? []);

                $page->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $row['title'] ?? $existing?->title,
                        'content' => $existing?->content,
                        'meta_title' => $existing?->meta_title,
                        'layout' => $layout,
                    ]
                );
            }
        });

        return redirect()->route('admin.cms.chrome.edit')
            ->with('success', __('backend.cms.pages.chrome_updated'));
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        $localeRules = ['translations' => ['required', 'array']];
        foreach (Locales::codes() as $locale) {
            $localeRules["translations.{$locale}.title"] = ['required', 'string', 'max:255'];
            $localeRules["translations.{$locale}.layout"] = ['nullable', 'array'];
            $localeRules["translations.{$locale}.layout.*"] = ['nullable', 'string', 'max:8000'];
        }

        return $localeRules;
    }
}
