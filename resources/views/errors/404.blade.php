<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>Página no encontrada — Guapi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background: #0f0f1a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            overflow: hidden;
            position: relative;
        }

        /* Fondo animado */
        .bg-glow {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }
        .bg-glow::before {
            content: '';
            position: absolute;
            top: -20%;
            left: 50%;
            transform: translateX(-50%);
            width: 800px;
            height: 600px;
            background: radial-gradient(ellipse at center, rgba(99,102,241,0.18) 0%, transparent 70%);
        }
        .bg-glow::after {
            content: '';
            position: absolute;
            bottom: -10%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(ellipse at center, rgba(79,70,229,0.1) 0%, transparent 70%);
        }

        .container {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 640px;
            width: 100%;
        }

        /* Logo */
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 56px;
        }
        .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 24px rgba(99,102,241,0.5);
        }
        .brand-name {
            font-size: 22px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
        }

        /* Número grande */
        .error-number {
            font-size: clamp(120px, 20vw, 200px);
            font-weight: 900;
            line-height: 1;
            letter-spacing: -8px;
            background: linear-gradient(135deg, #6366f1 0%, #818cf8 50%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            filter: drop-shadow(0 0 40px rgba(99,102,241,0.4));
        }

        /* Icono central */
        .icon-wrap {
            width: 96px; height: 96px;
            background: rgba(99,102,241,0.12);
            border: 1px solid rgba(99,102,241,0.25);
            border-radius: 28px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 32px;
            box-shadow: 0 0 32px rgba(99,102,241,0.15);
        }

        h1 {
            font-size: clamp(28px, 4vw, 40px);
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            margin-bottom: 16px;
        }

        .subtitle {
            font-size: 16px;
            color: rgba(255,255,255,0.5);
            line-height: 1.65;
            max-width: 420px;
            margin: 0 auto 48px;
        }

        /* Botones */
        .actions {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(99,102,241,0.45);
            transition: transform .15s, box-shadow .15s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(99,102,241,0.55);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.7);
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.12);
            transition: background .15s;
        }
        .btn-secondary:hover { background: rgba(255,255,255,0.1); }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 24px;
            left: 0; right: 0;
            text-align: center;
            font-size: 12px;
            color: rgba(255,255,255,0.2);
            z-index: 1;
        }
    </style>
</head>
<body>

<div class="bg-glow"></div>

<div class="container">

    <div class="brand">
        <div class="brand-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                 fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
        <span class="brand-name">Guapi</span>
    </div>

    <div class="error-number">404</div>

    <div class="icon-wrap">
        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24"
             fill="none" stroke="#818cf8" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            <line x1="11" y1="8" x2="11" y2="12"/>
            <line x1="11" y1="16" x2="11.01" y2="16"/>
        </svg>
    </div>

    <h1>Página no encontrada</h1>

    <p class="subtitle">
        La dirección que buscás no existe, fue movida o simplemente nunca estuvo aquí.
        Volvé al panel y continuá desde donde dejaste.
    </p>

    <div class="actions">
        @auth
            <a href="{{ route('dashboard') }}" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 5l-7 7 7 7"/>
                </svg>
                Volver al panel
            </a>
            <a href="{{ route('inbox') }}" class="btn-secondary">
                Ir a la bandeja
            </a>
        @else
            <a href="{{ route('login') }}" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 5l-7 7 7 7"/>
                </svg>
                Ir al inicio de sesión
            </a>
        @endauth
    </div>

</div>

<div class="footer">
    &copy; {{ date('Y') }} Guapi · Todos los derechos reservados
</div>

</body>
</html>
