<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>Sin acceso — Guapi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .card {
            background: #fff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            max-width: 440px;
            width: 100%;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
        }
        .header {
            padding: 36px 32px 28px;
            text-align: center;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }
        .brand-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-icon svg { display: block; }
        .brand-name {
            font-size: 17px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.3px;
        }
        .icon-wrap {
            width: 64px; height: 64px;
            background: rgba(255,255,255,0.15);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            font-size: 30px;
        }
        .header h1 {
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .header p {
            color: rgba(255,255,255,0.8);
            font-size: 13px;
            line-height: 1.5;
        }
        .body {
            padding: 28px 32px;
        }
        .message-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }
        .message-box .dot {
            width: 8px; height: 8px;
            background: #6366f1;
            border-radius: 50%;
            margin-top: 5px;
            flex-shrink: 0;
        }
        .message-box p {
            font-size: 13px;
            color: #475569;
            line-height: 1.6;
        }
        .message-box strong { color: #1e293b; }
        .actions { display: flex; flex-direction: column; gap: 10px; }
        .btn-primary {
            display: block;
            text-align: center;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            padding: 13px 24px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            width: 100%;
            letter-spacing: 0.01em;
        }
        .btn-primary:hover { opacity: 0.92; }
        .btn-secondary {
            display: block;
            text-align: center;
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            width: 100%;
        }
        .btn-secondary:hover { background: #f1f5f9; color: #475569; }
        .footer {
            padding: 14px 32px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }
        .footer p {
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="card">

        <div class="header">
            <div class="brand">
                <div class="brand-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="brand-name">Guapi</span>
            </div>
            <div class="icon-wrap">
                @if($reason === 'suspended')
                    🔒
                @else
                    🏢
                @endif
            </div>
            <h1>
                @if($reason === 'suspended')
                    Cuenta suspendida
                @else
                    Sin organización asignada
                @endif
            </h1>
            <p>
                @if($reason === 'suspended')
                    Tu cuenta está temporalmente inactiva
                @else
                    Tu usuario aún no tiene acceso a ninguna organización
                @endif
            </p>
        </div>

        <div class="body">
            <div class="message-box">
                <div class="dot"></div>
                <p>
                    @if($reason === 'suspended')
                        Tu organización fue <strong>suspendida</strong>. Contactá al administrador para reactivar el acceso.
                    @elseif($reason === 'not_found')
                        La organización asociada a tu cuenta <strong>no fue encontrada</strong>. Es posible que haya sido eliminada.
                    @else
                        Tu usuario existe pero todavía <strong>no fue asignado a ninguna organización</strong>. Contactá al administrador para que te configure el acceso.
                    @endif
                </p>
            </div>

            <div class="actions">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-primary">
                        Volver al inicio de sesión
                    </button>
                </form>
                <a href="mailto:armandozabala@gmail.com" class="btn-secondary">
                    Contactar soporte
                </a>
            </div>
        </div>

        <div class="footer">
            <p>Guapi · Plataforma de gestión de citas</p>
        </div>

    </div>
</body>
</html>
