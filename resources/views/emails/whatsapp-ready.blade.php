<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu WhatsApp está listo</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f8fafc; margin: 0; padding: 32px 16px; color: #1e293b; }
        .container { max-width: 560px; margin: 0 auto; }
        .card { background: white; border-radius: 16px; padding: 36px 32px; border: 1px solid #e2e8f0; }
        .icon { width: 56px; height: 56px; background: #dcfce7; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; font-size: 28px; }
        h1 { font-size: 20px; font-weight: 700; margin: 0 0 8px; }
        p { font-size: 15px; color: #475569; line-height: 1.6; margin: 0 0 16px; }
        .highlight { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 14px 16px; font-size: 14px; color: #166534; margin-bottom: 20px; }
        .btn { display: inline-block; background: #4f46e5; color: white; text-decoration: none; border-radius: 10px; padding: 12px 24px; font-size: 15px; font-weight: 600; }
        .footer { text-align: center; font-size: 12px; color: #94a3b8; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="icon">✅</div>
            <h1>¡Tu WhatsApp está activo!</h1>
            <p>
                El número de WhatsApp Business para <strong>{{ $client->name }}</strong>
                ya fue configurado exitosamente. Podés empezar a recibir y enviar mensajes desde la plataforma.
            </p>
            <div class="highlight">
                📲 Ya podés compartir el número con tus clientes y recibir mensajes en la bandeja de entrada.
            </div>
            <p>Accedé a la plataforma para verificar que todo esté en orden:</p>
            <a href="{{ url('/bandeja') }}" class="btn">Ir a la bandeja de entrada →</a>
        </div>
        <div class="footer">
            Guapi — Plataforma de atención por WhatsApp · agenda.armandozabala.dev
        </div>
    </div>
</body>
</html>
