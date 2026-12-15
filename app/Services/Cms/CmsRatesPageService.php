<?php

namespace App\Services\Cms;

use App\Models\CmsCategory;
use App\Models\CmsPage;
use App\Support\CmsRatesDefaults;
use App\Support\Locales;

class CmsRatesPageService
{
    public function ensure(): CmsPage
    {
        $categoryId = CmsCategory::query()->where('slug', 'company')->value('id');

        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'rates'],
            [
                'cms_category_id' => $categoryId,
                'template' => CmsPage::TEMPLATE_DEFAULT,
                'is_active' => true,
                'sort_order' => 20,
                'published_at' => now(),
            ]
        );

        $page->load('translations');

        foreach (Locales::codes() as $locale) {
            $existing = $page->translations->firstWhere('locale', $locale);
            $defaults = CmsRatesDefaults::orielLayout($locale);
            $layout = is_array($existing?->layout) ? $existing->layout : [];
            $merged = $layout + $defaults;
            $title = $locale === 'fr_CH' ? 'Tarifs' : 'Rates';

            if ($existing) {
                if ($merged !== $layout) {
                    $existing->update(['layout' => $merged]);
                }
                continue;
            }

            $page->translations()->create([
                'locale' => $locale,
                'title' => $title,
                'content' => $title,
                'meta_title' => $title,
                'layout' => $merged,
            ]);
        }

        return $page->fresh('translations');
    }
}
