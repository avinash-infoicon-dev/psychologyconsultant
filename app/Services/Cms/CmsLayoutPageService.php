<?php

namespace App\Services\Cms;

use App\Models\CmsCategory;
use App\Models\CmsPage;
use App\Support\Locales;

class CmsLayoutPageService
{
    /**
     * @param  callable(string): array<string, string>  $defaultsForLocale
     */
    public function ensure(string $slug, string $titleEn, string $titleFr, callable $defaultsForLocale): CmsPage
    {
        $categoryId = CmsCategory::query()->where('slug', 'company')->value('id');

        $page = CmsPage::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'cms_category_id' => $categoryId,
                'template' => CmsPage::TEMPLATE_DEFAULT,
                'is_active' => true,
                'sort_order' => 30,
                'published_at' => now(),
            ]
        );

        $page->load('translations');

        foreach (Locales::codes() as $locale) {
            $existing = $page->translations->firstWhere('locale', $locale);
            $defaults = $defaultsForLocale($locale);
            $layout = is_array($existing?->layout) ? $existing->layout : [];
            $merged = $layout + $defaults;
            $title = $locale === 'fr_CH' ? $titleFr : $titleEn;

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
