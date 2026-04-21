<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>
        @if($state === 'pending') Confirmá tu reserva
        @elseif($state === 'already_confirmed') ¡Reserva confirmada!
        @else Reserva cancelada
        @endif
        — {{ $appointment->client->name }} · Guapi
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    @vite('resources/css/app.css')
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .card { width: 100%; max-width: 380px; }
        .business-name {
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 16px;
            letter-spacing: 0.01em;
        }
        .card-wrap {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        /* ── Headers ── */
        .header {
            padding: 32px 24px 28px;
            text-align: center;
        }
        .header-pending  { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .header-confirmed { background: linear-gradient(135deg, #16a34a, #15803d); }
        .header-cancelled { background: linear-gradient(135deg, #9ca3af, #6b7280); }

        .header-icon {
            width: 60px; height: 60px;
            background: rgba(255,255,255,0.22);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .header-icon svg { width: 30px; height: 30px; color: #fff; stroke: #fff; }
        .header h1 { color: #fff; font-size: 20px; font-weight: 800; line-height: 1.2; }
        .header p  { color: rgba(255,255,255,0.78); font-size: 13px; margin-top: 6px; }

        /* ── Detail rows ── */
        .details { padding: 20px 20px 0; display: flex; flex-direction: column; gap: 10px; }
        .detail-row {
            display: flex; align-items: center; gap: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 12px 14px;
        }
        .detail-icon {
            width: 40px; height: 40px; shrink: 0;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .detail-icon svg { width: 18px; height: 18px; stroke: #9ca3af; }
        .detail-label {
            font-size: 10px; font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 2px;
        }
        .detail-value { font-size: 14px; font-weight: 600; color: #111827; }
        .detail-time-big { font-size: 20px; font-weight: 800; }
        .detail-time-pending  .detail-time-big { color: #d97706; }
        .detail-time-confirmed .detail-time-big { color: #16a34a; }
        .detail-time-sub { font-size: 12px; font-weight: 400; color: #9ca3af; margin-left: 4px; }

        /* ── CTA area ── */
        .cta { padding: 20px; }
        .btn-confirm {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%;
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: #fff;
            font-size: 15px; font-weight: 700;
            padding: 14px 20px;
            border-radius: 16px;
            border: none; cursor: pointer;
            box-shadow: 0 4px 14px rgba(22,163,74,0.35);
            transition: opacity 0.15s;
            text-decoration: none;
        }
        .btn-confirm:hover { opacity: 0.92; }
        .btn-confirm svg { width: 18px; height: 18px; stroke: #fff; }
        .cta-hint { text-align: center; font-size: 11px; color: #9ca3af; margin-top: 10px; }

        /* ── Cancel section ── */
        .cancel-section {
            margin-top: 14px;
            border-top: 1px solid #f1f5f9;
            padding-top: 14px;
        }
        .cancel-toggle {
            display: flex; align-items: center; justify-content: center; gap-5px;
            width: 100%;
            background: none; border: none; cursor: pointer;
            font-size: 12px; color: #9ca3af; font-weight: 500;
            padding: 6px;
            transition: color 0.15s;
        }
        .cancel-toggle:hover { color: #dc2626; }
        .cancel-confirm-box {
            display: none;
            margin-top: 10px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 14px;
            padding: 14px 16px;
        }
        .cancel-confirm-box.visible { display: block; }
        .cancel-confirm-box p {
            font-size: 13px; font-weight: 600; color: #991b1b;
            margin-bottom: 10px; text-align: center;
        }
        .btn-cancel-confirm {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            width: 100%;
            background: #dc2626; color: #fff;
            font-size: 13px; font-weight: 700;
            padding: 11px 16px;
            border-radius: 12px;
            border: none; cursor: pointer;
            transition: background 0.15s;
        }
        .btn-cancel-confirm:hover { background: #b91c1c; }
        .btn-cancel-confirm svg { width: 15px; height: 15px; stroke: #fff; flex-shrink: 0; }
        .btn-cancel-abort {
            display: block; width: 100%;
            background: none; border: none; cursor: pointer;
            font-size: 12px; color: #9ca3af;
            margin-top: 8px; text-align: center;
            transition: color 0.15s;
        }
        .btn-cancel-abort:hover { color: #374151; }

        .msg-box {
            border-radius: 14px;
            padding: 14px 16px;
            text-align: center;
        }
        .msg-box-confirmed { background: #f0fdf4; border: 1px solid #bbf7d0; }
        .msg-box-confirmed .msg-title { color: #15803d; font-size: 14px; font-weight: 700; }
        .msg-box-confirmed .msg-sub   { color: #4ade80; font-size: 12px; margin-top: 4px; }
        .msg-box-cancelled { background: #f9fafb; border: 1px solid #e5e7eb; }
        .msg-box-cancelled .msg-title { color: #6b7280; font-size: 14px; font-weight: 600; }
        .msg-box-cancelled .msg-sub   { color: #9ca3af; font-size: 12px; margin-top: 4px; }

        .footer { text-align: center; font-size: 11px; color: #9ca3af; margin-top: 16px; }
    </style>
</head>
<body>
<div class="card">

    <p class="business-name">{{ $appointment->client->name }}</p>

    <div class="card-wrap">

        {{-- Header --}}
        <div class="header
            @if($state === 'pending') header-pending
            @elseif($state === 'already_confirmed') header-confirmed
            @elseif($state === 'cancel_prompt') header-cancelled
            @else header-cancelled
            @endif">
            <div class="header-icon">
                @if($state === 'pending')
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                @elseif($state === 'already_confirmed')
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                @endif
            </div>
            <h1>
                @if($state === 'pending') ¿Confirmás tu reserva?
                @elseif($state === 'already_confirmed') ¡Reserva confirmada!
                @elseif($state === 'cancel_prompt') ¿Cancelar tu reserva?
                @else Reserva cancelada
                @endif
            </h1>
            <p>
                @if($state === 'pending') Revisá los detalles y confirmá tu cita
                @elseif($state === 'already_confirmed') Tu cita está agendada ✓
                @elseif($state === 'cancel_prompt') Confirmá si querés cancelar esta cita
                @else Esta cita ya no está activa
                @endif
            </p>
        </div>

        {{-- Detalle --}}
        <div class="details">

            <div class="detail-row">
                <div class="detail-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="detail-label">Servicio</p>
                    <p class="detail-value">{{ $appointment->service->name }}</p>
                </div>
            </div>

            <div class="detail-row detail-time-{{ $state === 'already_confirmed' ? 'confirmed' : 'pending' }}">
                <div class="detail-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="detail-label">Fecha y hora</p>
                    <p class="detail-value" style="text-transform:capitalize">
                        {{ $appointment->scheduled_at->isoFormat('dddd D [de] MMMM') }}
                    </p>
                    <p>
                        <span class="detail-time-big">{{ $appointment->scheduled_at->format('g:i A') }}</span>
                        <span class="detail-time-sub">· {{ $appointment->service->duration_minutes }} min</span>
                    </p>
                </div>
            </div>

            @if($appointment->service->price)
            <div class="detail-row">
                <div class="detail-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="detail-label">Precio</p>
                    <p class="detail-value">${{ number_format($appointment->service->price, 0, ',', '.') }}</p>
                </div>
            </div>
            @endif

            @if($appointment->client->address)
            <div class="detail-row">
                <div class="detail-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="detail-label">Lugar</p>
                    <p class="detail-value">{{ $appointment->client->address }}</p>
                </div>
            </div>
            @endif

        </div>

        {{-- CTA --}}
        <div class="cta">
            @if($state === 'pending')
                <form method="POST" action="{{ route('appointment.confirm.do', $appointment->confirmation_token) }}">
                    @csrf
                    <button type="submit" class="btn-confirm">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        Confirmar mi reserva
                    </button>
                </form>
                <p class="cta-hint">Al confirmar recibirás un email de confirmación</p>

                <div class="cancel-section">
                    <button type="button" class="cancel-toggle" onclick="toggleCancel()">
                        ¿Necesitás cancelar esta cita?
                    </button>
                    <div class="cancel-confirm-box" id="cancelBox">
                        <p>¿Seguro que querés cancelar?</p>
                        <form method="POST" action="{{ route('appointment.cancel.by_client', $appointment->confirmation_token) }}">
                            @csrf
                            <button type="submit" class="btn-cancel-confirm">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Sí, cancelar mi cita
                            </button>
                        </form>
                        <button type="button" class="btn-cancel-abort" onclick="toggleCancel()">No, mantener mi cita</button>
                    </div>
                </div>

            @elseif($state === 'already_confirmed')
                <div class="msg-box msg-box-confirmed">
                    <p class="msg-title">¡Todo listo! Te esperamos 🎉</p>
                    @if($appointment->confirmed_at)
                        <p class="msg-sub">Confirmada el {{ $appointment->confirmed_at->isoFormat('D [de] MMMM [a las] H:i') }}</p>
                    @endif
                </div>

                <div class="cancel-section">
                    <button type="button" class="cancel-toggle" onclick="toggleCancel()">
                        ¿Necesitás cancelar esta cita?
                    </button>
                    <div class="cancel-confirm-box" id="cancelBox">
                        <p>¿Seguro que querés cancelar?</p>
                        <form method="POST" action="{{ route('appointment.cancel.by_client', $appointment->confirmation_token) }}">
                            @csrf
                            <button type="submit" class="btn-cancel-confirm">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Sí, cancelar mi cita
                            </button>
                        </form>
                        <button type="button" class="btn-cancel-abort" onclick="toggleCancel()">No, mantener mi cita</button>
                    </div>
                </div>

            @elseif($state === 'cancel_prompt')
                <form method="POST" action="{{ route('appointment.cancel.by_client', $appointment->confirmation_token) }}">
                    @csrf
                    <button type="submit" class="btn-confirm" style="background:linear-gradient(135deg,#dc2626,#b91c1c);box-shadow:0 4px 14px rgba(220,38,38,0.35);">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Sí, cancelar mi cita
                    </button>
                </form>
                <p class="cta-hint">Esta acción no se puede deshacer</p>
                <div style="margin-top:12px;text-align:center;">
                    <a href="{{ route('appointment.confirm.show', $appointment->confirmation_token) }}"
                       style="font-size:12px;color:#9ca3af;text-decoration:underline;">
                        No, mantener mi cita
                    </a>
                </div>

            @else
                <div class="msg-box msg-box-cancelled">
                    <p class="msg-title">Esta reserva fue cancelada</p>
                    <p class="msg-sub">Si querés reagendar, contactá directamente al negocio</p>
                </div>
            @endif
        </div>

    </div>

    <p class="footer">Powered by Guapi</p>

</div>
<script>
    function toggleCancel() {
        var box = document.getElementById('cancelBox');
        if (box) box.classList.toggle('visible');
    }
</script>
</body>
</html>
