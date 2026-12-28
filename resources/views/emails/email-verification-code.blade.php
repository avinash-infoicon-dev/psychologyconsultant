@php
    $brand = $brand ?? __('oriel.brand');
    $tagline = $tagline ?? __('oriel.tagline');
    $supportEmail = $supportEmail ?? __('oriel.footer.email');
    $spacedCode = implode(' ', str_split(preg_replace('/\s+/', '', (string) $code)));
    $embed = static function (?string $path, string $fallback) use (&$message) {
        if (isset($message) && ! empty($path) && is_file($path)) {
            return $message->embed($path);
        }

        return asset($fallback);
    };
    $logoSrc = $embed($logoPath ?? null, 'frontendassets/assets/img/oriel/logo.png');
    $envelopeSrc = $embed($envelopePath ?? null, 'frontendassets/assets/img/oriel/email-envelope.png');
    $arcTopSrc = $embed($arcTopPath ?? null, 'frontendassets/assets/img/oriel/email-arc-tl.png');
    $arcBottomSrc = $embed($arcBottomPath ?? null, 'frontendassets/assets/img/oriel/email-arc-br.png');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('auth_api.email_verify_mail_subject') }}</title>
</head>
<body style="margin:0;padding:0;background:#f6f3eb;color:#1d332c;font-family:Arial,Helvetica,sans-serif;overflow-x:hidden;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6f3eb;">
        <tr>
            <td align="left" valign="top" width="64" style="padding:0;">
                <img src="{{ $arcTopSrc }}" alt="" width="64" height="64" style="display:block;border:0;">
            </td>
            <td>&nbsp;</td>
            <td width="64">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3" align="center" style="padding:0 16px 28px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;">
                    <tr>
                        <td align="center" style="padding:0 0 22px;">
                            <img src="{{ $logoSrc }}" alt="{{ $brand }} — {{ $tagline }}" width="260" style="display:block;width:260px;max-width:86%;height:auto;border:0;margin:0 auto;">
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#ffffff;border:1px solid #e7e1d6;border-radius:18px;padding:34px 36px 30px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding:0 0 16px;">
                                        <img src="{{ $envelopeSrc }}" alt="" width="42" height="42" style="display:block;width:42px;height:42px;border:0;margin:0 auto;">
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:0 0 22px;">
                                        <h1 style="margin:0;color:#145846;font-family:Arial,Helvetica,sans-serif;font-size:26px;line-height:1.3;font-weight:700;">{{ __('auth_api.email_verify_mail_heading') }}</h1>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" style="padding:0 0 10px;color:#3e514b;font-size:16px;line-height:1.55;">
                                        {{ __('auth_api.email_verify_mail_hello') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" style="padding:0 0 22px;color:#3e514b;font-size:16px;line-height:1.55;">
                                        {{ __('auth_api.email_verify_mail_intro', ['brand' => $brand]) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:0 0 12px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 auto;background:#e7f3ea;border-radius:14px;">
                                            <tr>
                                                <td align="center" style="padding:16px 28px 16px 36px;color:#145846;font-family:Arial,Helvetica,sans-serif;font-size:32px;letter-spacing:8px;font-weight:700;white-space:nowrap;">
                                                    {{ $spacedCode }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:0 0 18px;color:#7a8681;font-size:14px;line-height:1.5;">
                                        {{ __('auth_api.email_verify_mail_expiry', ['minutes' => $expiryMinutes]) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:0 0 22px;color:#3e514b;font-size:15px;line-height:1.55;">
                                        {{ __('auth_api.email_verify_mail_ignore') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" style="padding:0;color:#1d332c;font-size:15px;line-height:1.55;">
                                        {{ __('auth_api.email_verify_mail_thanks') }}<br>{{ __('auth_api.email_verify_mail_team', ['brand' => $brand]) }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:22px 8px 0;color:#5d6b66;font-size:13px;line-height:1.6;">
                            {{ __('auth_api.email_verify_mail_help') }}
                            <a href="mailto:{{ $supportEmail }}" style="color:#1b6b56;text-decoration:none;">{{ $supportEmail }}</a><br>
                            &copy; {{ date('Y') }} {{ $brand }}. {{ __('oriel.footer.rights') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td width="64">&nbsp;</td>
            <td>&nbsp;</td>
            <td align="right" valign="bottom" width="64" style="padding:0;">
                <img src="{{ $arcBottomSrc }}" alt="" width="64" height="64" style="display:block;border:0;margin-left:auto;">
            </td>
        </tr>
    </table>
</body>
</html>
