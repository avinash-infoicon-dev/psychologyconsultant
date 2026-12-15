<?php

namespace App\Support;

class CmsChromeDefaults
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
            'nav' => ['brand', 'tagline', 'nav_welcome', 'nav_how', 'nav_psychologists', 'nav_rates', 'nav_faq', 'nav_join', 'nav_join_sub', 'nav_login', 'nav_start'],
            'footer' => ['footer_support', 'footer_email', 'footer_rights'],
        ];
    }

    public static function isLong(string $key): bool
    {
        return in_array($key, ['tagline', 'footer_rights'], true);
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
            'brand' => 'oriel.brand',
            'tagline' => 'oriel.tagline',
            'nav_welcome' => 'oriel.nav.welcome',
            'nav_how' => 'oriel.nav.how',
            'nav_psychologists' => 'oriel.nav.psychologists',
            'nav_rates' => 'oriel.nav.rates',
            'nav_faq' => 'oriel.nav.faq',
            'nav_join' => 'oriel.nav.join',
            'nav_join_sub' => 'oriel.nav.join_sub',
            'nav_login' => 'oriel.nav.login',
            'nav_start' => 'oriel.nav.start',
            'footer_support' => 'oriel.footer.support',
            'footer_email' => 'oriel.footer.email',
            'footer_rights' => 'oriel.footer.rights',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function labels(): array
    {
        $en = [
            'section_nav' => 'Menu',
            'section_footer' => 'Footer',
            'brand' => 'Brand',
            'tagline' => 'Tagline',
            'nav_welcome' => 'Welcome',
            'nav_how' => 'How it works',
            'nav_psychologists' => 'Psychologists',
            'nav_rates' => 'Rates',
            'nav_faq' => 'FAQ',
            'nav_join' => 'Join',
            'nav_join_sub' => 'Join subtitle',
            'nav_login' => 'Login',
            'nav_start' => 'Start',
            'footer_support' => 'Support label',
            'footer_email' => 'Support email',
            'footer_rights' => 'Rights line',
        ];

        if (! str_starts_with(app()->getLocale(), 'fr')) {
            return $en;
        }

        return [
            'section_nav' => 'Menu',
            'section_footer' => 'Pied de page',
            'brand' => 'Marque',
            'tagline' => 'Signature',
            'nav_welcome' => 'Accueil',
            'nav_how' => 'Comment ça marche',
            'nav_psychologists' => 'Psychologues',
            'nav_rates' => 'Tarifs',
            'nav_faq' => 'FAQ',
            'nav_join' => 'Rejoindre',
            'nav_join_sub' => 'Sous-titre rejoindre',
            'nav_login' => 'Connexion',
            'nav_start' => 'Commencer',
            'footer_support' => 'Libellé support',
            'footer_email' => 'E-mail support',
            'footer_rights' => 'Mention des droits',
        ];
    }
}
