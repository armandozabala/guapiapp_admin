<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva solicitud de WhatsApp</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f8fafc; margin: 0; padding: 32px 16px; color: #1e293b; }
        .container { max-width: 560px; margin: 0 auto; }
        .card { background: white; border-radius: 16px; padding: 36px 32px; border: 1px solid #e2e8f0; }
        .icon { width: 56px; height: 56px; background: #fef9c3; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; font-size: 28px; }
        h1 { font-size: 20px; font-weight: 700; margin: 0 0 8px; }
        p { font-size: 15px; color: #475569; line-height: 1.6; margin: 0 0 16px; }
        .data-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px; }
        .data-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .data-row:last-child { border-bottom: none; }
        .data-label { color: #64748b; }
        .data-value { font-weight: 600; color: #1e293b; }
        .data-value.mono { font-family: monospace; background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 6px; }
        .btn { display: inline-block; background: #4f46e5; color: white; text-decoration: none; border-radius: 10px; padding: 12px 24px; font-size: 15px; font-weight: 600; }
        .footer { text-align: center; font-size: 12px; color: #94a3b8; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="icon">📲</div>
            <h1>Nueva solicitud de WhatsApp</h1>
            <p>Un administrador solicitó la activación de un número de WhatsApp Business. Revisá los detalles y completá el proceso en Meta.</p>

            <div class="data-box">
                <div class="data-row">
                    <span class="data-label">Negocio</span>
                    <span class="data-value">{{ $provisionRequest->client->name ?? '—' }}</span>
                </div>
                <div class="data-row">
                    <span class="data-label">Organización</span>
                    <span class="data-value">{{ $provisionRequest->tenant->name ?? '—' }}</span>
                </div>
                <div class="data-row">
                    <span class="data-label">Número solicitado</span>
                    <span class="data-value mono">{{ $provisionRequest->requested_phone }}</span>
                </div>
                <div class="data-row">
                    <span class="data-label">Solicitado por</span>
                    <span class="data-value">{{ $provisionRequest->requestedBy->name ?? '—' }} ({{ $provisionRequest->requestedBy->email ?? '—' }})</span>
                </div>
                <div class="data-row">
                    <span class="data-label">Fecha</span>
                    <span class="data-value">{{ $provisionRequest->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <p>Entrá al panel para gestionar la solicitud:</p>
            <a href="{{ url('/superadmin/whatsapp') }}" class="btn">Ver solicitudes →</a>
        </div>
        <div class="footer">
            Guapi — Plataforma de atención por WhatsApp · agenda.armandozabala.dev
        </div>
    </div>
</body>
</html>
