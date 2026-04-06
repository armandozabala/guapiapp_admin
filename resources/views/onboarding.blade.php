<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a Guapi — Guía de inicio</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            padding: 32px 16px;
        }

        .container {
            max-width: 680px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 20px;
            padding: 36px 32px;
            color: white;
            text-align: center;
            margin-bottom: 28px;
        }
        .header .logo {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }
        .header .tagline {
            font-size: 15px;
            opacity: 0.85;
        }
        .header .business-name {
            margin-top: 20px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 18px;
            font-weight: 600;
        }

        /* Sección */
        .section {
            background: white;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 16px;
            border: 1px solid #e2e8f0;
        }
        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .section-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        /* Datos del negocio */
        .data-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f8fafc;
            gap: 16px;
        }
        .data-row:last-child { border-bottom: none; }
        .data-label { font-size: 13px; color: #64748b; flex-shrink: 0; }
        .data-value {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            text-align: right;
            word-break: break-all;
        }
        .data-value.mono {
            font-family: monospace;
            background: #f8fafc;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
        }
        .data-value.highlight {
            color: #4f46e5;
            font-size: 16px;
        }

        /* Pasos */
        .steps { display: flex; flex-direction: column; gap: 12px; }
        .step {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }
        .step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #4f46e5;
            color: white;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-center: center;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .step-content { flex: 1; }
        .step-title { font-size: 14px; font-weight: 600; color: #1e293b; margin-bottom: 2px; }
        .step-desc { font-size: 13px; color: #64748b; line-height: 1.5; }

        /* Mensaje sugerido */
        .message-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 16px;
            font-size: 14px;
            line-height: 1.6;
            color: #166534;
        }
        .message-box strong { color: #15803d; }

        /* Alerta */
        .alert {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 13px;
            color: #9a3412;
            line-height: 1.5;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        /* Soporte */
        .support {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            border-radius: 16px;
            padding: 20px 24px;
            text-align: center;
            margin-bottom: 16px;
        }
        .support p { font-size: 13px; color: #0369a1; line-height: 1.6; }
        .support strong { font-size: 15px; color: #0c4a6e; display: block; margin-bottom: 6px; }

        /* Footer */
        .footer {
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            padding-top: 8px;
        }

        /* Checklist */
        .checklist { display: flex; flex-direction: column; gap: 10px; }
        .check-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            background: #f8fafc;
            border-radius: 10px;
            font-size: 14px;
            color: #334155;
        }
        .check-box {
            width: 20px;
            height: 20px;
            border: 2px solid #cbd5e1;
            border-radius: 5px;
            flex-shrink: 0;
        }
        @media print {
            .check-box { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        /* Botón WhatsApp */
        .wa-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #25d366;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            margin-top: 12px;
        }
        .wa-btn:hover { background: #1ebe5d; }
        .wa-btn svg { width: 20px; height: 20px; fill: white; }

        /* Print */
        @media print {
            body { background: white; padding: 0; }
            .no-print { display: none; }
        }

        /* Botón imprimir */
        .print-btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 16px;
            text-align: center;
        }
        .print-btn:hover { background: #4338ca; }
    </style>
</head>
<body>
    <div class="container">

        {{-- Botón imprimir --}}
        <button class="print-btn no-print" onclick="window.print()">
            🖨️ Imprimir / Guardar como PDF
        </button>

        {{-- Header --}}
        <div class="header">
            <div class="logo">Guapi</div>
            <div class="tagline">Plataforma de atención por WhatsApp</div>
            @if(request('negocio'))
                <div class="business-name">{{ request('negocio') }}</div>
            @endif
        </div>

        {{-- Datos de acceso --}}
        <div class="section">
            <div class="section-title">
                <div class="section-icon" style="background:#ede9fe;">🔑</div>
                Tus datos de acceso
            </div>
            <div class="data-row">
                <span class="data-label">Plataforma</span>
                <span class="data-value highlight">agenda.armandozabala.dev</span>
            </div>
            <div class="data-row">
                <span class="data-label">Usuario (email)</span>
                <span class="data-value">{{ request('email', 'tu@correo.com') }}</span>
            </div>
            <div class="data-row">
                <span class="data-label">Contraseña</span>
                <span class="data-value mono">{{ request('pass', '••••••••') }}</span>
            </div>
            <div class="data-row">
                <span class="data-label">Número de atención</span>
                <span class="data-value highlight">{{ request('numero', '+XX XXX XXX XXXX') }}</span>
            </div>
        </div>

        {{-- Qué es Guapi --}}
        <div class="section">
            <div class="section-title">
                <div class="section-icon" style="background:#dcfce7;">💬</div>
                ¿Cómo funciona?
            </div>
            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <div class="step-title">Tus clientes escriben al número de atención</div>
                        <div class="step-desc">El número nuevo es tu canal oficial. Tu WhatsApp personal sigue igual, sin cambios.</div>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <div class="step-content">
                        <div class="step-title">Los mensajes llegan a la bandeja</div>
                        <div class="step-desc">Entrás a la plataforma y ves todos los mensajes organizados por conversación, en tiempo real.</div>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <div class="step-content">
                        <div class="step-title">Respondés desde la plataforma</div>
                        <div class="step-desc">El cliente recibe tu respuesta como un WhatsApp normal desde el número de atención.</div>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">4</div>
                    <div class="step-content">
                        <div class="step-title">Gestionás citas y cobros</div>
                        <div class="step-desc">Desde la plataforma podés ver el calendario de citas y el reporte de pagos de tu negocio.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mensaje para clientes --}}
        <div class="section">
            <div class="section-title">
                <div class="section-icon" style="background:#fef9c3;">📢</div>
                Avisale a tus clientes
            </div>
            <p style="font-size:13px; color:#64748b; margin-bottom:12px;">
                Enviá este mensaje desde tu WhatsApp personal para que tus clientes sepan el nuevo canal de atención:
            </p>
            <div class="message-box">
                ¡Hola! 👋 A partir de ahora atendemos consultas y citas por nuestro canal oficial de WhatsApp.<br><br>
                📲 <strong>Nuevo número: {{ request('numero', '+XX XXX XXX XXXX') }}</strong><br><br>
                Por ahí podés agendar tu cita, hacer consultas y recibir confirmaciones. ¡Te esperamos! 😊
            </div>
        </div>

        {{-- Checklist inicio rápido --}}
        <div class="section">
            <div class="section-title">
                <div class="section-icon" style="background:#f0fdf4;">✅</div>
                Tus primeros pasos
            </div>
            <div class="checklist">
                <div class="check-item">
                    <div class="check-box"></div>
                    <span>Ingresá a la plataforma con tu email y contraseña</span>
                </div>
                <div class="check-item">
                    <div class="check-box"></div>
                    <span>Revisá la bandeja de entrada — ahí van a aparecer los mensajes de tus clientes</span>
                </div>
                <div class="check-item">
                    <div class="check-box"></div>
                    <span>Avisale a tus clientes el nuevo número usando el mensaje sugerido de arriba</span>
                </div>
                <div class="check-item">
                    <div class="check-box"></div>
                    <span>Guardá este documento o imprímilo para tenerlo de referencia</span>
                </div>
            </div>
        </div>

        {{-- Importante --}}
        <div class="alert" style="margin-bottom:16px;">
            <span style="font-size:18px;">⚠️</span>
            <span>
                <strong>Importante:</strong> Tu WhatsApp personal o Business <strong>no se ve afectado</strong>.
                El número de atención es exclusivo para la plataforma y no reemplaza tu WhatsApp actual.
            </span>
        </div>

        {{-- Soporte --}}
        <div class="support">
            <strong>¿Necesitás ayuda?</strong>
            <p>
                Escribinos por WhatsApp ante cualquier duda sobre el uso de la plataforma.<br>
                Estamos disponibles para ayudarte a configurar y empezar.
            </p>
            @php
                $soporteNum = request('soporte', '573001234567');
                $negocio = request('negocio', '');
                $waMsg = urlencode('Hola! Soy ' . ($negocio ?: 'un usuario de Guapi') . ' y necesito ayuda con la plataforma.');
            @endphp
            <a class="wa-btn no-print" href="https://wa.me/{{ $soporteNum }}?text={{ $waMsg }}" target="_blank">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Escribir al soporte
            </a>
            <p class="no-print" style="font-size:11px; color:#7dd3fc; margin-top:8px;">
                También podés escribir directamente al <strong>+{{ $soporteNum }}</strong>
            </p>
        </div>

        <div class="footer">
            Guapi — Plataforma de atención por WhatsApp · agenda.armandozabala.dev
        </div>

    </div>
</body>
</html>
