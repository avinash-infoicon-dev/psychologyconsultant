<?php

namespace App\Support;

use App\Models\Professional;

class DirectoryProfile
{
    /**
     * @return array{
     *   name: string,
     *   first: string,
     *   role: string,
     *   tags: list<string>,
     *   formats: list<string>,
     *   languages: list<string>,
     *   language_codes: list<string>,
     *   bio: string,
     *   approach: string,
     *   path: string,
     *   drive: string,
     *   verified: string,
     *   photo_url: string
     * }
     */
    public static function fromProfessional(Professional $professional): array
    {
        $resolved = [];
        foreach ((array) $professional->languages as $raw) {
            if (! is_string($raw)) {
                continue;
            }

            foreach (preg_split('/\s*,\s*/', $raw) ?: [] as $piece) {
                $code = Locales::canonical($piece);
                if ($code === null || isset($resolved[$code])) {
                    continue;
                }

                $resolved[$code] = Locales::isSupported($code)
                    ? Locales::label($code)
                    : mb_convert_case($code, MB_CASE_TITLE, 'UTF-8');
            }
        }

        $codes = array_keys($resolved);

        $tags = $professional->specializations
            ->map(fn ($specialization) => (string) $specialization->name)
            ->filter(fn (string $name) => $name !== '')
            ->values()
            ->all();

        return [
            'name' => $professional->name,
            'first' => (string) ($professional->first_name ?: $professional->name),
            'role' => (string) ($professional->professionalType?->name ?: $professional->title ?: ''),
            'tags' => $tags,
            'formats' => ['written', 'audio'],
            'languages' => array_values($resolved),
            'language_codes' => $codes,
            'bio' => (string) ($professional->bio ?? ''),
            'approach' => '',
            'path' => '',
            'drive' => '',
            'verified' => $professional->is_verified ? __('oriel.directory.verified') : '',
            'photo_url' => $professional->profile_image_url,
            'slug' => (string) $professional->slug,
            'uuid' => (string) $professional->uuid,
        ];
    }
}
