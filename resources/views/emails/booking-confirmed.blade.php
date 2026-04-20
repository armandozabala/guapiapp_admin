<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva reserva confirmada</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Helvetica Neue',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
<tr><td align="center">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;">

    <tr>
        <td style="background-color:#16a34a;background:linear-gradient(135deg,#16a34a,#15803d);border-radius:16px 16px 0 0;padding:28px 32px 28px;text-align:center;">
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
                    <td width="56" height="56" style="width:56px;height:56px;background:rgba(255,255,255,0.2);border-radius:16px;text-align:center;vertical-align:middle;font-size:28px;">📅</td>
                </tr>
            </table>
            <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">Nueva reserva confirmada</h1>
            <p style="margin:8px 0 0;color:rgba(255,255,255,0.85);font-size:14px;">{{ $appointment->client->name }}</p>
        </td>
    </tr>

    <tr>
        <td style="background:#ffffff;padding:28px 32px;border-left:1px solid #e2e8f0;border-right:1px solid #e2e8f0;">

            <table style="width:100%;border-collapse:collapse;font-size:14px;">
                <tr>
                    <td style="padding:8px 0;color:#6b7280;width:130px;">Servicio</td>
                    <td style="padding:8px 0;color:#111827;font-weight:600;">{{ $appointment->service->name }}</td>
                </tr>
                <tr style="border-top:1px solid #f3f4f6;">
                    <td style="padding:8px 0;color:#6b7280;">Fecha y hora</td>
                    <td style="padding:8px 0;color:#111827;font-weight:600;">
                        {{ ucfirst($appointment->scheduled_at->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY')) }}, {{ $appointment->scheduled_at->format('g:i A') }}
                    </td>
                </tr>
                <tr style="border-top:1px solid #f3f4f6;">
                    <td style="padding:8px 0;color:#6b7280;">Duración</td>
                    <td style="padding:8px 0;color:#111827;">{{ $appointment->service->duration_minutes }} min</td>
                </tr>
                <tr style="border-top:1px solid #f3f4f6;">
                    <td style="padding:8px 0;color:#6b7280;">Cliente</td>
                    <td style="padding:8px 0;color:#111827;font-weight:600;">{{ $appointment->contact->name }}</td>
                </tr>
                <tr style="border-top:1px solid #f3f4f6;">
                    <td style="padding:8px 0;color:#6b7280;">Teléfono</td>
                    <td style="padding:8px 0;color:#111827;">{{ $appointment->contact->phone }}</td>
                </tr>
                <tr style="border-top:1px solid #f3f4f6;">
                    <td style="padding:8px 0;color:#6b7280;">Email</td>
                    <td style="padding:8px 0;color:#111827;">{{ $appointment->contact->email ?? '—' }}</td>
                </tr>
            </table>

            @if($appointment->notes)
            <div style="margin-top:16px;background:#f9fafb;border-radius:8px;padding:12px;font-size:13px;color:#374151;border:1px solid #e2e8f0;">
                <strong>Notas:</strong> {{ $appointment->notes }}
            </div>
            @endif

        </td>
    </tr>

    <tr>
        <td style="background:#f8fafc;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 16px 16px;padding:16px 32px;text-align:center;">
            <p style="margin:0;color:#9ca3af;font-size:12px;">
                Enviado vía <strong>Guapi</strong> · {{ $appointment->client->name }}
            </p>
        </td>
    </tr>

</table>
</td></tr>
</table>

</body>
</html>
