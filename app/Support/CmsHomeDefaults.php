<?php

namespace App\Support;

class CmsHomeDefaults
{
    /**
     * @return array<string, string>
     */
    public static function featureLayout(string $locale): array
    {
        return array_merge(self::legacyFeatureLayout($locale), self::orielLayout($locale));
    }

    /**
     * Flat copy for the current homepage. Missing keys fall back to lang files
     * until an editor saves them into cms_page_translations.layout.
     *
     * @return array<string, string>
     */
    public static function orielLayout(string $locale): array
    {
        $out = [];
        foreach (self::transMap() as $key => $transKey) {
            $out[$key] = self::line($locale, $transKey);
        }

        foreach (['essential' => 'essentiel', 'standard' => 'standard', 'intensive' => 'intensif'] as $slug => $orielKey) {
            foreach (['name', 'text', 'delay', 'delay_sub', 'modes', 'modes_sub'] as $field) {
                $out['plan_'.$slug.'_'.$field] = self::line($locale, 'oriel.pricing.plans.'.$orielKey.'.'.$field);
            }
        }

        return $out;
    }

    /**
     * @return list<string>
     */
    public static function imageKeys(): array
    {
        return ['hero_image', 'platform_patients_image', 'platform_pros_image'];
    }

    /**
     * @return array<string, list<string>>
     */
    public static function sections(): array
    {
        return [
            'hero' => ['hero_title_1', 'hero_title_2', 'hero_text', 'hero_exchange', 'hero_rates', 'hero_chat_1', 'hero_time_1', 'hero_chat_2', 'hero_time_2', 'hero_audio', 'hero_time_3'],
            'how' => ['how_title', 'how_1_title', 'how_1_text', 'how_2_title', 'how_2_text', 'how_3_title', 'how_3_text', 'how_start'],
            'trust' => ['trust_title', 'trust_confidential_title', 'trust_confidential_text', 'trust_flexible_title', 'trust_flexible_text', 'trust_remote_title', 'trust_remote_text', 'trust_verified_title', 'trust_verified_text', 'trust_price_title', 'trust_price_text'],
            'speak' => ['speak_text', 'speak_button'],
            'platform' => ['platform_kicker', 'platform_title', 'platform_patients_title', 'platform_patients_text', 'platform_patients_button', 'platform_pros_title', 'platform_pros_text', 'platform_pros_button'],
            'pricing' => ['pricing_title', 'pricing_text', 'pricing_once_kicker', 'pricing_once_title', 'pricing_once_text', 'pricing_once_count', 'pricing_once_delay', 'pricing_once_mode', 'pricing_once_unit', 'pricing_once_button', 'pricing_monthly_title', 'pricing_monthly_note', 'pricing_per_month', 'pricing_delay_label', 'pricing_modes_label', 'pricing_per_month_price', 'pricing_fair_use', 'pricing_extra_title', 'pricing_extra_text', 'pricing_extra_unit'],
            'plans' => ['plan_essential_name', 'plan_essential_text', 'plan_essential_delay', 'plan_essential_delay_sub', 'plan_essential_modes', 'plan_essential_modes_sub', 'plan_standard_name', 'plan_standard_text', 'plan_standard_delay', 'plan_standard_delay_sub', 'plan_standard_modes', 'plan_standard_modes_sub', 'plan_intensive_name', 'plan_intensive_text', 'plan_intensive_delay', 'plan_intensive_delay_sub', 'plan_intensive_modes', 'plan_intensive_modes_sub'],
            'faq' => ['faq_title', 'faq_text', 'faq_more'],
        ];
    }

    public static function isLong(string $key): bool
    {
        return str_ends_with($key, '_text')
            || str_ends_with($key, '_a')
            || str_ends_with($key, '_q')
            || in_array($key, ['hero_chat_1', 'hero_chat_2', 'pricing_fair_use', 'pricing_once_delay', 'pricing_once_mode'], true);
    }

    /**
     * @return array<string, string>
     */
    public static function transMap(): array
    {
        return [
            'hero_title_1' => 'oriel.hero.title_1',
            'hero_title_2' => 'oriel.hero.title_2',
            'hero_text' => 'oriel.hero.text',
            'hero_exchange' => 'oriel.hero.exchange',
            'hero_rates' => 'oriel.hero.rates',
            'hero_chat_1' => 'oriel.hero.chat_1',
            'hero_time_1' => 'oriel.hero.time_1',
            'hero_chat_2' => 'oriel.hero.chat_2',
            'hero_time_2' => 'oriel.hero.time_2',
            'hero_audio' => 'oriel.hero.audio',
            'hero_time_3' => 'oriel.hero.time_3',
            'how_title' => 'oriel.how.title',
            'how_start' => 'oriel.how.start_today',
            'how_1_title' => 'oriel.how.1_title',
            'how_1_text' => 'oriel.how.1_text',
            'how_2_title' => 'oriel.how.2_title',
            'how_2_text' => 'oriel.how.2_text',
            'how_3_title' => 'oriel.how.3_title',
            'how_3_text' => 'oriel.how.3_text',
            'trust_title' => 'oriel.trust.title',
            'trust_confidential_title' => 'oriel.trust.confidential_title',
            'trust_confidential_text' => 'oriel.trust.confidential_text',
            'trust_flexible_title' => 'oriel.trust.flexible_title',
            'trust_flexible_text' => 'oriel.trust.flexible_text',
            'trust_remote_title' => 'oriel.trust.remote_title',
            'trust_remote_text' => 'oriel.trust.remote_text',
            'trust_verified_title' => 'oriel.trust.verified_title',
            'trust_verified_text' => 'oriel.trust.verified_text',
            'trust_price_title' => 'oriel.trust.price_title',
            'trust_price_text' => 'oriel.trust.price_text',
            'speak_text' => 'oriel.speak.text',
            'speak_button' => 'oriel.speak.button',
            'platform_kicker' => 'oriel.platform.kicker',
            'platform_title' => 'oriel.platform.title',
            'platform_patients_title' => 'oriel.platform.patients_title',
            'platform_patients_text' => 'oriel.platform.patients_text',
            'platform_patients_button' => 'oriel.platform.patients_button',
            'platform_pros_title' => 'oriel.platform.pros_title',
            'platform_pros_text' => 'oriel.platform.pros_text',
            'platform_pros_button' => 'oriel.platform.pros_button',
            'pricing_title' => 'oriel.pricing.title',
            'pricing_text' => 'oriel.pricing.text',
            'pricing_once_kicker' => 'oriel.pricing.once_kicker',
            'pricing_once_title' => 'oriel.pricing.once_title',
            'pricing_once_text' => 'oriel.pricing.once_text',
            'pricing_once_count' => 'oriel.pricing.once_count',
            'pricing_once_delay' => 'oriel.pricing.once_delay',
            'pricing_once_mode' => 'oriel.pricing.once_mode',
            'pricing_once_unit' => 'oriel.pricing.once_unit',
            'pricing_once_button' => 'oriel.pricing.once_button',
            'pricing_monthly_title' => 'oriel.pricing.monthly_title',
            'pricing_monthly_note' => 'oriel.pricing.monthly_note',
            'pricing_per_month' => 'oriel.pricing.per_month',
            'pricing_delay_label' => 'oriel.pricing.delay_label',
            'pricing_modes_label' => 'oriel.pricing.modes_label',
            'pricing_per_month_price' => 'oriel.pricing.per_month_price',
            'pricing_fair_use' => 'oriel.pricing.fair_use',
            'pricing_extra_title' => 'oriel.pricing.extra_title',
            'pricing_extra_text' => 'oriel.pricing.extra_text',
            'pricing_extra_unit' => 'oriel.pricing.extra_unit',
            'faq_title' => 'oriel.faq.title',
            'faq_text' => 'oriel.faq.text',
            'faq_more' => 'oriel.faq.more',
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

    /**
     * @return array<string, string>
     */
    public static function legacyFeatureLayout(string $locale): array
    {
        $copy = [
            'en' => [
                'feature_bg_color' => '#F3F1F2',
                'feature_1_title' => 'Confidential Consultations',
                'feature_1_desc' => 'Secure online psychology consultations with complete privacy and encrypted communication.',
                'feature_2_title' => 'Licensed Professionals',
                'feature_2_desc' => 'Connect with experienced psychologists advisors for reliable expert guidance.',
                'feature_3_title' => 'Anytime, Anywhere Access',
                'feature_3_desc' => 'Book appointments, exchange messages, share documents, and receive support from any device.',
                'feature_bottom_text' => '<span>Start Today</span>
                            Join <a href="#">Online Psychology Consultation</a>
                            and connect with trusted professionals securely.',
            ],
            'fr_CH' => [
                'feature_bg_color' => '#F3F1F2',
                'feature_1_title' => 'Consultations confidentielles',
                'feature_1_desc' => 'Consultations psychologiques en ligne sécurisées, avec une confidentialité totale et une communication chiffrée.',
                'feature_2_title' => 'Professionnels agréés',
                'feature_2_desc' => 'Échangez avec des psychologues expérimentés pour bénéficier de conseils professionnels et fiables.',
                'feature_3_title' => 'Accès à tout moment, où que vous soyez',
                'feature_3_desc' => 'Prenez rendez-vous, échangez des messages, partagez des documents et bénéficiez d’un accompagnement depuis n’importe quel appareil.',
                'feature_bottom_text' => '<span>Commencez dès aujourd’hui</span>
                                    Rejoignez la <a href="#">consultation psychologique en ligne</a>
                                    et échangez en toute sécurité avec des professionnels de confiance.',
            ],
            'de' => [
                'feature_bg_color' => '#F3F1F2',
                'feature_1_title' => 'Vertrauliche Konsultationen',
                'feature_1_desc' => 'Sichere Online-Psychologie-Konsultationen mit vollständiger Privatsphäre und verschlüsselter Kommunikation.',
                'feature_2_title' => 'Lizenzierte Fachleute',
                'feature_2_desc' => 'Verbinden Sie sich mit erfahrenen Psychologen-Beratern für zuverlässige Expertenberatung.',
                'feature_3_title' => 'Jederzeit und überall Zugriff',
                'feature_3_desc' => 'Buchen Sie Termine, tauschen Sie Nachrichten aus, teilen Sie Dokumente und erhalten Sie Unterstützung von jedem Gerät aus.',
                'feature_bottom_text' => '<span>Starten Sie heute</span>
                            Treten Sie der <a href="#">Online-Psychologie-Konsultation</a> bei
                            und verbinden Sie sich sicher mit vertrauenswürdigen Fachleuten.',
            ],
            'it' => [
                'feature_bg_color' => '#F3F1F2',
                'feature_1_title' => 'Consulenze riservate',
                'feature_1_desc' => 'Consultazioni psicologiche online sicure con totale privacy e comunicazione crittografata.',
                'feature_2_title' => 'Professionisti abilitati',
                'feature_2_desc' => 'Entra in contatto con consulenti psicologi esperti per una guida esperta affidabile.',
                'feature_3_title' => 'Accesso ovunque e in qualsiasi momento',
                'feature_3_desc' => 'Prenota appuntamenti, scambia messaggi, condividi documenti e ricevi supporto da qualsiasi dispositivo.',
                'feature_bottom_text' => '<span>Inizia oggi</span>
                            Unisciti a <a href="#">Consulenza psicologica online</a>
                            e connettiti in modo sicuro con professionisti fidati.',
            ],
        ];

        $row = $copy[$locale] ?? $copy['en'];

        return array_merge($row, [
            'feature_1_icon' => 'fa-solid fa-user-secret',
            'feature_1_bg' => 'secondary',
            'feature_2_icon' => 'fa-solid fa-user-doctor',
            'feature_2_bg' => 'black',
            'feature_3_icon' => 'fa-solid fa-comments',
            'feature_3_bg' => 'primary',
        ]);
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
            'section_how' => 'How it works',
            'section_trust' => 'Trust',
            'section_speak' => 'Middle banner',
            'section_platform' => 'Platform',
            'section_pricing' => 'Rates introduction',
            'section_plans' => 'Plan wording',
            'section_faq' => 'FAQ heading on the homepage',
            'hero_image' => 'Hero image',
            'hero_title_1' => 'Title, line 1',
            'hero_title_2' => 'Title, line 2',
            'hero_text' => 'Introduction',
            'hero_exchange' => 'Button: exchange',
            'hero_rates' => 'Button: rates',
            'hero_chat_1' => 'Chat message 1',
            'hero_time_1' => 'Time 1',
            'hero_chat_2' => 'Chat message 2',
            'hero_time_2' => 'Time 2',
            'hero_audio' => 'Audio length',
            'hero_time_3' => 'Time 3',
            'how_title' => 'Section title',
            'how_1_title' => 'Step 1 title',
            'how_1_text' => 'Step 1 text',
            'how_2_title' => 'Step 2 title',
            'how_2_text' => 'Step 2 text',
            'how_3_title' => 'Step 3 title',
            'how_3_text' => 'Step 3 text',
            'how_start' => 'Button',
            'trust_title' => 'Section title',
            'trust_confidential_title' => 'Confidential title',
            'trust_confidential_text' => 'Confidential text',
            'trust_flexible_title' => 'Flexible title',
            'trust_flexible_text' => 'Flexible text',
            'trust_remote_title' => 'No travel title',
            'trust_remote_text' => 'No travel text',
            'trust_verified_title' => 'Verified title',
            'trust_verified_text' => 'Verified text',
            'trust_price_title' => 'Price card title',
            'trust_price_text' => 'Price card text',
            'speak_text' => 'Banner text',
            'speak_button' => 'Banner button',
            'platform_patients_image' => 'Patients photo',
            'platform_pros_image' => 'Psychologists photo',
            'platform_kicker' => 'Small heading',
            'platform_title' => 'Title',
            'platform_patients_title' => 'Patients title',
            'platform_patients_text' => 'Patients text',
            'platform_patients_button' => 'Patients button',
            'platform_pros_title' => 'Psychologists title',
            'platform_pros_text' => 'Psychologists text',
            'platform_pros_button' => 'Psychologists button',
            'pricing_title' => 'Section title',
            'pricing_text' => 'Section text',
            'pricing_once_kicker' => 'One-off label',
            'pricing_once_title' => 'One-off title',
            'pricing_once_text' => 'One-off text',
            'pricing_once_count' => 'One-off count',
            'pricing_once_delay' => 'One-off response time',
            'pricing_once_mode' => 'One-off ways of exchanging',
            'pricing_once_unit' => 'One-off price unit',
            'pricing_once_button' => 'One-off button',
            'pricing_monthly_title' => 'Monthly title',
            'pricing_monthly_note' => 'Monthly note',
            'pricing_per_month' => 'Per month label',
            'pricing_delay_label' => 'Response time label',
            'pricing_modes_label' => 'Ways of exchanging label',
            'pricing_per_month_price' => 'Monthly price unit',
            'pricing_fair_use' => 'Fair-use note',
            'pricing_extra_title' => 'Extra exchange title',
            'pricing_extra_text' => 'Extra exchange text',
            'pricing_extra_unit' => 'Extra exchange unit',
            'plan_essential_name' => 'Essential name',
            'plan_essential_text' => 'Essential text',
            'plan_essential_delay' => 'Essential response time',
            'plan_essential_delay_sub' => 'Essential response note',
            'plan_essential_modes' => 'Essential ways of exchanging',
            'plan_essential_modes_sub' => 'Essential ways note',
            'plan_standard_name' => 'Standard name',
            'plan_standard_text' => 'Standard text',
            'plan_standard_delay' => 'Standard response time',
            'plan_standard_delay_sub' => 'Standard response note',
            'plan_standard_modes' => 'Standard ways of exchanging',
            'plan_standard_modes_sub' => 'Standard ways note',
            'plan_intensive_name' => 'Intensive name',
            'plan_intensive_text' => 'Intensive text',
            'plan_intensive_delay' => 'Intensive response time',
            'plan_intensive_delay_sub' => 'Intensive response note',
            'plan_intensive_modes' => 'Intensive ways of exchanging',
            'plan_intensive_modes_sub' => 'Intensive ways note',
            'faq_title' => 'Title',
            'faq_text' => 'Introduction',
            'faq_more' => 'Button',
            'faq_1_q' => 'Question 1',
            'faq_1_a' => 'Answer 1',
            'faq_2_q' => 'Question 2',
            'faq_2_a' => 'Answer 2',
            'faq_3_q' => 'Question 3',
            'faq_3_a' => 'Answer 3',
            'faq_4_q' => 'Question 4',
            'faq_4_a' => 'Answer 4',
            'faq_5_q' => 'Question 5',
            'faq_5_a' => 'Answer 5',
            'faq_6_q' => 'Question 6',
            'faq_6_a' => 'Answer 6',
        ];

        if (! str_starts_with(app()->getLocale(), 'fr')) {
            return $en;
        }

        return [
            'section_hero' => 'Bandeau',
            'section_how' => 'Comment ça marche',
            'section_trust' => 'Confiance',
            'section_speak' => 'Bandeau du milieu',
            'section_platform' => 'Plateforme',
            'section_pricing' => 'Introduction des tarifs',
            'section_plans' => 'Textes des formules',
            'section_faq' => 'Titre FAQ sur l’accueil',
            'hero_image' => 'Image du bandeau',
            'hero_title_1' => 'Titre, ligne 1',
            'hero_title_2' => 'Titre, ligne 2',
            'hero_text' => 'Introduction',
            'hero_exchange' => 'Bouton : échanger',
            'hero_rates' => 'Bouton : tarifs',
            'hero_chat_1' => 'Message 1',
            'hero_time_1' => 'Heure 1',
            'hero_chat_2' => 'Message 2',
            'hero_time_2' => 'Heure 2',
            'hero_audio' => 'Durée audio',
            'hero_time_3' => 'Heure 3',
            'how_title' => 'Titre de section',
            'how_1_title' => 'Étape 1, titre',
            'how_1_text' => 'Étape 1, texte',
            'how_2_title' => 'Étape 2, titre',
            'how_2_text' => 'Étape 2, texte',
            'how_3_title' => 'Étape 3, titre',
            'how_3_text' => 'Étape 3, texte',
            'how_start' => 'Bouton',
            'trust_title' => 'Titre de section',
            'trust_confidential_title' => 'Confidentiel, titre',
            'trust_confidential_text' => 'Confidentiel, texte',
            'trust_flexible_title' => 'Flexible, titre',
            'trust_flexible_text' => 'Flexible, texte',
            'trust_remote_title' => 'Sans déplacement, titre',
            'trust_remote_text' => 'Sans déplacement, texte',
            'trust_verified_title' => 'Psychologues vérifiés, titre',
            'trust_verified_text' => 'Psychologues vérifiés, texte',
            'trust_price_title' => 'Carte prix, titre',
            'trust_price_text' => 'Carte prix, texte',
            'speak_text' => 'Texte du bandeau',
            'speak_button' => 'Bouton du bandeau',
            'platform_patients_image' => 'Photo patients',
            'platform_pros_image' => 'Photo psychologues',
            'platform_kicker' => 'Petit titre',
            'platform_title' => 'Titre',
            'platform_patients_title' => 'Patients, titre',
            'platform_patients_text' => 'Patients, texte',
            'platform_patients_button' => 'Patients, bouton',
            'platform_pros_title' => 'Psychologues, titre',
            'platform_pros_text' => 'Psychologues, texte',
            'platform_pros_button' => 'Psychologues, bouton',
            'pricing_title' => 'Titre de section',
            'pricing_text' => 'Texte de section',
            'pricing_once_kicker' => 'Ponctuel, label',
            'pricing_once_title' => 'Ponctuel, titre',
            'pricing_once_text' => 'Ponctuel, texte',
            'pricing_once_count' => 'Ponctuel, nombre',
            'pricing_once_delay' => 'Ponctuel, délai',
            'pricing_once_mode' => 'Ponctuel, modes',
            'pricing_once_unit' => 'Ponctuel, unité',
            'pricing_once_button' => 'Ponctuel, bouton',
            'pricing_monthly_title' => 'Mensuel, titre',
            'pricing_monthly_note' => 'Mensuel, note',
            'pricing_per_month' => 'Libellé par mois',
            'pricing_delay_label' => 'Libellé délai',
            'pricing_modes_label' => 'Libellé modes',
            'pricing_per_month_price' => 'Unité du prix mensuel',
            'pricing_fair_use' => 'Note d’usage raisonnable',
            'pricing_extra_title' => 'Échange supplémentaire, titre',
            'pricing_extra_text' => 'Échange supplémentaire, texte',
            'pricing_extra_unit' => 'Échange supplémentaire, unité',
            'plan_essential_name' => 'Essentiel, nom',
            'plan_essential_text' => 'Essentiel, texte',
            'plan_essential_delay' => 'Essentiel, délai',
            'plan_essential_delay_sub' => 'Essentiel, note de délai',
            'plan_essential_modes' => 'Essentiel, modes',
            'plan_essential_modes_sub' => 'Essentiel, note de modes',
            'plan_standard_name' => 'Standard, nom',
            'plan_standard_text' => 'Standard, texte',
            'plan_standard_delay' => 'Standard, délai',
            'plan_standard_delay_sub' => 'Standard, note de délai',
            'plan_standard_modes' => 'Standard, modes',
            'plan_standard_modes_sub' => 'Standard, note de modes',
            'plan_intensive_name' => 'Intensif, nom',
            'plan_intensive_text' => 'Intensif, texte',
            'plan_intensive_delay' => 'Intensif, délai',
            'plan_intensive_delay_sub' => 'Intensif, note de délai',
            'plan_intensive_modes' => 'Intensif, modes',
            'plan_intensive_modes_sub' => 'Intensif, note de modes',
            'faq_title' => 'Titre',
            'faq_text' => 'Introduction',
            'faq_more' => 'Bouton',
            'faq_1_q' => 'Question 1',
            'faq_1_a' => 'Réponse 1',
            'faq_2_q' => 'Question 2',
            'faq_2_a' => 'Réponse 2',
            'faq_3_q' => 'Question 3',
            'faq_3_a' => 'Réponse 3',
            'faq_4_q' => 'Question 4',
            'faq_4_a' => 'Réponse 4',
            'faq_5_q' => 'Question 5',
            'faq_5_a' => 'Réponse 5',
            'faq_6_q' => 'Question 6',
            'faq_6_a' => 'Réponse 6',
        ];
    }
}
