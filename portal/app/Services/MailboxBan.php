<?php

namespace App\Services;

use App\Jobs\KickMailboxConnections;
use App\Mail\LifecycleNotice;
use App\Models\Mailbox;
use App\Models\MailboxState;
use App\Models\OauthToken;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

/**
 * Cerrar un buzón gratis por incumplir el uso aceptable (D-031). Deja de recibir, de entrar y de enviar,
 * pero no se borra nada: se puede deshacer con `unban()`. El nombre sigue ocupado.
 * Los de pago no se banean aquí: antes se habla con el cliente (y se cancela o devuelve el cobro).
 */
class MailboxBan
{
    /** @throws RuntimeException si es interno, de pago o no está en uso */
    public function ban(Mailbox $mailbox, string $reason, bool $notify = true): void
    {
        $subscription = $mailbox->user?->subscription("mailbox:{$mailbox->id}");
        if ($mailbox->isInternal()) {
            throw new RuntimeException('Es un buzón interno.');
        }
        if ($mailbox->tier !== 'free' || ($subscription && ! $subscription->ended())) {
            throw new RuntimeException('Es de pago: contacta antes con el cliente.');
        }
        $state = MailboxState::for($mailbox->id);
        if ($mailbox->status !== 'active' || $state->banned_at) {
            throw new RuntimeException('No está activo o ya está baneado.');
        }

        $state->fill(['banned_at' => now(), 'ban_reason' => $reason])->save();
        $mailbox->update(['status' => 'suspended', 'active' => false]);
        OauthToken::where('mailbox_id', $mailbox->id)->whereNull('revoked_at')->update(['revoked_at' => now()]);
        try {
            KickMailboxConnections::dispatchSync($mailbox->email);   // sin cola: su servicio no puede usar sudo
        } catch (Throwable $e) {
            report($e);
        }
        Log::info("Baneado {$mailbox->email}: {$reason}");

        if ($notify && $email = $mailbox->user?->email) {
            Mail::to($email)->queue(new LifecycleNotice('banned', $mailbox->email));
        }
    }

    public function unban(Mailbox $mailbox): void
    {
        $state = MailboxState::for($mailbox->id);
        if (! $state->banned_at || $mailbox->status !== 'suspended') {
            throw new RuntimeException('No está baneado.');
        }
        $mailbox->update(['status' => 'active', 'active' => true]);
        $state->fill(['banned_at' => null, 'ban_reason' => null])->save();
        Log::info("Baneo quitado: {$mailbox->email}");
    }
}
