<?php

namespace App\Support;

class SpokenLanguages
{
    /**
     * @return list<string>
     */
    public static function options(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $labels = str_starts_with($locale, 'fr') ? self::french() : self::english();

        return array_values($labels);
    }

    /**
     * @param  array<int, mixed>|string|null  $languages
     */
    public static function displayList(array|string|null $languages): string
    {
        $items = is_array($languages)
            ? $languages
            : preg_split('/\s*,\s*/', (string) $languages);

        return collect($items)
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->map(fn (string $item) => self::displayLabel(trim($item)))
            ->unique()
            ->implode(', ');
    }

    public static function displayLabel(string $value): string
    {
        $canonical = Locales::canonical($value);
        if (is_string($canonical) && Locales::isSupported($canonical)) {
            return Locales::label($canonical);
        }

        $needle = mb_strtolower(trim($value));
        foreach (self::catalog() as $key => $labels) {
            if ($needle === $key || in_array($needle, array_map('mb_strtolower', $labels), true)) {
                return str_starts_with(app()->getLocale(), 'fr') ? $labels['fr'] : $labels['en'];
            }
        }

        return $value;
    }

    /**
     * @return array<string, string>
     */
    private static function french(): array
    {
        return collect(self::catalog())->map(fn (array $labels) => $labels['fr'])->all();
    }

    /**
     * @return array<string, string>
     */
    private static function english(): array
    {
        return collect(self::catalog())->map(fn (array $labels) => $labels['en'])->all();
    }

    /**
     * @return array<string, array{fr: string, en: string}>
     */
    private static function catalog(): array
    {
        return [
            'french' => ['fr' => 'Français', 'en' => 'French'],
            'german' => ['fr' => 'Allemand', 'en' => 'German'],
            'italian' => ['fr' => 'Italien', 'en' => 'Italian'],
            'english' => ['fr' => 'Anglais', 'en' => 'English'],
            'spanish' => ['fr' => 'Espagnol', 'en' => 'Spanish'],
            'portuguese' => ['fr' => 'Portugais', 'en' => 'Portuguese'],
            'arabic' => ['fr' => 'Arabe', 'en' => 'Arabic'],
            'russian' => ['fr' => 'Russe', 'en' => 'Russian'],
            'turkish' => ['fr' => 'Turc', 'en' => 'Turkish'],
            'albanian' => ['fr' => 'Albanais', 'en' => 'Albanian'],
            'serbian' => ['fr' => 'Serbe', 'en' => 'Serbian'],
            'croatian' => ['fr' => 'Croate', 'en' => 'Croatian'],
            'dutch' => ['fr' => 'Néerlandais', 'en' => 'Dutch'],
            'polish' => ['fr' => 'Polonais', 'en' => 'Polish'],
            'romanian' => ['fr' => 'Roumain', 'en' => 'Romanian'],
            'chinese' => ['fr' => 'Chinois', 'en' => 'Chinese'],
            'japanese' => ['fr' => 'Japonais', 'en' => 'Japanese'],
        ];
    }
}
