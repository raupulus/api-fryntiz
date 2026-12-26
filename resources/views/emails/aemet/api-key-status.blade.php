<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Estado de la clave de AEMET</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color: #1f2937; line-height: 1.5; margin: 0; padding: 24px; background-color: #f3f4f6;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 24px;">
        <h2 style="margin-top: 0; color: #111827;">
            Aviso de clave de AEMET — {{ $statusLabel }} ({{ $statusCode }})
        </h2>

        <p style="margin-bottom: 16px;">
            {{ $statusMessage }}
        </p>

        <table cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-bottom: 20px; border: 1px solid #e5e7eb;">
            <tbody>
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <th align="left" style="background-color: #f9fafb; width: 40%; color: #374151;">Estado</th>
                    <td><strong>{{ $statusLabel }}</strong> ({{ $statusCode }})</td>
                </tr>
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <th align="left" style="background-color: #f9fafb; color: #374151;">Días</th>
                    <td>{{ $daysLabel }}</td>
                </tr>
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <th align="left" style="background-color: #f9fafb; color: #374151;">Fecha de caducidad</th>
                    <td>{{ $expiresOnFormatted }}</td>
                </tr>
                <tr>
                    <th align="left" style="background-color: #f9fafb; color: #374151;">Aplicación</th>
                    <td>
                        {{ $appName }}
                        @if ($appUrl !== '')
                            (<a href="{{ $appUrl }}">{{ $appUrl }}</a>)
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <div style="background-color: #fef3c7; border: 1px solid #f59e0b; border-radius: 6px; padding: 14px 16px; margin-bottom: 20px;">
            <p style="margin: 0 0 8px 0;"><strong>Acción requerida:</strong></p>
            <ol style="margin: 0; padding-left: 20px;">
                <li style="margin-bottom: 6px;">
                    Solicita o renueva la clave en el portal de AEMET OpenData:
                    <br>
                    <a href="{{ $renewalUrl }}">{{ $renewalUrl }}</a>
                </li>
                <li>
                    Actualiza las variables <code>AEMET_API_KEY</code> y <code>AEMET_API_KEY_EXPIRES_AT</code> en <strong>GoCD</strong> / archivo <strong><code>.env</code></strong> y despliega los cambios.
                </li>
            </ol>
        </div>

        <p style="font-size: 12px; color: #6b7280; margin-bottom: 0;">
            Mensaje automático generado por el comando <code>aemet:check-api-key</code> en {{ $appName }}.
        </p>
    </div>
</body>
</html>
