<x-signup-layout title="Mi cuenta" :wide="true">
    <p class="mt-1 text-sm text-stone-500">Email de recuperación: <span data-ph-mask>{{ $user->email }}</span> · <a href="{{ route('account.email') }}" class="font-medium underline">Cambiar</a></p>
    <p class="mt-1 text-sm text-stone-500">
        <a href="{{ route('account.security') }}" class="font-medium underline">Seguridad</a>:
        {{ $user->hasTwoFactor() ? 'verificación en dos pasos activada' : 'verificación en dos pasos desactivada' }} · {{ trans_choice('{0} sin passkeys|{1} 1 passkey|[2,*] :count passkeys', $user->passkeys()->count()) }}
    </p>

    @unless ($user->hasVerifiedEmail())
        <div class="mt-5 rounded-2xl bg-amarillo/20 p-4 text-sm">
            <p class="font-semibold">Confirma tu email de recuperación para poder enviar correo.</p>
            <a href="{{ route('signup.verify') }}" class="mt-2 inline-block rounded-xl bg-white px-4 py-2 font-semibold ring-1 ring-stone-300 hover:bg-stone-50">Confirmar ahora</a>
        </div>
    @endunless

    @if ($mailboxes->isEmpty())
        <p class="mt-6 text-stone-600">Todavía no tienes ningún buzón. <a href="{{ route('signup.plan') }}" class="font-semibold text-rojo underline">Termina el alta</a></p>
    @endif

    <x-slot:after>
        @if ($mailboxes->isNotEmpty())
            <h2 class="mt-10 px-1 text-sm font-bold uppercase tracking-wide text-stone-500">{{ trans_choice('{1} Tu buzón|[2,*] Tus :count buzones', $mailboxes->count()) }}</h2>
        @endif

        @foreach ($mailboxes as $mailbox)
            <article class="mt-6 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-stone-200 first-of-type:mt-3">
                <header class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-200 bg-stone-50 p-4 sm:p-5">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-rojo text-lg font-bold text-white" aria-hidden="true">@</span>
                        {{-- En móvil, si no cabe, que parta por la @ y no a mitad de palabra --}}
                        <p class="min-w-0 break-words text-base font-bold sm:text-lg" data-ph-mask>{{ Str::before($mailbox->email, '@') }}<wbr>{{ '@'.Str::after($mailbox->email, '@') }}</p>
                    </div>
                    @if ($mailbox->status !== 'active')
                        <span class="rounded-full bg-rojo/10 px-3 py-1 text-sm font-semibold text-rojo">Suspendido</span>
                    @elseif ($mailbox->can_send)
                        <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">Recibe y envía</span>
                    @else
                        <span class="rounded-full bg-amarillo/25 px-3 py-1 text-sm font-semibold">Recibe · envío pendiente</span>
                    @endif
                </header>

                @php($subscription = $subscriptions->get('mailbox:'.$mailbox->id))
                @php($subscription = $subscription && ! $subscription->ended() ? $subscription : null)
                @php($state = $states->get($mailbox->id))
                @if ($state?->banned_at)
                    <div class="border-b border-stone-100 bg-rojo/5 p-4 text-sm sm:p-5">
                        <p class="font-semibold text-rojo">
                            Hemos cerrado este buzón porque la dirección incumple la <a href="{{ route('legal', 'uso-aceptable') }}" class="underline">política de uso aceptable</a>.
                            Si crees que es un error, o quieres una copia de tu correo, escríbenos a {{ config('mail.support_address') }}.
                        </p>
                    </div>
                @elseif ($state?->unpaid_since)
                    <div class="border-b border-stone-100 bg-rojo/5 p-4 text-sm sm:p-5">
                        <p class="font-semibold text-rojo">
                            @if ($mailbox->status === 'suspended')
                                Suspendido por falta de pago: sigue recibiendo correo, pero no puedes entrar ni enviar.
                            @else
                                No hemos podido cobrar el plan.
                            @endif
                            Si no se paga, el {{ $state->unpaid_since->copy()->addDays(config('lifecycle.unpaid.delete_after_days'))->timezone('Europe/Madrid')->format('d/m/Y') }} borraremos este buzón.
                        </p>
                        @if ($subscription)
                            <form method="POST" action="{{ route('account.billing') }}" class="mt-3">@csrf
                                <button class="rounded-xl bg-rojo px-4 py-2 font-semibold text-white hover:bg-rojo-oscuro">Actualizar la tarjeta y pagar</button>
                            </form>
                        @else
                            <a href="{{ route('account.plan', $mailbox->id) }}" class="mt-3 inline-block font-semibold text-rojo underline">Contratar un plan</a>
                        @endif
                    </div>
                @endif

                @if ($mailbox->isInternal())
                    <div class="border-b border-stone-100 p-4 text-sm sm:p-5">
                        <p class="flex flex-wrap items-center gap-2 font-semibold">
                            Cuenta interna
                            <span class="rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-semibold text-stone-700 ring-1 ring-stone-300">Sin plan</span>
                        </p>
                        <p class="text-stone-500">Buzón del servicio: sin plan, sin pagos y sin caducidad.</p>
                    </div>
                @else
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 p-4 text-sm sm:p-5">
                    <div class="min-w-0">
                        <p class="flex flex-wrap items-center gap-2 font-semibold">
                            Plan {{ $mailbox->plan?->name ?? '—' }}
                            @if ($subscription?->onGracePeriod())
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-900 ring-1 ring-amber-300">Cancelado</span>
                            @endif
                        </p>
                        <p class="text-stone-500">
                            @if ($subscription?->onGracePeriod())
                                Sigues con el plan {{ $mailbox->plan?->name }} hasta el {{ $subscription->ends_at->timezone('Europe/Madrid')->format('d/m/Y') }}
                                y después {{ app(\App\Services\MailboxBilling::class)->fitsFree($mailbox) ? 'pasa a gratis' : 'se suspende y, más adelante, se borra' }}.
                                Puedes deshacerlo en «Cambiar de plan».
                            @elseif ($subscription)
                                Se renueva solo. Puedes cambiarlo o cancelarlo cuando quieras.
                            @elseif ($mailbox->plan?->is_free)
                                Gratis, sin fecha de caducidad mientras lo uses.
                            @endif
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @unless ($state?->banned_at)
                            <a href="{{ route('account.plan', $mailbox->id) }}" class="rounded-xl px-4 py-2 font-semibold text-rojo ring-1 ring-rojo/40 hover:bg-rojo/5">Cambiar de plan</a>
                        @endunless
                        @if ($subscription)
                            <form method="POST" action="{{ route('account.billing') }}">@csrf
                                <button class="rounded-xl px-4 py-2 font-semibold ring-1 ring-stone-300 hover:bg-stone-50">Gestionar pago y facturas</button>
                            </form>
                        @endif
                    </div>
                </div>
                @endif

                @php($percent = $mailbox->usedPercent())
                <div class="border-b border-stone-100 p-4 sm:p-5">
                    <div class="flex items-baseline justify-between gap-3 text-sm">
                        <span class="font-semibold">Espacio usado</span>
                        <span class="text-stone-600">{{ \App\Support\Bytes::format($mailbox->usedBytes()) }} de {{ \App\Support\Bytes::format($mailbox->quota_bytes) }}</span>
                    </div>
                    @if ($percent !== null)
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-stone-100" role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Espacio usado">
                            <div class="h-full rounded-full {{ $percent >= 90 ? 'bg-rojo' : 'bg-amarillo' }}" style="width: {{ max($percent, 1) }}%"></div>
                        </div>
                        @if ($percent >= 90)
                            <p class="mt-2 text-sm font-semibold text-rojo">Casi no te queda espacio: cuando se llene, dejarás de recibir correo. Borra correos grandes o vacía la papelera.</p>
                        @endif
                    @endif
                </div>

                @if ($mailbox->status === 'active')
                    {{-- Sin dispositivos, configurar uno es tan importante como abrir el correo: van los dos igual de grandes, configurar primero --}}
                    <div @class(['p-4 sm:p-5', 'border-b border-stone-100' => $mailbox->appPasswords->isNotEmpty()])>
                        @if ($mailbox->appPasswords->isEmpty())
                            <a href="{{ route('setup', $mailbox->id) }}" class="mb-3 flex items-center gap-3 rounded-2xl bg-rojo px-5 py-3 text-white ring-2 ring-rojo transition hover:bg-rojo-oscuro hover:ring-rojo-oscuro">
                                <x-icon.phone class="size-7 shrink-0" />
                                <span class="text-left">
                                    <span class="block text-lg font-bold leading-tight">Configura un dispositivo</span>
                                    <span class="block text-sm font-medium text-white/85">Recomendado: en tu móvil u ordenador, como Gmail o iCloud</span>
                                </span>
                            </a>
                        @endif
                        {{-- Con dispositivos es la acción principal (relleno); sin ellos, mismo tamaño pero en blanco, para distinguirlo del recomendado --}}
                        <a href="{{ route('account.webmail', $mailbox->id) }}" @class([
                            'flex items-center gap-3 rounded-2xl px-5 py-3 ring-2 ring-rojo transition',
                            'bg-rojo text-white hover:bg-rojo-oscuro hover:ring-rojo-oscuro' => $mailbox->appPasswords->isNotEmpty(),
                            'bg-white text-rojo hover:bg-rojo/5' => $mailbox->appPasswords->isEmpty(),
                        ])>
                            <x-icon.mail class="size-7 shrink-0" />
                            <span class="text-left">
                                <span class="block text-lg font-bold leading-tight">Abrir mi correo</span>
                                <span @class(['block text-sm font-medium', 'text-white/85' => $mailbox->appPasswords->isNotEmpty(), 'text-stone-600' => $mailbox->appPasswords->isEmpty()])>En el navegador web</span>
                            </span>
                        </a>
                        @if ($mailbox->appPasswords->isEmpty())
                            <p class="mt-2 text-sm text-stone-500">Todavía no has conectado ningún dispositivo. Cada móvil, ordenador o app de correo tiene su propia contraseña.</p>
                        @endif
                        @if ($webmailAt = $mailbox->lastLoginOf(0))
                            <p class="mt-2 text-sm text-stone-500">Último acceso al webmail: {{ $webmailAt->locale(app()->getLocale())->diffForHumans() }}</p>
                        @endif
                    </div>
                @endif

                {{-- Plegado: desde fuera solo se ve cuántos hay y el botón para añadir otro. Sin ninguno, el botón grande está arriba --}}
                @if ($mailbox->appPasswords->isNotEmpty())
                    <div class="text-sm" x-data="{ open: false }">
                        <div class="flex items-center justify-between gap-3 p-4 sm:px-5">
                            <h2 class="min-w-0 flex-1">
                                <button type="button" @click="open = ! open" :aria-expanded="open" aria-controls="devices-{{ $mailbox->id }}" class="flex w-full items-center gap-2 text-left font-bold">
                                    Dispositivos conectados
                                    <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs font-semibold text-stone-600">{{ $mailbox->appPasswords->count() }}</span>
                                    <svg class="size-5 shrink-0 text-stone-500 transition" :class="open && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                                </button>
                            </h2>
                            <a href="{{ route('setup', $mailbox->id) }}" class="shrink-0 rounded-xl px-3 py-1.5 font-semibold text-rojo ring-1 ring-rojo/40 hover:bg-rojo/5">+ Añadir</a>
                        </div>
                        <div id="devices-{{ $mailbox->id }}" x-show="open" x-cloak class="px-4 pb-4 sm:px-5 sm:pb-5">
                            <p class="text-stone-500">Cada móvil, ordenador o app de correo tiene su propia contraseña.</p>
                            <ul class="mt-2 divide-y divide-stone-100">
                                @foreach ($mailbox->appPasswords as $device)
                                    @php($usedAt = $mailbox->lastLoginOf($device->id))
                                    <li class="py-2 text-sm" x-data="{ editing: false }">
                                        <div class="flex items-center justify-between gap-3" x-show="! editing">
                                            <span class="min-w-0">
                                                <span class="block font-medium">{{ $device->name }}</span>
                                                <span class="text-stone-500">
                                                    desde el {{ $device->created_at->timezone('Europe/Madrid')->format('d/m/Y') }} ·
                                                    {{ $usedAt ? 'último uso '.$usedAt->locale(app()->getLocale())->diffForHumans() : 'todavía no se ha usado' }}
                                                </span>
                                            </span>
                                            <span class="flex shrink-0 gap-2">
                                                <button type="button" @click="editing = true; $nextTick(() => $refs.name.focus())" class="rounded-xl px-3 py-1.5 font-semibold ring-1 ring-stone-300 hover:bg-stone-50">Renombrar</button>
                                                <form method="POST" action="{{ route('account.devices.revoke', $device->id) }}"
                                                      data-confirm="¿Revocar «{{ $device->name }}»?" data-confirm-body="Ese dispositivo dejará de poder entrar en tu correo. Para volver a usarlo tendrás que configurarlo de nuevo." data-confirm-button="Revocar">
                                                    @csrf
                                                    <button class="rounded-xl px-3 py-1.5 font-semibold text-rojo ring-1 ring-rojo/30 hover:bg-rojo/5">Revocar</button>
                                                </form>
                                            </span>
                                        </div>
                                        <form method="POST" action="{{ route('account.devices.rename', $device->id) }}" class="flex gap-2" x-show="editing" x-cloak>
                                            @csrf
                                            <label class="sr-only" for="device-name-{{ $device->id }}">Nombre del dispositivo</label>
                                            <input id="device-name-{{ $device->id }}" name="name" x-ref="name" value="{{ $device->name }}" maxlength="64" required
                                                   class="min-w-0 flex-1 rounded-xl border-stone-300 px-3 py-1.5" @keydown.escape="editing = false">
                                            <button class="rounded-xl bg-rojo px-3 py-1.5 font-semibold text-white hover:bg-rojo-oscuro">Guardar</button>
                                            <button type="button" @click="editing = false" class="rounded-xl px-3 py-1.5 font-semibold ring-1 ring-stone-300">Cancelar</button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- Alias (D-029): otras direcciones que llegan a este buzón y desde las que puede enviar --}}
                @php($maxAliases = app(\App\Services\Aliases::class)->max($mailbox))
                <details class="group border-t border-stone-100 text-sm" @if ($errors->has('alias_'.$mailbox->id)) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-4 font-bold sm:px-5 [&::-webkit-details-marker]:hidden">
                        <span class="flex items-center gap-2">
                            Alias
                            @if ($maxAliases > 0 || $mailbox->aliases->isNotEmpty())
                                <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs font-semibold text-stone-600">{{ $mailbox->aliases->count() }} de {{ $maxAliases }}</span>
                            @endif
                        </span>
                        <svg class="size-5 text-stone-500 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                    </summary>
                    <div class="px-4 pb-4 sm:px-5 sm:pb-5">
                        @if ($maxAliases === 0 && $mailbox->aliases->isEmpty())
                            <p class="text-stone-600">Con un alias tienes otras direcciones, como <span class="font-medium">{{ 'compras@'.$mailbox->domain->name }}</span>, que llegan a este buzón y desde las que puedes enviar. Van con los planes de pago.</p>
                            <a href="{{ route('account.plan', $mailbox->id) }}" class="mt-3 inline-block font-semibold text-rojo underline">Ver planes</a>
                        @else
                            <p class="text-stone-500">Otras direcciones que llegan a este buzón. En el webmail ya puedes enviar desde ellas: elige la dirección en «De». En tu app de correo, añádelas como identidad.</p>
                            @if ($mailbox->aliases->isNotEmpty())
                                <ul class="mt-2 divide-y divide-stone-100">
                                    @foreach ($mailbox->aliases as $alias)
                                        <li class="flex items-center justify-between gap-3 py-2">
                                            <span class="min-w-0 break-all font-medium" data-ph-mask>{{ $alias->source }}</span>
                                            <form method="POST" action="{{ route('account.aliases.destroy', $alias->id) }}"
                                                  data-confirm="¿Borrar {{ $alias->source }}?" data-confirm-body="Dejará de recibir correo y no podrás enviar desde él. Por seguridad, nadie podrá usar esa dirección durante 90 días." data-confirm-button="Borrar">
                                                @csrf
                                                <button class="shrink-0 rounded-xl px-3 py-1.5 font-semibold text-rojo ring-1 ring-rojo/30 hover:bg-rojo/5">Borrar</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            @if ($mailbox->status === 'active' && $mailbox->aliases->count() < $maxAliases)
                                <form method="POST" action="{{ route('account.aliases.store', $mailbox->id) }}" class="mt-3">
                                    @csrf
                                    <label for="alias-{{ $mailbox->id }}" class="font-medium">Nuevo alias</label>
                                    <div class="mt-1 flex flex-wrap items-center gap-2">
                                        <span class="flex min-w-0 flex-1 items-center rounded-xl ring-1 ring-stone-300 focus-within:ring-2 focus-within:ring-rojo">
                                            <input id="alias-{{ $mailbox->id }}" name="local_part" maxlength="64" required autocomplete="off" autocapitalize="none" spellcheck="false"
                                                   value="{{ $errors->has('alias_'.$mailbox->id) ? old('local_part') : '' }}" placeholder="compras" data-ph-mask
                                                   class="min-w-0 flex-1 rounded-l-xl border-0 bg-transparent px-3 py-1.5 focus:ring-0">
                                            <span class="shrink-0 pr-3 text-stone-500">{{ '@'.$mailbox->domain->name }}</span>
                                        </span>
                                        <button class="rounded-xl bg-rojo px-4 py-1.5 font-semibold text-white hover:bg-rojo-oscuro">Añadir</button>
                                    </div>
                                    <x-form-error :name="'alias_'.$mailbox->id" />
                                </form>
                            @elseif ($mailbox->aliases->count() >= $maxAliases)
                                <p class="mt-3 text-stone-500">Tienes los {{ $maxAliases }} alias de tu plan.
                                    @unless ($mailbox->isInternal())
                                        <a href="{{ route('account.plan', $mailbox->id) }}" class="font-semibold text-rojo underline">Pasa a un plan con más</a>
                                    @endunless
                                </p>
                            @endif
                        @endif
                        <p class="mt-3 rounded-xl bg-stone-50 p-3 text-stone-600">
                            <strong class="text-tinta">Truco, en todos los planes:</strong> añade <code class="font-semibold">+lo-que-quieras</code> a tu dirección y también te llega, sin crear nada. Por ejemplo, <span class="font-medium break-all" data-ph-mask>{{ $mailbox->local_part.'+compras@'.$mailbox->domain->name }}</span>. Sirve para registrarte en webs y saber quién comparte tu dirección; para enviar desde otra dirección, usa un alias.
                        </p>
                    </div>
                </details>

                @unless ($state?->banned_at)   {{-- cerrado: doveadm no puede sacar la copia; la piden a soporte --}}
                @php($export = $exports->get($mailbox->id))
                <details class="group border-t border-stone-100 text-sm" @if ($export?->isDownloadable() || $export?->status === 'pending') open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-4 font-bold sm:px-5 [&::-webkit-details-marker]:hidden">
                        Copia de tu correo
                        <svg class="size-5 text-stone-500 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                    </summary>
                    <div class="px-4 pb-4 sm:px-5 sm:pb-5">
                        @if ($export?->isDownloadable())
                            <p class="text-stone-500">Lista: {{ \App\Support\Bytes::format($export->size_bytes) }}, disponible hasta el {{ $export->expires_at->timezone('Europe/Madrid')->format('d/m/Y H:i') }}.</p>
                            <a href="{{ route('account.export.download', $export->id) }}" class="mt-3 inline-block rounded-xl bg-rojo px-4 py-2 font-semibold text-white hover:bg-rojo-oscuro">Descargar la copia (.zip)</a>
                        @elseif ($export?->status === 'pending')
                            <p class="text-stone-500">La estamos preparando. Te avisaremos por email en cuanto esté lista.</p>
                        @else
                            <p class="text-stone-500">
                                Todo tu correo en un .zip, con un archivo .mbox por carpeta, que puedes abrir con Thunderbird o Apple Mail.
                                @if ($export?->status === 'failed') <span class="font-semibold text-rojo">La última vez no se pudo preparar; vuelve a intentarlo.</span> @endif
                            </p>
                            <form method="POST" action="{{ route('account.export', $mailbox->id) }}" class="mt-3">
                                @csrf
                                <button class="rounded-xl px-4 py-2 font-semibold ring-1 ring-stone-300 hover:bg-stone-50">Preparar una copia</button>
                            </form>
                        @endif
                    </div>
                </details>
                @endunless
            </article>
        @endforeach

        @if ($mailboxes->isNotEmpty())
            <div class="mt-6 rounded-3xl border-2 border-dashed border-stone-300 p-4 text-center sm:p-5">
                <a href="{{ route('signup', ['nuevo' => 1]) }}" class="font-bold text-rojo underline">Añadir otro buzón</a>
                <p class="mt-1 text-sm text-stone-500">Cada buzón va con su propio plan.</p>
            </div>
        @endif

        <p class="mt-4 text-center text-sm text-stone-500">
            ¿Cómo configurarlo en cada app? <a href="{{ route('help.setup') }}" class="font-medium underline">Guías</a>. También puedes entrar al webmail en <a href="https://webmail.{{ $mailboxes->first()?->domain->name ?? 'unagrandeylibre.es' }}" class="font-medium underline">webmail.{{ $mailboxes->first()?->domain->name ?? 'unagrandeylibre.es' }}</a>
            con tu dirección y la contraseña de un dispositivo.
        </p>
        <p class="mt-6 text-center text-sm"><a href="{{ route('account.delete') }}" class="text-stone-500 underline hover:text-rojo">Borrar mi cuenta</a></p>
    </x-slot:after>
</x-signup-layout>
