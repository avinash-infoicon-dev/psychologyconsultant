<?php

namespace App\Support;

class CmsJoinDefaults
{
    /**
     * @return array<string, string>
     */
    public static function orielLayout(string $locale): array
    {
        $out = [];
        foreach (self::transMap() as $key => $transKey) {
            $value = trans($transKey, [], $locale);
            $out[$key] = is_string($value) && $value !== $transKey ? $value : '';
        }

        return $out;
    }

    /**
     * @return list<string>
     */
    public static function imageKeys(): array
    {
        return ['join_hero', 'join_origin', 'join_plant'];
    }

    /**
     * @return array<string, list<string>>
     */
    public static function sections(): array
    {
        return [
            'hero' => ['kicker', 'title_1', 'title_2', 'text', 'button'],
            'why' => ['why_title', 'reason_1_title', 'reason_1_text', 'reason_2_title', 'reason_2_text', 'reason_3_title', 'reason_3_text', 'reason_4_title', 'reason_4_text'],
            'how' => ['how_title', 'step_1_title', 'step_1_text', 'step_2_title', 'step_2_text', 'step_3_title', 'step_3_text', 'step_4_title', 'step_4_text'],
            'who' => ['who_title', 'who_text', 'point_1', 'point_2', 'point_3', 'point_4'],
            'origin' => ['origin_kicker', 'origin_title', 'origin_text'],
            'cta' => ['cta_title', 'cta_text'],
        ];
    }

    public static function isLong(string $key): bool
    {
        return str_ends_with($key, '_text') || $key === 'who_text';
    }

    public static function sectionLabel(string $section): string
    {
        return self::label('section_'.$section);
    }

    public static function label(string $key): string
    {
        return self::labels()[$key] ?? str_replace('_', ' ', $key);
    }

    /**
     * @return array<string, string>
     */
    public static function transMap(): array
    {
        return [
            'kicker' => 'oriel.join_page.kicker',
            'title_1' => 'oriel.join_page.title_1',
            'title_2' => 'oriel.join_page.title_2',
            'text' => 'oriel.join_page.text',
            'button' => 'oriel.join_page.button',
            'why_title' => 'oriel.join_page.why_title',
            'reason_1_title' => 'oriel.join_page.reasons.0.title',
            'reason_1_text' => 'oriel.join_page.reasons.0.text',
            'reason_2_title' => 'oriel.join_page.reasons.1.title',
            'reason_2_text' => 'oriel.join_page.reasons.1.text',
            'reason_3_title' => 'oriel.join_page.reasons.2.title',
            'reason_3_text' => 'oriel.join_page.reasons.2.text',
            'reason_4_title' => 'oriel.join_page.reasons.3.title',
            'reason_4_text' => 'oriel.join_page.reasons.3.text',
            'how_title' => 'oriel.join_page.how_title',
            'step_1_title' => 'oriel.join_page.steps.0.title',
            'step_1_text' => 'oriel.join_page.steps.0.text',
            'step_2_title' => 'oriel.join_page.steps.1.title',
            'step_2_text' => 'oriel.join_page.steps.1.text',
            'step_3_title' => 'oriel.join_page.steps.2.title',
            'step_3_text' => 'oriel.join_page.steps.2.text',
            'step_4_title' => 'oriel.join_page.steps.3.title',
            'step_4_text' => 'oriel.join_page.steps.3.text',
            'who_title' => 'oriel.join_page.who_title',
            'who_text' => 'oriel.join_page.who_text',
            'point_1' => 'oriel.join_page.who_points.0',
            'point_2' => 'oriel.join_page.who_points.1',
            'point_3' => 'oriel.join_page.who_points.2',
            'point_4' => 'oriel.join_page.who_points.3',
            'origin_kicker' => 'oriel.join_page.origin_kicker',
            'origin_title' => 'oriel.join_page.origin_title',
            'origin_text' => 'oriel.join_page.origin_text',
            'cta_title' => 'oriel.join_page.cta_title',
            'cta_text' => 'oriel.join_page.cta_text',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function labels(): array
    {
        $en = [
            'section_hero' => 'Hero',
            'section_why' => 'Why join',
            'section_how' => 'How it works',
            'section_who' => 'Who it is for',
            'section_origin' => 'Origin',
            'section_cta' => 'Closing banner',
            'join_hero' => 'Hero photo',
            'join_origin' => 'Origin photo',
            'join_plant' => 'Closing photo',
            'kicker' => 'Kicker',
            'title_1' => 'Title, line 1',
            'title_2' => 'Title, line 2',
            'text' => 'Introduction',
            'button' => 'Button',
            'why_title' => 'Section title',
            'how_title' => 'Section title',
            'who_title' => 'Section title',
            'who_text' => 'Introduction',
            'origin_kicker' => 'Kicker',
            'origin_title' => 'Title',
            'origin_text' => 'Text',
            'cta_title' => 'Title',
            'cta_text' => 'Text',
        ];
        foreach ([1, 2, 3, 4] as $n) {
            $en['reason_'.$n.'_title'] = 'Reason '.$n.' title';
            $en['reason_'.$n.'_text'] = 'Reason '.$n.' text';
            $en['step_'.$n.'_title'] = 'Step '.$n.' title';
            $en['step_'.$n.'_text'] = 'Step '.$n.' text';
            $en['point_'.$n] = 'Point '.$n;
        }

        if (! str_starts_with(app()->getLocale(), 'fr')) {
            return $en;
        }

        $fr = [
            'section_hero' => 'Bandeau',
            'section_why' => 'Pourquoi rejoindre',
            'section_how' => 'Comment ça marche',
            'section_who' => 'À qui s’adresse la plateforme',
            'section_origin' => 'Origine',
            'section_cta' => 'Bandeau final',
            'join_hero' => 'Photo du bandeau',
            'join_origin' => 'Photo origine',
            'join_plant' => 'Photo finale',
            'kicker' => 'Surtitre',
            'title_1' => 'Titre, ligne 1',
            'title_2' => 'Titre, ligne 2',
            'text' => 'Introduction',
            'button' => 'Bouton',
            'why_title' => 'Titre de section',
            'how_title' => 'Titre de section',
            'who_title' => 'Titre de section',
            'who_text' => 'Introduction',
            'origin_kicker' => 'Surtitre',
            'origin_title' => 'Titre',
            'origin_text' => 'Texte',
            'cta_title' => 'Titre',
            'cta_text' => 'Texte',
        ];
        foreach ([1, 2, 3, 4] as $n) {
            $fr['reason_'.$n.'_title'] = 'Raison '.$n.', titre';
            $fr['reason_'.$n.'_text'] = 'Raison '.$n.', texte';
            $fr['step_'.$n.'_title'] = 'Étape '.$n.', titre';
            $fr['step_'.$n.'_text'] = 'Étape '.$n.', texte';
            $fr['point_'.$n] = 'Point '.$n;
        }

        return $fr;
    }
}
