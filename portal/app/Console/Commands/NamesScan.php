<?php

namespace App\Console\Commands;

use App\Models\Alias;
use App\Models\Mailbox;
use App\Services\BannedWords;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class NamesScan extends Command
{
    protected $signature = 'names:scan';

    protected $description = 'Lista los buzones y alias en uso que llevan una palabra prohibida (solo lectura)';

    public function handle(BannedWords $banned): int
    {
        $rows = [];
        foreach (Mailbox::where('status', '!=', 'deleted')->where('tier', '!=', 'system')->orderBy('email')->get() as $mailbox) {
            if ($word = $banned->match($mailbox->local_part)) {
                $rows[] = [$mailbox->email, 'buzón', $mailbox->tier, $mailbox->status, $word->word];
            }
        }
        foreach (Alias::whereNotNull('mailbox_id')->whereNull('deleted_at')->get() as $alias) {
            if ($word = $banned->match(Str::before($alias->source, '@'))) {
                $rows[] = [$alias->source, 'alias de '.$alias->destination, '', '', $word->word];
            }
        }
        $this->table(['Dirección', 'Tipo', 'Plan', 'Estado', 'Palabra'], $rows);

        return self::SUCCESS;
    }
}
