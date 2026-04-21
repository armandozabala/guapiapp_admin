<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentCancelledMail;
use App\Mail\AppointmentConfirmedMail;
use App\Mail\BookingCancelledByClientMail;
use App\Mail\BookingConfirmedMail;
use App\Models\Appointment;
use Illuminate\Support\Facades\Mail;

class AppointmentConfirmationController extends Controller
{
    public function show(string $token)
    {
        $appointment = Appointment::where('confirmation_token', $token)
            ->with(['service', 'contact', 'client'])
            ->firstOrFail();

        if ($appointment->isCancelled()) {
            return view('portal.booking-confirm', [
                'appointment' => $appointment,
                'state'       => 'cancelled',
            ]);
        }

        if ($appointment->isConfirmed()) {
            return view('portal.booking-confirm', [
                'appointment' => $appointment,
                'state'       => 'already_confirmed',
            ]);
        }

        return view('portal.booking-confirm', [
            'appointment' => $appointment,
            'state'       => 'pending',
        ]);
    }

    public function confirm(string $token)
    {
        $appointment = Appointment::where('confirmation_token', $token)
            ->with(['service', 'contact', 'client'])
            ->firstOrFail();

        if (!$appointment->isPending()) {
            return redirect()->route('appointment.confirm.show', $token);
        }

        $appointment->update([
            'status'       => 'confirmed',
            'confirmed_by' => $appointment->contact->name ?? 'Cliente',
            'confirmed_at' => now(),
        ]);

        // Email de confirmación al cliente
        if ($appointment->contact->email) {
            try {
                Mail::to($appointment->contact->email)
                    ->send(new AppointmentConfirmedMail($appointment));
            } catch (\Throwable) {}
        }

        // Notificar al negocio que el cliente confirmó
        $adminEmails = $appointment->client->adminNotificationEmails();
        if ($adminEmails) {
            try {
                Mail::to($adminEmails)->send(new BookingConfirmedMail($appointment));
            } catch (\Throwable) {}
        }

        return redirect()->route('appointment.confirm.show', $token);
    }

    public function showCancel(string $token)
    {
        $appointment = Appointment::where('confirmation_token', $token)
            ->with(['service', 'contact', 'client'])
            ->firstOrFail();

        if ($appointment->isCancelled()) {
            return redirect()->route('appointment.confirm.show', $token);
        }

        return view('portal.booking-confirm', [
            'appointment' => $appointment,
            'state'       => 'cancel_prompt',
        ]);
    }

    public function cancelByClient(string $token)
    {
        $appointment = Appointment::where('confirmation_token', $token)
            ->with(['service', 'contact', 'client'])
            ->firstOrFail();

        if ($appointment->isCancelled()) {
            return redirect()->route('appointment.confirm.show', $token);
        }

        $appointment->update(['status' => 'cancelled']);

        // Confirmar la cancelación al cliente
        if ($appointment->contact->email) {
            try {
                Mail::to($appointment->contact->email)
                    ->send(new AppointmentCancelledMail($appointment));
            } catch (\Throwable) {}
        }

        // Notificar al negocio que el cliente canceló
        $adminEmails = $appointment->client->adminNotificationEmails();
        if ($adminEmails) {
            try {
                Mail::to($adminEmails)->send(new BookingCancelledByClientMail($appointment));
            } catch (\Throwable) {}
        }

        return redirect()->route('appointment.confirm.show', $token);
    }
}
