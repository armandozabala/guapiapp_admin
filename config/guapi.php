<?php

return [
    /*
     * Correo al que se notifican las nuevas solicitudes de activación de WhatsApp.
     * Configurable desde .env con GUAPI_SUPERADMIN_EMAIL.
     */
    'superadmin_notify_email' => env('GUAPI_SUPERADMIN_EMAIL', 'superadmin@admin.com'),
];
