<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Nueva reserva</title></head>
<body style="font-family:sans-serif;background:#f9fafb;padding:24px;">
<div style="max-width:520px;margin:0 auto;background:#fff;border-radius:12px;padding:32px;border:1px solid #e5e7eb;">

    <h2 style="margin:0 0 4px;color:#111827;font-size:20px;">Nueva reserva 📅</h2>
    <p style="margin:0 0 24px;color:#6b7280;font-size:14px;">{{ $appointment->client->name }}</p>

    <table style="width:100%;border-collapse:collapse;font-size:14px;">
        <tr>
            <td style="padding:8px 0;color:#6b7280;width:130px;">Servicio</td>
            <td style="padding:8px 0;color:#111827;font-weight:600;">{{ $appointment->service->name }}</td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Fecha y hora</td>
            <td style="padding:8px 0;color:#111827;font-weight:600;">
                {{ $appointment->scheduled_at->isoFormat('dddd D [de] MMMM YYYY, H:mm') }}
            </td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Duraci&oacute;n</td>
            <td style="padding:8px 0;color:#111827;">{{ $appointment->service->duration_minutes }} min</td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Cliente</td>
            <td style="padding:8px 0;color:#111827;font-weight:600;">{{ $appointment->contact->name }}</td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Tel&eacute;fono</td>
            <td style="padding:8px 0;color:#111827;">{{ $appointment->contact->phone }}</td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Email</td>
            <td style="padding:8px 0;color:#111827;">{{ $appointment->contact->email ?? '—' }}</td>
        </tr>
    </table>

    @if($appointment->notes)
    <div style="margin-top:16px;background:#f9fafb;border-radius:8px;padding:12px;font-size:13px;color:#374151;">
        <strong>Notas:</strong> {{ $appointment->notes }}
    </div>
    @endif

</div>
</body>
</html>
