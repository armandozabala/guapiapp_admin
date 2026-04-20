<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu WhatsApp está listo</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Helvetica Neue',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
<tr><td align="center">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;">

    {{-- Header --}}
    <tr>
        <td style="background:linear-gradient(135deg,#16a34a,#15803d);border-radius:16px 16px 0 0;padding:36px 32px 28px;text-align:center;">
            <table cellpadding="0" cellspacing="0" border="0" style="margin:0 auto 20px;">
                <tr>
                    <td style="padding-right:8px;vertical-align:middle;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" style="display:block;background:#6366f1;border-radius:7px;padding:4px;" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </td>
                    <td style="vertical-align:middle;">
                        <span style="font-size:16px;font-weight:800;color:#fff;letter-spacing:-0.3px;opacity:0.95;">Guapi</span>
                    </td>
                </tr>
            </table>
            <table cellpadding="0" cellspacing="0" border="0" style="margin:0 auto 16px;">
                <tr>
                    <td width="56" height="56" style="width:56px;height:56px;background:rgba(255,255,255,0.2);border-radius:16px;text-align:center;vertical-align:middle;font-size:28px;">✅</td>
                </tr>
            </table>
            <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">¡Tu WhatsApp está activo!</h1>
            <p style="margin:8px 0 0;color:rgba(255,255,255,0.85);font-size:14px;">
                El número ya fue configurado exitosamente
            </p>
        </td>
    </tr>

    {{-- Body --}}
    <tr>
        <td style="background:#ffffff;padding:28px 32px;border-left:1px solid #e2e8f0;border-right:1px solid #e2e8f0;">

            <p style="margin:0 0 20px;color:#374151;font-size:14px;">
                El número de WhatsApp Business para <strong>{{ $client->name }}</strong>
                ya fue configurado exitosamente. Podés empezar a recibir y enviar mensajes desde la plataforma.
            </p>

            <table width="100%" cellpadding="0" cellspacing="0"
                   style="background:#f0fdf4;border-radius:12px;border:1px solid #bbf7d0;margin-bottom:24px;">
                <tr>
                    <td style="padding:16px 20px;">
                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding-right:12px;vertical-align:top;padding-top:2px;">
                                    <span style="font-size:20px;">📲</span>
                                </td>
                                <td>
                                    <p style="margin:0;font-size:14px;color:#166534;font-weight:600;">Número activo</p>
                                    <p style="margin:4px 0 0;font-size:13px;color:#166534;opacity:0.85;">Ya podés compartir el número con tus clientes y recibir mensajes en la bandeja de entrada.</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td align="center">
                        <a href="{{ url('/bandeja') }}"
                           style="display:inline-block;background:linear-gradient(135deg,#16a34a,#15803d);color:#fff;
                                  font-weight:700;font-size:15px;text-decoration:none;padding:14px 36px;
                                  border-radius:10px;letter-spacing:0.02em;">
                            Ir a la bandeja de entrada →
                        </a>
                    </td>
                </tr>
            </table>

        </td>
    </tr>

    {{-- Footer --}}
    <tr>
        <td style="background:#f8fafc;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 16px 16px;padding:16px 32px;text-align:center;">
            <p style="margin:0;color:#9ca3af;font-size:12px;">
                Enviado vía <strong>Guapi</strong> · {{ $client->name }}
            </p>
        </td>
    </tr>

</table>
</td></tr>
</table>

</body>
</html>
