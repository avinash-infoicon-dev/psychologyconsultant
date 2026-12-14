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
        $codes = array_values(array_filter(array_map(
            fn ($code) => is_string($code) ? $code : '',
            (array) $professional->languages
        )));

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
            'formats' => [],
            'languages' => array_map(fn (string $code) => Locales::label($code), $codes),
            'language_codes' => $codes,
            'bio' => (string) ($professional->bio ?? ''),
            'approach' => '',
            'path' => '',
            'drive' => '',
            'verified' => $professional->is_verified ? __('oriel.directory.verified') : '',
            'photo_url' => $professional->profile_image_url,
        ];
    }
}
