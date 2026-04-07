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
            background: #eef2ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .wrapper {
            width: 100%;
            max-width: 520px;
        }

        /* ── Card ── */
        .card {
            background: #fff;
            border-radius: 24px;
            border: 1px solid #e0e7ff;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(99,102,241,0.13);
        }

        /* ── Header ── */
        .header {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 60%, #3730a3 100%);
            padding: 44px 36px 36px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
        }
        .header::after {
            content: '';
            position: absolute;
            bottom: -40px; left: -40px;
            width: 160px; height: 160px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
        }
        .brand-icon {
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.18);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(255,255,255,0.25);
        }
        .brand-name {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.4px;
        }

        .main-icon {
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.15);
            border-radius: 22px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            font-size: 38px;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .header h1 {
            color: #fff;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
            letter-spacing: -0.3px;
        }
        .header p {
            color: rgba(255,255,255,0.78);
            font-size: 14px;
            line-height: 1.55;
            position: relative;
            z-index: 1;
        }

        /* ── Body ── */
        .body {
            padding: 32px 36px;
        }

        .alert-box {
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 28px;
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }
        .alert-box.info  { background: #f0f4ff; border: 1px solid #c7d2fe; }
        .alert-box.warn  { background: #fffbeb; border: 1px solid #fde68a; }
        .alert-box.danger{ background: #fff1f2; border: 1px solid #fecdd3; }

        .alert-icon {
            font-size: 22px;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .alert-text strong {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .alert-box.info   .alert-text strong { color: #3730a3; }
        .alert-box.warn   .alert-text strong { color: #92400e; }
        .alert-box.danger .alert-text strong { color: #9f1239; }

        .alert-text p {
            font-size: 13px;
            line-height: 1.6;
        }
        .alert-box.info   .alert-text p { color: #4338ca; }
        .alert-box.warn   .alert-text p { color: #b45309; }
        .alert-box.danger .alert-text p { color: #be123c; }

        /* Steps */
        .steps-title {
            font-size: 12px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-bottom: 14px;
        }
        .steps {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 28px;
        }
        .step {
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }
        .step-num {
            width: 26px; height: 26px;
            background: #eef2ff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #6366f1;
            flex-shrink: 0;
        }
        .step-text {
            font-size: 13px;
            color: #475569;
            line-height: 1.55;
            padding-top: 4px;
        }
        .step-text strong { color: #1e293b; }

        /* Divider */
        .divider {
            height: 1px;
            background: #f1f5f9;
            margin: 0 0 24px;
        }

        /* Buttons */
        .actions { display: flex; flex-direction: column; gap: 10px; }

        .btn-primary {
            display: block;
            width: 100%;
            text-align: center;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            padding: 15px 24px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            letter-spacing: 0.01em;
            box-shadow: 0 4px 14px rgba(99,102,241,0.35);
            transition: opacity .15s;
        }
        .btn-primary:hover { opacity: 0.9; }

        .btn-secondary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            text-align: center;
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            padding: 13px 24px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: background .15s;
        }
        .btn-secondary:hover { background: #f1f5f9; }

        /* Support box */
        .support-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            text-align: center;
        }
        .support-label {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 6px;
        }
        .support-email {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 700;
            color: #6366f1;
            text-decoration: none;
        }
        .support-email:hover { text-decoration: underline; }

        /* Footer */
        .footer {
            padding: 18px 36px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: center;
        }
        .footer p { font-size: 13px; color: #64748b; }
        .btn-register {
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            color: #6366f1;
            text-decoration: none;
            border: 1.5px solid #c7d2fe;
            background: #eef2ff;
            padding: 9px 20px;
            border-radius: 10px;
            transition: background .15s;
        }
        .btn-register:hover { background: #e0e7ff; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="card">

        {{-- Header --}}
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

            <div class="main-icon">
                @if($reason === 'suspended') 🔒
                @else 🏢
                @endif
            </div>

            <h1>
                @if($reason === 'suspended') Cuenta suspendida
                @else Sin acceso a la plataforma
                @endif
            </h1>
            <p>
                @if($reason === 'suspended')
                    Tu organización está temporalmente inactiva
                @else
                    Tu usuario aún no tiene una organización asignada
                @endif
            </p>
        </div>

        {{-- Body --}}
        <div class="body">

            {{-- Alert contextual --}}
            @if($reason === 'suspended')
            <div class="alert-box danger">
                <div class="alert-icon">🚫</div>
                <div class="alert-text">
                    <strong>Cuenta suspendida</strong>
                    <p>Tu organización fue desactivada. Contactá al administrador de Guapi para reactivar el acceso.</p>
                </div>
            </div>
            @elseif($reason === 'not_found')
            <div class="alert-box warn">
                <div class="alert-icon">⚠️</div>
                <div class="alert-text">
                    <strong>Organización no encontrada</strong>
                    <p>La organización vinculada a tu cuenta fue eliminada o no existe. Contactá al soporte.</p>
                </div>
            </div>
            @else
            <div class="alert-box info">
                <div class="alert-icon">ℹ️</div>
                <div class="alert-text">
                    <strong>Acceso pendiente de configuración</strong>
                    <p>Tu cuenta fue creada pero todavía no fue asignada a ninguna organización.</p>
                </div>
            </div>
            @endif

            {{-- Pasos sugeridos --}}
            <p class="steps-title">¿Qué podés hacer?</p>
            <div class="steps">
                @if($reason === 'suspended')
                <div class="step">
                    <div class="step-num">1</div>
                    <p class="step-text">Escribí a <strong>soporte</strong> indicando el nombre de tu organización.</p>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <p class="step-text">El equipo de Guapi revisará el estado de tu cuenta y te contactará.</p>
                </div>
                @else
                <div class="step">
                    <div class="step-num">1</div>
                    <p class="step-text">Avisá al <strong>administrador</strong> de tu organización para que te asigne acceso desde el panel.</p>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <p class="step-text">Una vez asignado, cerrá sesión y volvé a ingresar con tus credenciales.</p>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <p class="step-text">Si el problema persiste, contactá a <strong>soporte</strong> con tu email de registro.</p>
                </div>
                @endif
            </div>

            <div class="divider"></div>

            <div class="actions">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-primary">
                        ← Volver al inicio de sesión
                    </button>
                </form>

                <div class="support-box">
                    <p class="support-label">¿Necesitás ayuda? Contactá al administrador de tu organización para que configure tu acceso.</p>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>¿Sos nuevo en Guapi?</p>
            <form method="POST" action="{{ route('logout.to.register') }}">
                @csrf
                <button type="submit" class="btn-register">
                    Registrarse →
                </button>
            </form>
        </div>

    </div>
</div>
</body>
</html>
