<?php

namespace App\Support;

class CmsDirectoryDefaults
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

        return $out;
    }

    /**
     * @return list<string>
     */
    public static function imageKeys(): array
    {
        return ['directory_hero'];
    }

    /**
     * @return array<string, list<string>>
     */
    public static function sections(): array
    {
        return [
            'hero' => ['directory_title', 'directory_text'],
            'filters' => ['directory_all', 'directory_support', 'directory_formats', 'directory_language', 'directory_languages', 'directory_discover', 'directory_written', 'directory_audio', 'directory_video', 'directory_empty'],
            'join' => ['directory_join_title', 'directory_join_text', 'directory_join_button'],
        ];
    }

    public static function isLong(string $key): bool
    {
        return in_array($key, ['directory_text', 'directory_join_text', 'directory_empty'], true);
    }

    /**
     * @return array<string, string>
     */
    public static function transMap(): array
    {
        return [
            'directory_title' => 'oriel.directory.title',
            'directory_text' => 'oriel.directory.text',
            'directory_all' => 'oriel.directory.all',
            'directory_support' => 'oriel.directory.support',
            'directory_formats' => 'oriel.directory.formats',
            'directory_language' => 'oriel.directory.language',
            'directory_languages' => 'oriel.directory.languages',
            'directory_discover' => 'oriel.directory.discover',
            'directory_written' => 'oriel.directory.written',
            'directory_audio' => 'oriel.directory.audio',
            'directory_video' => 'oriel.directory.video',
            'directory_empty' => 'oriel.directory.empty',
            'directory_join_title' => 'oriel.directory.join_title',
            'directory_join_text' => 'oriel.directory.join_text',
            'directory_join_button' => 'oriel.directory.join_button',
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
            'section_filters' => 'Filters and cards',
            'section_join' => 'Join banner',
            'directory_hero' => 'Hero photo',
            'directory_title' => 'Title',
            'directory_text' => 'Introduction',
            'directory_all' => 'All button',
            'directory_support' => 'Areas filter',
            'directory_formats' => 'Ways of exchanging filter',
            'directory_language' => 'Language, singular',
            'directory_languages' => 'Language, plural',
            'directory_discover' => 'Profile button',
            'directory_written' => 'Written',
            'directory_audio' => 'Audio',
            'directory_video' => 'Video',
            'directory_empty' => 'Empty message',
            'directory_join_title' => 'Join title',
            'directory_join_text' => 'Join text',
            'directory_join_button' => 'Join button',
        ];

        if (! str_starts_with(app()->getLocale(), 'fr')) {
            return $en;
        }

        return [
            'section_hero' => 'Bandeau',
            'section_filters' => 'Filtres et cartes',
            'section_join' => 'Bandeau d’adhésion',
            'directory_hero' => 'Photo du bandeau',
            'directory_title' => 'Titre',
            'directory_text' => 'Introduction',
            'directory_all' => 'Bouton tous',
            'directory_support' => 'Filtre domaines',
            'directory_formats' => 'Filtre modes d’échange',
            'directory_language' => 'Langue, singulier',
            'directory_languages' => 'Langue, pluriel',
            'directory_discover' => 'Bouton profil',
            'directory_written' => 'Écrit',
            'directory_audio' => 'Audio',
            'directory_video' => 'Vidéo',
            'directory_empty' => 'Message vide',
            'directory_join_title' => 'Adhésion, titre',
            'directory_join_text' => 'Adhésion, texte',
            'directory_join_button' => 'Adhésion, bouton',
        ];
    }
}
