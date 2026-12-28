{{ $brand ?? __('oriel.brand') }}

{{ __('auth_api.email_verify_mail_heading') }}

{{ __('auth_api.email_verify_mail_hello') }}

{{ __('auth_api.email_verify_mail_intro', ['brand' => $brand ?? __('oriel.brand')]) }}

{{ implode(' ', str_split(preg_replace('/\s+/', '', (string) $code))) }}

{{ __('auth_api.email_verify_mail_expiry', ['minutes' => $expiryMinutes]) }}

{{ __('auth_api.email_verify_mail_ignore') }}

{{ __('auth_api.email_verify_mail_thanks') }}
{{ __('auth_api.email_verify_mail_team', ['brand' => $brand ?? __('oriel.brand')]) }}

{{ __('auth_api.email_verify_mail_help') }} {{ $supportEmail ?? __('oriel.footer.email') }}
