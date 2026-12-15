<?php

namespace App\Support;

class CmsRatesDefaults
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
     * @return array<string, list<string>>
     */
    public static function sections(): array
    {
        return [
            'hero' => ['crumb', 'title', 'text', 'discover', 'compare'],
            'what' => ['what_title', 'what_1_title', 'what_1_text', 'what_2_title', 'what_2_text', 'what_note'],
            'once' => ['once_title', 'once_text', 'once_name', 'once_desc', 'once_count', 'once_delay', 'once_mode', 'once_unit', 'once_button'],
            'monthly' => ['monthly_title', 'monthly_text', 'compare_link', 'per_month', 'delay_label', 'modes_label', 'per_month_price', 'fair_use', 'extra_title', 'extra_text', 'extra_unit'],
            'table' => ['table_title', 'table_text', 'table_feature', 'row_exchanges', 'row_response', 'row_days', 'row_text', 'row_dictation', 'row_audio', 'row_extra', 'row_price', 'rates_response_on_demand', 'rates_response_essential', 'rates_response_standard', 'rates_response_intensive', 'rates_days_on_demand', 'rates_days_essential', 'rates_days_standard', 'rates_days_intensive', 'choose', 'choose_row'],
            'faq' => ['faq_kicker', 'faq_title', 'faq_text'],
            'cta' => ['cta_title', 'cta_text', 'cta_plans', 'cta_once'],
        ];
    }

    public static function isLong(string $key): bool
    {
        return str_ends_with($key, '_text')
            || in_array($key, ['what_note', 'once_desc', 'once_delay', 'once_mode', 'fair_use'], true);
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
            'crumb' => 'oriel.rates_page.crumb',
            'title' => 'oriel.rates_page.title',
            'text' => 'oriel.rates_page.text',
            'discover' => 'oriel.rates_page.discover',
            'compare' => 'oriel.rates_page.compare',
            'what_title' => 'oriel.rates_page.what_title',
            'what_1_title' => 'oriel.rates_page.what_steps.0.title',
            'what_1_text' => 'oriel.rates_page.what_steps.0.text',
            'what_2_title' => 'oriel.rates_page.what_steps.1.title',
            'what_2_text' => 'oriel.rates_page.what_steps.1.text',
            'what_note' => 'oriel.rates_page.what_note',
            'once_title' => 'oriel.rates_page.once_title',
            'once_text' => 'oriel.rates_page.once_text',
            'once_name' => 'oriel.rates_page.once_name',
            'once_desc' => 'oriel.rates_page.once_desc',
            'once_count' => 'oriel.rates_page.once_count',
            'once_delay' => 'oriel.rates_page.once_delay',
            'once_mode' => 'oriel.rates_page.once_mode',
            'once_unit' => 'oriel.rates_page.once_unit',
            'once_button' => 'oriel.rates_page.once_button',
            'monthly_title' => 'oriel.rates_page.monthly_title',
            'monthly_text' => 'oriel.rates_page.monthly_text',
            'compare_link' => 'oriel.rates_page.compare_link',
            'per_month' => 'oriel.pricing.per_month',
            'delay_label' => 'oriel.pricing.delay_label',
            'modes_label' => 'oriel.pricing.modes_label',
            'per_month_price' => 'oriel.pricing.per_month_price',
            'fair_use' => 'oriel.pricing.fair_use',
            'extra_title' => 'oriel.pricing.extra_title',
            'extra_text' => 'oriel.pricing.extra_text',
            'extra_unit' => 'oriel.pricing.extra_unit',
            'table_title' => 'oriel.rates_page.table_title',
            'table_text' => 'oriel.rates_page.table_text',
            'table_feature' => 'oriel.rates_page.table_feature',
            'row_exchanges' => 'oriel.rates_page.rows.0.label',
            'row_response' => 'oriel.rates_page.rows.1.label',
            'row_days' => 'oriel.rates_page.rows.2.label',
            'row_text' => 'oriel.rates_page.rows.3.label',
            'row_dictation' => 'oriel.rates_page.rows.4.label',
            'row_audio' => 'oriel.rates_page.rows.5.label',
            'row_extra' => 'oriel.rates_page.rows.6.label',
            'row_price' => 'oriel.rates_page.rows.7.label',
            'rates_response_on_demand' => 'oriel.rates_page.rows.1.cells.0',
            'rates_response_essential' => 'oriel.rates_page.rows.1.cells.1',
            'rates_response_standard' => 'oriel.rates_page.rows.1.cells.2',
            'rates_response_intensive' => 'oriel.rates_page.rows.1.cells.3',
            'rates_days_on_demand' => 'oriel.rates_page.rows.2.cells.0',
            'rates_days_essential' => 'oriel.rates_page.rows.2.cells.1',
            'rates_days_standard' => 'oriel.rates_page.rows.2.cells.2',
            'rates_days_intensive' => 'oriel.rates_page.rows.2.cells.3',
            'choose' => 'oriel.rates_page.choose',
            'choose_row' => 'oriel.rates_page.choose_row',
            'faq_kicker' => 'oriel.rates_page.faq_kicker',
            'faq_title' => 'oriel.faq.title',
            'faq_text' => 'oriel.rates_page.faq_text',
            'cta_title' => 'oriel.rates_page.cta_title',
            'cta_text' => 'oriel.rates_page.cta_text',
            'cta_plans' => 'oriel.rates_page.cta_plans',
            'cta_once' => 'oriel.rates_page.cta_once',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function labels(): array
    {
        $en = [
            'section_hero' => 'Hero',
            'section_what' => 'What is an exchange',
            'section_once' => 'On demand',
            'section_monthly' => 'Monthly plans',
            'section_table' => 'Comparison',
            'section_faq' => 'FAQ heading',
            'section_cta' => 'Closing banner',
            'crumb' => 'Breadcrumb',
            'title' => 'Title',
            'text' => 'Introduction',
            'discover' => 'Button: plans',
            'compare' => 'Button: compare',
            'what_title' => 'Section title',
            'what_1_title' => 'Step 1 title',
            'what_1_text' => 'Step 1 text',
            'what_2_title' => 'Step 2 title',
            'what_2_text' => 'Step 2 text',
            'what_note' => 'Note',
            'once_title' => 'Section title',
            'once_text' => 'Introduction',
            'once_name' => 'Plan name',
            'once_desc' => 'Description',
            'once_count' => 'Exchange count',
            'once_delay' => 'Response time',
            'once_mode' => 'Modes',
            'once_unit' => 'Price unit',
            'once_button' => 'Button',
            'monthly_title' => 'Section title',
            'monthly_text' => 'Introduction',
            'compare_link' => 'Compare link',
            'per_month' => 'Per month label',
            'delay_label' => 'Delay label',
            'modes_label' => 'Modes label',
            'per_month_price' => 'Monthly price unit',
            'fair_use' => 'Fair-use note',
            'extra_title' => 'Extra exchange title',
            'extra_text' => 'Extra exchange text',
            'extra_unit' => 'Extra exchange unit',
            'table_title' => 'Section title',
            'table_text' => 'Introduction',
            'table_feature' => 'First column heading',
            'row_exchanges' => 'Row: exchanges',
            'row_response' => 'Row: response time',
            'row_days' => 'Row: days counted',
            'row_text' => 'Row: text',
            'row_dictation' => 'Row: dictation',
            'row_audio' => 'Row: audio',
            'row_extra' => 'Row: extra exchange',
            'row_price' => 'Row: price',
            'rates_response_on_demand' => 'On demand, response time',
            'rates_response_essential' => 'Essential, response time',
            'rates_response_standard' => 'Standard, response time',
            'rates_response_intensive' => 'Intensive, response time',
            'rates_days_on_demand' => 'On demand, days counted',
            'rates_days_essential' => 'Essential, days counted',
            'rates_days_standard' => 'Standard, days counted',
            'rates_days_intensive' => 'Intensive, days counted',
            'choose' => 'Choose button',
            'choose_row' => 'Choose row label',
            'faq_kicker' => 'Kicker',
            'faq_title' => 'Title',
            'faq_text' => 'Introduction',
            'cta_title' => 'Title',
            'cta_text' => 'Text',
            'cta_plans' => 'Button: plans',
            'cta_once' => 'Button: on demand',
        ];

        if (! str_starts_with(app()->getLocale(), 'fr')) {
            return $en;
        }

        return [
            'section_hero' => 'Bandeau',
            'section_what' => 'Qu’est-ce qu’un échange',
            'section_once' => 'À la demande',
            'section_monthly' => 'Formules mensuelles',
            'section_table' => 'Comparatif',
            'section_faq' => 'Titre FAQ',
            'section_cta' => 'Bandeau final',
            'crumb' => 'Fil d’Ariane',
            'title' => 'Titre',
            'text' => 'Introduction',
            'discover' => 'Bouton : formules',
            'compare' => 'Bouton : comparer',
            'what_title' => 'Titre de section',
            'what_1_title' => 'Étape 1, titre',
            'what_1_text' => 'Étape 1, texte',
            'what_2_title' => 'Étape 2, titre',
            'what_2_text' => 'Étape 2, texte',
            'what_note' => 'Note',
            'once_title' => 'Titre de section',
            'once_text' => 'Introduction',
            'once_name' => 'Nom de la formule',
            'once_desc' => 'Description',
            'once_count' => 'Nombre d’échanges',
            'once_delay' => 'Délai de réponse',
            'once_mode' => 'Modes',
            'once_unit' => 'Unité du prix',
            'once_button' => 'Bouton',
            'monthly_title' => 'Titre de section',
            'monthly_text' => 'Introduction',
            'compare_link' => 'Lien comparatif',
            'per_month' => 'Libellé par mois',
            'delay_label' => 'Libellé délai',
            'modes_label' => 'Libellé modes',
            'per_month_price' => 'Unité du prix mensuel',
            'fair_use' => 'Note d’usage raisonnable',
            'extra_title' => 'Échange supplémentaire, titre',
            'extra_text' => 'Échange supplémentaire, texte',
            'extra_unit' => 'Échange supplémentaire, unité',
            'table_title' => 'Titre de section',
            'table_text' => 'Introduction',
            'table_feature' => 'Titre de la première colonne',
            'row_exchanges' => 'Ligne : échanges',
            'row_response' => 'Ligne : délai',
            'row_days' => 'Ligne : jours pris en compte',
            'row_text' => 'Ligne : texte',
            'row_dictation' => 'Ligne : dictée',
            'row_audio' => 'Ligne : audio',
            'row_extra' => 'Ligne : échange supplémentaire',
            'row_price' => 'Ligne : tarif',
            'rates_response_on_demand' => 'À la demande, délai',
            'rates_response_essential' => 'Essentiel, délai',
            'rates_response_standard' => 'Standard, délai',
            'rates_response_intensive' => 'Intensif, délai',
            'rates_days_on_demand' => 'À la demande, jours',
            'rates_days_essential' => 'Essentiel, jours',
            'rates_days_standard' => 'Standard, jours',
            'rates_days_intensive' => 'Intensif, jours',
            'choose' => 'Bouton choisir',
            'choose_row' => 'Libellé de la ligne choisir',
            'faq_kicker' => 'Surtitre',
            'faq_title' => 'Titre',
            'faq_text' => 'Introduction',
            'cta_title' => 'Titre',
            'cta_text' => 'Texte',
            'cta_plans' => 'Bouton : abonnements',
            'cta_once' => 'Bouton : à la demande',
        ];
    }
}
