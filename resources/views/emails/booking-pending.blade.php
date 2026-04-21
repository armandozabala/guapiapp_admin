<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmá tu reserva</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Helvetica Neue',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
<tr><td align="center">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;">

    <tr>
        <td style="background-color:#f59e0b;background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:16px 16px 0 0;padding:36px 32px 28px;text-align:center;">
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
            <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">¡Tu reserva está pendiente!</h1>
            <p style="margin:8px 0 0;color:rgba(255,255,255,0.85);font-size:14px;">
                Confirmala con un clic para asegurar tu lugar
            </p>
        </td>
    </tr>

    <tr>
        <td style="background:#ffffff;padding:28px 32px;border-left:1px solid #e2e8f0;border-right:1px solid #e2e8f0;">

            <p style="margin:0 0 20px;color:#374151;font-size:14px;">
                Hola <strong>{{ $appointment->contact->name }}</strong>, recibimos tu solicitud de reserva con los siguientes detalles:
            </p>

            <table width="100%" cellpadding="0" cellspacing="0"
                   style="background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden;margin-bottom:24px;">
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Negocio</span>
                        <strong style="color:#111827;font-size:15px;">{{ $appointment->client->name }}</strong>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Servicio</span>
                        <strong style="color:#111827;font-size:15px;">{{ $appointment->service->name }}</strong>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Fecha y hora</span>
                        <strong style="color:#111827;font-size:15px;">
                            {{ ucfirst($appointment->scheduled_at->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY')) }}
                        </strong>
                        <span style="display:block;color:#d97706;font-size:18px;font-weight:700;margin-top:2px;">
                            {{ $appointment->scheduled_at->format('g:i A') }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Duración</span>
                        <span style="color:#374151;font-size:14px;">{{ $appointment->service->duration_minutes }} minutos</span>
                    </td>
                </tr>
                @if($appointment->service->price)
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Precio</span>
                        <span style="color:#374151;font-size:14px;font-weight:600;">${{ number_format($appointment->service->price, 0, ',', '.') }}</span>
                    </td>
                </tr>
                @endif
                @if($appointment->client->address)
                <tr>
                    <td style="padding:14px 16px;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Lugar</span>
                        <span style="color:#374151;font-size:14px;">{{ $appointment->client->address }}</span>
                        @if($mapUrl)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($appointment->client->address) }}" target="_blank" style="display:block;margin-top:8px;text-decoration:none;">
                            <img src="{{ $mapUrl }}" alt="Mapa" width="480"
                                 style="width:100%;border-radius:8px;display:block;border:1px solid #e2e8f0;">
                            <span style="display:inline-block;margin-top:6px;font-size:12px;color:#6366f1;font-weight:600;">📍 Ver en Google Maps</span>
                        </a>
                        @else
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($appointment->client->address) }}"
                           target="_blank"
                           style="display:inline-block;margin-top:6px;font-size:12px;color:#6366f1;font-weight:600;text-decoration:none;">
                            📍 Ver en Google Maps
                        </a>
                        @endif
                    </td>
                </tr>
                @endif
            </table>

            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td align="center" style="padding-bottom:10px;">
                        <a href="{{ url('/confirmar/' . $appointment->confirmation_token) }}"
                           style="display:inline-block;background-color:#f59e0b;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;
                                  font-weight:700;font-size:15px;text-decoration:none;padding:14px 36px;
                                  border-radius:10px;letter-spacing:0.02em;">
                            ✅ Confirmar mi reserva
                        </a>
                    </td>
                </tr>
                <tr>
                    <td align="center" style="padding-top:4px;">
                        <table cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td align="center" bgcolor="#fef2f2"
                                    style="background-color:#fef2f2;border-radius:10px;border:2px solid #fca5a5;">
                                    <a href="{{ url('/cancelar/' . $appointment->confirmation_token) }}"
                                       style="display:inline-block;color:#dc2626;font-weight:700;font-size:13px;
                                              text-decoration:none;padding:10px 28px;border-radius:10px;
                                              letter-spacing:0.01em;">
                                        ✕ No puedo asistir, cancelar
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <p style="margin:20px 0 0;color:#9ca3af;font-size:12px;text-align:center;line-height:1.6;">
                Si no solicitaste esta reserva, podés ignorar este correo.<br>
                Los enlaces son de uso único.
            </p>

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
