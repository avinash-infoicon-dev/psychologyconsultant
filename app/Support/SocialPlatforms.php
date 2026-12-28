<?php

namespace App\Support;

class SocialPlatforms
{
    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            'OneDoc' => __('frontend.auth.psych_wizard.social_onedoc'),
            'Linkedin' => __('frontend.auth.psych_wizard.social_linkedin'),
            'FSP' => __('frontend.auth.psych_wizard.social_fsp'),
            'facebook' => __('frontend.auth.psych_wizard.social_facebook'),
            'instagram' => __('frontend.auth.psych_wizard.social_instagram'),
            'TikTok' => __('frontend.auth.psych_wizard.social_tiktok'),
            'X' => __('frontend.auth.psych_wizard.social_x'),
            'Other information to be provided' => __('frontend.auth.psych_wizard.social_other'),
        ];
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_keys(self::options());
    }
}
