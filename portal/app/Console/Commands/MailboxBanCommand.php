<?php

namespace App\Console\Commands;

use App\Models\Mailbox;
use App\Services\MailboxBan;
use Illuminate\Console\Command;
use RuntimeException;

class MailboxBanCommand extends Command
{
    protected $signature = 'mailbox:ban {emails* : Direcciones completas}
        {--reason=Nombre ofensivo o de odio : Motivo interno}
        {--no-mail : No avisar al email de recuperación}
        {--undo : Quitar el baneo}';

    protected $description = 'Cierra buzones gratis por incumplir el uso aceptable, sin borrar nada (--undo lo deshace)';

    public function handle(MailboxBan $bans): int
    {
        $failed = false;
        foreach ($this->argument('emails') as $email) {
            try {
                $mailbox = Mailbox::where('email', $email)->first() ?? throw new RuntimeException('No existe.');
                $this->option('undo')
                    ? $bans->unban($mailbox)
                    : $bans->ban($mailbox, $this->option('reason'), ! $this->option('no-mail'));
                $this->info("{$email}: ".($this->option('undo') ? 'reactivado' : 'baneado'));
            } catch (RuntimeException $e) {
                $failed = true;
                $this->error("{$email}: {$e->getMessage()}");
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
