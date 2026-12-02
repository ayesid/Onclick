<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Código de Verificación Onclick</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f7f5; margin: 0; padding: 24px; color: #1f2933;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #dce5df; overflow: hidden;">
        <tr>
            <td style="background: #1b5e20; padding: 20px 24px; text-align: center;">
                <h1 style="margin: 0; color: #ffffff; font-size: 22px; letter-spacing: 1px;">ONCLICK</h1>
                <p style="margin: 4px 0 0; color: #dcedc8; font-size: 13px;">Sistema de Reservas de Canchas Sintéticas</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 28px 24px;">
                <p style="margin-top: 0; font-size: 15px;">Hola <strong>{{ $user->name }} {{ $user->apellido }}</strong>,</p>
                @if ($type === \App\Models\VerificationCode::TYPE_PASSWORD_RESET)
                    <p style="font-size: 14px; line-height: 1.6;">
                        Recibimos una solicitud para restablecer la contraseña de tu cuenta en <strong>Onclick</strong>.
                        Usa el siguiente código de verificación:
                    </p>
                @else
                    <p style="font-size: 14px; line-height: 1.6;">
                        Para completar tu inicio de sesión seguro (2FA) en <strong>Onclick</strong>, ingresa el siguiente código:
                    </p>
                @endif

                <div style="margin: 24px 0; padding: 16px; background: #e8f5e9; border: 1px dashed #1b5e20; border-radius: 8px; text-align: center;">
                    <span style="font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #1b5e20;">{{ $code }}</span>
                </div>

                <p style="font-size: 13px; color: #52606d; line-height: 1.5;">
                    Este código tiene una vigencia de <strong>{{ $expiresMinutes }} minutos</strong> y es de un solo uso.
                    Si no realizaste esta solicitud, puedes ignorar este mensaje.
                </p>
            </td>
        </tr>
        <tr>
            <td style="background: #f8faf9; padding: 14px 24px; text-align: center; font-size: 12px; color: #7b8794;">
                &copy; {{ now()->year }} Onclick Reservas &middot; Seguridad ISO/IEC 27001
            </td>
        </tr>
    </table>
</body>
</html>
