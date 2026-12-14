<?php

namespace App\Support;

class CmsAboutDefaults
{
    /**
     * @return array<string, string>
     */
    public static function layout(string $locale): array
    {
        $out = [];
        foreach (self::transMap() as $key => $transKey) {
            $out[$key] = self::line($locale, $transKey);
        }

        foreach (['steps' => 'guide_step_', 'benefits' => 'guide_benefit_'] as $source => $prefix) {
            $items = trans('oriel.guide.'.$source, [], $locale);
            if (! is_array($items) || $items === []) {
                $items = trans('oriel.guide.'.$source, [], 'en');
            }
            if (! is_array($items)) {
                continue;
            }
            foreach (array_values($items) as $index => $item) {
                if (! is_array($item)) {
                    continue;
                }
                $n = $index + 1;
                $out[$prefix.$n.'_title'] = is_string($item['title'] ?? null) ? $item['title'] : '';
                $out[$prefix.$n.'_text'] = is_string($item['text'] ?? null) ? $item['text'] : '';
            }
        }

        $points = trans('oriel.guide.offer_points', [], $locale);
        if (! is_array($points) || $points === []) {
            $points = trans('oriel.guide.offer_points', [], 'en');
        }
        if (is_array($points)) {
            foreach (array_values($points) as $index => $point) {
                $out['guide_offer_'.($index + 1)] = is_string($point) ? $point : '';
            }
        }

        return $out;
    }

    /**
     * @return list<string>
     */
    public static function imageKeys(): array
    {
        return ['guide_scene', 'guide_write_image', 'guide_voice_image'];
    }

    /**
     * @return array<string, list<string>>
     */
    public static function sections(): array
    {
        return [
            'hero' => ['guide_title', 'guide_lead', 'guide_text', 'guide_exchange', 'guide_rates', 'guide_chat_1', 'guide_time_1', 'guide_chat_2', 'guide_time_2', 'guide_audio'],
            'steps' => ['guide_steps_title', 'guide_step_1_title', 'guide_step_1_text', 'guide_step_2_title', 'guide_step_2_text', 'guide_step_3_title', 'guide_step_3_text', 'guide_step_4_title', 'guide_step_4_text'],
            'ways' => ['guide_ways_title', 'guide_write_title', 'guide_write_text', 'guide_voice_title', 'guide_voice_text'],
            'offer' => ['guide_offer_title', 'guide_offer_unit', 'guide_plans', 'guide_offer_1', 'guide_offer_2', 'guide_offer_3', 'guide_offer_4', 'guide_benefit_1_title', 'guide_benefit_1_text', 'guide_benefit_2_title', 'guide_benefit_2_text', 'guide_benefit_3_title', 'guide_benefit_3_text', 'guide_benefit_4_title', 'guide_benefit_4_text'],
            'cta' => ['guide_cta_title', 'guide_cta_text', 'guide_disclaimer'],
        ];
    }

    public static function isLong(string $key): bool
    {
        return str_ends_with($key, '_text')
            || str_ends_with($key, '_lead')
            || in_array($key, ['guide_chat_1', 'guide_chat_2', 'guide_disclaimer'], true);
    }

    /**
     * @return array<string, string>
     */
    public static function transMap(): array
    {
        return [
            'guide_title' => 'oriel.guide.title',
            'guide_lead' => 'oriel.guide.lead',
            'guide_text' => 'oriel.guide.text',
            'guide_exchange' => 'oriel.guide.exchange',
            'guide_rates' => 'oriel.guide.rates',
            'guide_chat_1' => 'oriel.guide.chat_1',
            'guide_time_1' => 'oriel.guide.time_1',
            'guide_chat_2' => 'oriel.guide.chat_2',
            'guide_time_2' => 'oriel.guide.time_2',
            'guide_audio' => 'oriel.guide.audio',
            'guide_steps_title' => 'oriel.guide.steps_title',
            'guide_ways_title' => 'oriel.guide.ways_title',
            'guide_write_title' => 'oriel.guide.write_title',
            'guide_write_text' => 'oriel.guide.write_text',
            'guide_voice_title' => 'oriel.guide.voice_title',
            'guide_voice_text' => 'oriel.guide.voice_text',
            'guide_offer_title' => 'oriel.guide.offer_title',
            'guide_offer_unit' => 'oriel.guide.offer_unit',
            'guide_plans' => 'oriel.guide.plans',
            'guide_cta_title' => 'oriel.guide.cta_title',
            'guide_cta_text' => 'oriel.guide.cta_text',
            'guide_disclaimer' => 'oriel.guide.disclaimer',
        ];
    }

    public static function line(string $locale, string $key): string
    {
        $value = trans($key, [], $locale);
        if (! is_string($value) || $value === $key || $value === '') {
            $value = trans($key, [], 'en');
        }

        return is_string($value) && $value !== $key ? $value : '';
    }

    public static function sectionLabel(string $section): string
    {
        return self::labels()['section_'.$section] ?? $section;
    }

    public static function label(string $key): string
    {
        return self::labels()[$key] ?? str_replace('_', ' ', $key);
    }

    /**
     * @return array<string, string>
     */
    private static function labels(): array
    {
        $en = [
            'section_hero' => 'Hero',
            'section_steps' => 'Steps',
            'section_ways' => 'Ways of exchanging',
            'section_offer' => 'First exchange and benefits',
            'section_cta' => 'Closing banner',
            'guide_scene' => 'Hero photo',
            'guide_write_image' => 'Writing photo',
            'guide_voice_image' => 'Voice photo',
            'guide_title' => 'Title',
            'guide_lead' => 'Lead',
            'guide_text' => 'Introduction',
            'guide_exchange' => 'Button: exchange',
            'guide_rates' => 'Button: rates',
            'guide_chat_1' => 'Chat message 1',
            'guide_time_1' => 'Time 1',
            'guide_chat_2' => 'Chat message 2',
            'guide_time_2' => 'Time 2',
            'guide_audio' => 'Audio length',
            'guide_steps_title' => 'Steps title',
            'guide_step_1_title' => 'Step 1 title',
            'guide_step_1_text' => 'Step 1 text',
            'guide_step_2_title' => 'Step 2 title',
            'guide_step_2_text' => 'Step 2 text',
            'guide_step_3_title' => 'Step 3 title',
            'guide_step_3_text' => 'Step 3 text',
            'guide_step_4_title' => 'Step 4 title',
            'guide_step_4_text' => 'Step 4 text',
            'guide_ways_title' => 'Section title',
            'guide_write_title' => 'Writing title',
            'guide_write_text' => 'Writing text',
            'guide_voice_title' => 'Voice title',
            'guide_voice_text' => 'Voice text',
            'guide_offer_title' => 'Offer title',
            'guide_offer_unit' => 'Price unit',
            'guide_plans' => 'Plans button',
            'guide_offer_1' => 'Point 1',
            'guide_offer_2' => 'Point 2',
            'guide_offer_3' => 'Point 3',
            'guide_offer_4' => 'Point 4',
            'guide_benefit_1_title' => 'Benefit 1 title',
            'guide_benefit_1_text' => 'Benefit 1 text',
            'guide_benefit_2_title' => 'Benefit 2 title',
            'guide_benefit_2_text' => 'Benefit 2 text',
            'guide_benefit_3_title' => 'Benefit 3 title',
            'guide_benefit_3_text' => 'Benefit 3 text',
            'guide_benefit_4_title' => 'Benefit 4 title',
            'guide_benefit_4_text' => 'Benefit 4 text',
            'guide_cta_title' => 'Banner title',
            'guide_cta_text' => 'Banner text',
            'guide_disclaimer' => 'Disclaimer',
        ];

        if (! str_starts_with(app()->getLocale(), 'fr')) {
            return $en;
        }

        return [
            'section_hero' => 'Bandeau',
            'section_steps' => 'Étapes',
            'section_ways' => 'Modes d’échange',
            'section_offer' => 'Premier échange et avantages',
            'section_cta' => 'Bandeau de fin',
            'guide_scene' => 'Photo du bandeau',
            'guide_write_image' => 'Photo écriture',
            'guide_voice_image' => 'Photo voix',
            'guide_title' => 'Titre',
            'guide_lead' => 'Accroche',
            'guide_text' => 'Introduction',
            'guide_exchange' => 'Bouton : échanger',
            'guide_rates' => 'Bouton : tarifs',
            'guide_chat_1' => 'Message 1',
            'guide_time_1' => 'Heure 1',
            'guide_chat_2' => 'Message 2',
            'guide_time_2' => 'Heure 2',
            'guide_audio' => 'Durée audio',
            'guide_steps_title' => 'Titre des étapes',
            'guide_step_1_title' => 'Étape 1, titre',
            'guide_step_1_text' => 'Étape 1, texte',
            'guide_step_2_title' => 'Étape 2, titre',
            'guide_step_2_text' => 'Étape 2, texte',
            'guide_step_3_title' => 'Étape 3, titre',
            'guide_step_3_text' => 'Étape 3, texte',
            'guide_step_4_title' => 'Étape 4, titre',
            'guide_step_4_text' => 'Étape 4, texte',
            'guide_ways_title' => 'Titre de section',
            'guide_write_title' => 'Écriture, titre',
            'guide_write_text' => 'Écriture, texte',
            'guide_voice_title' => 'Voix, titre',
            'guide_voice_text' => 'Voix, texte',
            'guide_offer_title' => 'Offre, titre',
            'guide_offer_unit' => 'Unité du prix',
            'guide_plans' => 'Bouton formules',
            'guide_offer_1' => 'Point 1',
            'guide_offer_2' => 'Point 2',
            'guide_offer_3' => 'Point 3',
            'guide_offer_4' => 'Point 4',
            'guide_benefit_1_title' => 'Avantage 1, titre',
            'guide_benefit_1_text' => 'Avantage 1, texte',
            'guide_benefit_2_title' => 'Avantage 2, titre',
            'guide_benefit_2_text' => 'Avantage 2, texte',
            'guide_benefit_3_title' => 'Avantage 3, titre',
            'guide_benefit_3_text' => 'Avantage 3, texte',
            'guide_benefit_4_title' => 'Avantage 4, titre',
            'guide_benefit_4_text' => 'Avantage 4, texte',
            'guide_cta_title' => 'Titre du bandeau',
            'guide_cta_text' => 'Texte du bandeau',
            'guide_disclaimer' => 'Mention',
        ];
    }
}
