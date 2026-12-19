# Roadmap del front-end

Cada fase deja algo que funciona en producción. Marca las casillas al terminar y mueve la etiqueta **EN CURSO** a la fase activa. Las referencias `D-NNN` están en [DECISIONS.md](DECISIONS.md); el detalle técnico, en [front/ARCHITECTURE.md](front/ARCHITECTURE.md).

Estado: **Fase 6 — EN CURSO** (desde el 2026-10-09: todo lo que queda es del dueño). **Fase 7 · Soporte por tickets — cerrada el 2026-10-14**. **Altas abiertas e indexación activada el 2026-10-09**, **Stripe en live (cobros reales) desde el 2026-10-15.** Fases 4 y 5 cerradas el 2026-10-09. Fase 0 cerrada el 2026-10-05; Fase 1, el 2026-10-06; Fases 2 y 3, el 2026-10-08.

**Todo lo que solo puede hacer el dueño está en la [Fase 6 · Pre-lanzamiento](#fase-6--pre-lanzamiento)**, la última antes de abrir altas: la hará cuando el código esté terminado, probado y ajustado con su feedback. Una IA que retome el proyecto no lo hace por él; como mucho, lo prepara y se lo recuerda.

## Decisiones tomadas

| # | Decisión | Fecha |
|---|---|---|
| D-001 | Stack: **Laravel 13 + Cashier (Stripe) + Filament**, para simplificar el despliegue. Se eligió la 13 frente a la 12 (que solo tiene parches de seguridad hasta 02/2027); la 13 pide PHP 8.3, el del servidor. | 2026-10-05 |
| D-002 | La web va en el **mismo VPS** que el correo, aislada (usuario, pool FPM y usuario de BD propios). Lo de separarla se estudiará en el futuro. | 2026-10-05 |
| D-003 | **Monorepo**: `portal/`, `server/` (configuración versionada del servidor **sin secretos**), `docs/`. | 2026-10-05 |
| D-004 | **PostHog Cloud EU** mientras sea gratis; el objetivo a largo plazo es autoalojarlo. | 2026-10-05 |
| D-005 | Reglas de nombre iniciales `a-z 0-9 . - _`, sin punto al principio/final ni `..`, reservados + ofensivos, **todo configurable desde el admin**. Nombres cortos con **sobrecoste periódico** por tramos (inicial: 1–2 y 3–4 caracteres; 5+ sin sobrecoste; importes en el admin), **solo con plan de pago**: siempre se paga más por ese nombre. Mínimo de longitud 1. Lista `reserved_names` con nombres premium (`hola@`, `madrid@`…) guardados para la futura tienda. | 2026-10-05 |
| D-006 | Gratis sin verificar: **recibe y lee, pero no envía**. De pago: todo activo desde que paga. | 2026-10-05 |
| D-007 | Si cambia el precio de un plan, los clientes existentes **conservan su precio**; las migraciones se hacen a mano y con aviso. | 2026-10-05 |
| D-008 | Bandera **oficial de España**, sin connotación política: el mensaje es "producto nacional / Made in Spain". La web es 100 % apolítica. Técnica: shader WebGL + imagen de respaldo. Sin escudo de momento (más minimalista; 2026-10-06). | 2026-10-05 |
| D-010 | Login único por **OAuth2**, con la web como proveedor de identidad. **Revisado el 2026-10-07 tras el spike:** en vez de Passport, un **proveedor propio mínimo** solo para nuestro Roundcube, porque el token tiene que pertenecer a un buzón (Roundcube y Dovecot entran como `buzón@dominio`) y Passport ata los tokens al usuario de la web. | 2026-10-05 |
| D-009 | Ciclo de vida (plazos configurables). Impago: suspensión el día 10 (sin acceso ni envío, sigue recibiendo), borrado del contenido el día 30 con aviso previo, nombre libre el día 90. Cancelación: activo hasta fin de periodo; después pasa a gratis si cabe en la cuota, si no, como un impago. Gratis inactiva: 6 meses sin entrar → aviso → +30 días: suspensión y borrado → +60 días: nombre libre. Borrado voluntario: inmediato, nombre libre a los 90 días. **Nunca** se entrega un nombre sin borrar antes el contenido y pasar la cuarentena. | 2026-10-05 |
| D-011 | En la web se entra con el **email de recuperación o con cualquiera de sus direcciones**. Para las apps de correo, **contraseñas de aplicación por dispositivo desde el principio**: el usuario solo recuerda la contraseña de la web. | 2026-10-05 |
| D-012 | El correo transaccional sale por el **propio Postfix** con `noreply@`. | 2026-10-05 |
| D-014 | **Un buzón gratis por usuario**; los demás, solo con plan de pago. Tiene que quedar claro en la pantalla de planes para que nadie se atasque sin saber por qué no puede elegir el gratis. | 2026-10-08 |
| D-015 | Copias de seguridad: **retención de ~1 mes para todos** (7 diarias + 4 semanales; antes, también 6 mensuales). El correo de una cuenta borrada desaparece de las copias en ese plazo; la política de privacidad lo dirá. Se acepta tener menos margen para recuperar un problema que se descubra tarde. | 2026-10-08 |
| D-016 | Stripe: **cuenta propia "Servicio Correo Minorista"** dentro del mismo login y de la misma empresa (Tibletech), separada de la de tibletech.com: claves, clientes, productos, webhooks y marca pública propios (`unagrandeylibre.es`). Tibletech es quien vende (no Managed Payments / merchant of record de Stripe). Las cifras se pueden juntar luego con una organización de Stripe. Pendiente del usuario: activar la cuenta (datos fiscales) antes de cobrar de verdad. | 2026-10-08 |
| D-017 | IVA: **21 % fijo, incluido en el precio** (un Tax Rate de Stripe `inclusive`), sin Stripe Tax. Si algún día se superan 10.000 €/año de ventas a consumidores de otros países de la UE, pasar a Stripe Tax (OSS). | 2026-10-08 |
| D-013 | **Actualizar ya el servidor a Ubuntu 24.04** (`do-release-upgrade` en el mismo servidor), con lo que llegan Roundcube 1.6 y PHP 8.3 de serie. Se hace antes de construir nada, para empezar sobre una base sólida. | 2026-10-05 |
| D-018 | **Soporte por tickets** propio en la web (`/soporte`), sin herramientas externas. Las respuestas del usuario por email **entran solas en el ticket**: la web lee el buzón de soporte cada minuto y engancha los correos con `[#NNNN]` en el asunto (reabre el ticket si estaba cerrado). | 2026-10-14 |
| D-019 | Respuestas y autoconfirmaciones salen de un buzón propio **`soporte@unagrandeylibre.es`** mostrado como "Javier · Una Grande y Libre" (no de `javier@`): la web solo lee ese buzón, nunca el personal, y sirve igual si un día atiende más gente. | 2026-10-14 |
| D-020 | Adjuntos del ticket: **solo imágenes, hasta 3 y 8 MB en total**, dentro de los límites actuales de nginx/PHP (12 MB por petición). Para otros ficheros o más pesados, el formulario remite a `https://transfer.tibletech.com/`. | 2026-10-14 |
| D-022 | **Avisos a Telegram** (mismo bot y chat que `mail-monitor`): cada mensaje del cliente en soporte (no nuestras respuestas), y un **resumen diario a las 09:00** desde el último enviado: visitas, altas (gratis/de pago y €/mes), ingresos recurrentes, bajas e impagos, soporte, conversión y origen, correo enviado/recibido con top 3 (sin `soporte@`, `javier@` ni los de sistema), cuotas >90 % y >100 %, salud del correo (rechazos, rebotes, cola, fail2ban, copias), disco y CPU/RAM. | 2026-10-14 |
| D-023 | **Sin calentamiento formal del dominio** como requisito para lanzar publicidad: se quitan de la Fase 6 las semanas de uso con `javier@` y el criterio de salida de Postmaster Tools. Postmaster Tools y SNDS siguen dados de alta para vigilar la reputación. | 2026-10-14 |
| D-024 | Consultas de soporte: se guardan **2 años desde el último mensaje** y se borran con la cuenta (validado por la gestoría). | 2026-10-14 |
| D-025 | Recargo por nombre corto también en el tramo **5–7 caracteres (0,50 €/mes)**, además de 1–2 y 3–4 (amplía D-005, que dejaba 5+ sin recargo). Como todo nombre con recargo, solo va con plan de pago. | 2026-10-14 |
| D-026 | **Cancelar solo desde Mi cuenta** (quitado del portal de Stripe). Si el buzón no puede pasar a gratis, «Cancelar mi plan» avisa antes de que se pierde, con las fechas (fin, suspensión, borrado), y manda un email. «Cambiar de nombre y pasar a gratis», quizá después del lanzamiento. | 2026-10-14 |
| D-027 | **SendGrid como salida del correo a Microsoft** (hotmail, outlook, live, msn) mientras dure su bloqueo S3150 del rango de Hetzner; el resto sale por nuestro Postfix. Seguimiento de aperturas y clics desactivado. Se añade a la política de privacidad como encargado (EE. UU., Data Privacy Framework). | 2026-10-15 |
| D-028 | **Los correos nuevos a `soporte@` abren un ticket** (antes solo entraban las respuestas con `[#NNNN]`), con su autoconfirmación y aviso a Telegram; filtros contra respuestas automáticas, rebotes, listas, spam, remitentes del sistema y bucles (3 por remitente y hora). Los correos automáticos de la web dan `soporte@` como contacto en vez de `postmaster@`. | 2026-10-15 |
| D-029 | **Planes de lanzamiento:** Gratis lo justo (500 MB, 20 envíos al día, sin alias, webmail y apps), Básico el que se vende (1,99 €/mes o 19,90 €/año, 10 GB, 3 alias, destacado) y Pro de ancla (4,99 €/mes o 49,90 €/año, 50 GB, 10 alias; alias bajados el mismo día: son nombres libres del dominio y no se regalan). Pago anual con dos meses gratis, con un selector Mensual / Anual. Avisos por email al 80 % y al 100 % del espacio con el botón de subir de plan. Si el gratis convierte poco, quitarle las apps de correo (solo webmail). | 2026-10-15 |
| D-030 | **Anuncios en X.** Público: gente de derechas politizada (en la UE no se puede segmentar por opinión política: se tira de intereses, palabras clave y seguidores de cuentas afines). Primero contenido propio y colaboraciones con cuentas afines, y un anuncio de prueba en X Ads para ver si lo aceptan (que no lo traten como político) y cuánto cuesta un alta. Las altas y pagos se miden en PostHog por `utm_*` y se mandan a X por su Conversions API (desde el servidor, con consentimiento y solo si llegan con `twclid`). Meta y Google, solo si X se queda corto | 2026-10-16 |
| D-032 | **Sin plan gratis para las altas nuevas** (tras la prueba en X: ~1 % de pago y muchos nombres trolls). Lo sustituye el **Mini, 4,99 €/año** (solo anual; 500 MB, 20 envíos al día, sin alias, webmail y apps; tier `mini` con los límites del gratis), con tarjeta. Los buzones gratis que ya existían siguen igual. Al acabar un plan de pago, solo pasan a gratis los buzones creados antes del cierre (`lifecycle.free_closed_at`, 2026-10-20 20:00 UTC); los nuevos siguen el camino del impago. El sobrecoste de los nombres cortos se mantiene igual (×12 en los anuales) | 2026-10-20 |
| D-031 | **Nombres ofensivos o de odio:** diccionario de palabras prohibidas gestionado desde el admin (nazismo, supremacismo, odio, terrorismo, dictadores, insultos y cifras como 88 y 1488) que bloquea buzones y alias nuevos. Los buzones **gratis** que incumplen, aunque solo sean sospechosos, se banean (reversible: no se borra nada); los **de pago no se tocan**: antes se contacta con el cliente. El 88 también bloquea a quien lo use por su año de nacimiento: asumido. | 2026-12-19 |
| D-033 | **Precios estándar** (antes, ultrabaratos): Mini 19,90 €/año (1,66 €/mes), Básico 4,99 €/mes o 49,90 €/año, Pro 9,99 €/mes o 99,90 €/año. Sustituye los importes de D-029 y D-032. Los clientes de antes conservan su precio (D-007) y los recargos por nombre corto no cambian. | 2026-12-19 |
| D-021 | Abrir tickets **sin sesión: activado** de entrada (con Turnstile y límite por IP), con un interruptor en el admin para cerrarlo. | 2026-10-14 |

No hay decisiones abiertas ahora mismo ([DECISIONS.md](DECISIONS.md)).

---

## Fase 0 · Decisiones y cimientos

Objetivo: poder desplegar un "hola mundo" en `https://unagrandeylibre.es` con todo lo aburrido resuelto.

- [x] Documentar visión, arquitectura, decisiones y roadmap (`docs/`, `AGENTS.md`)
- [x] Cerrar todas las decisiones de partida (D-001 a D-013)
- [x] Limpiar restos de Sapphira (servicio `whatsapp-statics`, `nginx/conf.d/wordpress.inc`, preferencias apt de Node/N|Solid)
- [x] Actualizar a Ubuntu 24.04 (2026-10-05). Roundcube 1.6.6, PHP 8.3, Rspamd `noble`; detalles y trampas en el README
- [x] Prueba real después del upgrade: login en el webmail, envío a Gmail y respuesta desde Gmail
- [x] Carpeta `server/` con copias versionadas de la configuración (Postfix, Dovecot, Rspamd, nginx, Roundcube, fail2ban, iptables, scripts `mail-*`, timers). **Sin secretos**: `.gitignore` y lista de exclusiones (`des_key`, contraseñas de BD, `*.env`, `restic.pass`, claves DKIM/TLS, hashes); los valores sensibles se sustituyen por `__REDACTED__`. Revisar con `gitleaks` antes de cada commit (hook pre-commit). Script `server/pull-config.sh` que las actualiza desde el servidor.
- [x] Verificar que Dovecot acepta hashes bcrypt `$2y$` de PHP (`doveadm pw -t`): sí, coste 10 y 12, con prefijo `{BLF-CRYPT}`; también `{ARGON2ID}`
- [x] Pool FPM `portal` (PHP 8.3) y usuario de sistema `portal`
- [x] BD `portal` y usuario MariaDB `portal` con permisos mínimos sobre `mailserver` (comprobado: no puede borrar buzones, tocar dominios ni leer `roundcube`)
- [x] nginx + certificado propio de la web (`unagrandeylibre.es`), separado del del correo
- [x] Registros DNS de `www`, `autoconfig` y `autodiscover` (solo DNS, sin proxy), certificado ampliado, `www` → apex
- [x] Esqueleto Laravel 13 en `portal/`, despliegue (`portal/deploy.sh` → `portal-deploy` en el servidor), `.env` solo en el servidor
- [x] Añadir BD `portal` y `/var/www/portal/shared` al backup, y la web (certificado + `/up`) al `mail-monitor`
- [x] Worker de colas (`portal-queue.service`) y scheduler de Laravel (`portal-schedule.timer`, cada minuto); el deploy reinicia el worker y el monitor vigila ambos
- [x] Cuentas: Stripe (modo test, clave comprobada contra la API), PostHog EU (clave de proyecto `phc_`, la única que puede ir al navegador), Cloudflare Turnstile. Claves solo en `/var/www/portal/shared/.env`; qué es cada una en `portal/.env.example`. Tras editar el `.env`: `sudo -u portal php8.3 artisan optimize` en `current`

## Fase 1 · Landing + planes desde BD

Objetivo: la página pública, medida, lista para recibir tráfico (aunque el alta aún no esté).

### Calentamiento del dominio (empieza ya, en paralelo)

Con SPF, DKIM y DMARC en PASS y un 10/10 en mail-tester, Gmail seguía mandando los correos a spam el 2026-10-05: el dominio y la IP no tienen reputación todavía. **No se lanza publicidad ni se abren altas hasta que Gmail entregue en la bandeja de entrada**: si los primeros usuarios ven sus correos en spam, se van.

- [x] Alta en **Google Postmaster Tools** (dominio `unagrandeylibre.es`) y **Microsoft SNDS** (IP `128.140.5.221`); revisar la reputación cada semana
- [x] Buzón real para el calentamiento: **`javier@unagrandeylibre.es`**, creado con el propio alta (2026-10-07). `postmaster@` y `abuse@` redirigidos a él (reciben los informes DMARC)
- [x] `postmaster@` y `abuse@` operativos (alias de `javier@` desde el 2026-10-07; antes de `test@`)
- El calentamiento en sí (semanas de uso real con `javier@` y su criterio de salida) se quitó del plan el 2026-10-14 (D-023)

- [x] Migraciones: `plans`, `plan_offers`, `reserved_names`, `name_rules`, `name_price_tiers`; columnas `public_signup` y `sort_order` en `mailserver.domains` (`server/sql/2026-10-06-domains-public-signup.sql`, aplicada como root)
- [x] Admin Filament 5 en `/admin` (2FA obligatoria; solo `is_admin`): planes (gratis/pago, activación absoluta o programada, destacado, orden), ofertas programables, dominios, nombres reservados, reglas de nombre y tramos de precio por longitud. Alta del admin: `portal:make-admin`
- [x] Hero con la bandera de España ondeando (WebGL propio en `resources/js/flag.js`, fondo CSS de respaldo, pausa fuera de pantalla, `prefers-reduced-motion`), mensaje "producto nacional", e input `nombre @dominio` con comprobación en vivo y sugerencias
- [x] Escudo: **sin escudo por ahora** (decisión del usuario, estética minimalista). Si se quiere más adelante, basta con añadir `public/img/escudo-espana.svg`
- [x] Endpoint de disponibilidad `GET /api/availability?local=&domain=` (`App\Services\NameAvailability`): reglas configurables, reservados, buzones y alias, sobrecoste por longitud, sugerencias (incluida la versión sin tildes), 30/min y 500/día por IP
- [x] Sección de planes renderizada desde BD (precio con IVA, tachado si hay oferta, duración de la oferta, destacado; el plan gratis se desactiva si el nombre es corto)
- [x] Bloques informativos y FAQ (textos en `portal/config/landing.php`, **provisionales**) + footer con enlaces legales (páginas "en preparación" hasta la Fase 5)
- [x] Banner de consentimiento (Aceptar/Rechazar con la misma relevancia; reabrible desde el footer) + PostHog solo tras aceptar, por `/ingest` (proxy nginx): autocaptura, páginas vistas, mapas de calor, grabaciones con campos y direcciones enmascarados, y eventos `name_checked`, `name_suggestion_used`, `name_chosen`, `plan_selected`
- [x] Captura de UTM y click IDs (`gclid`, `fbclid`, `msclkid`, `ttclid`…) y referrer externo en sesión, primer contacto (`CaptureAttribution`); se guardará con el alta en la Fase 2
- [x] SEO: metadatos, Open Graph con imagen propia (`public/img/og.png`), favicon e icono de iPhone, JSON-LD (`Organization`, `WebSite`, `Product`/`Offer` por plan con el precio de la BD, `FAQPage`), `sitemap.xml`, `robots.txt`, `llms.txt` (los dos últimos generados desde la BD)
- [x] Lighthouse móvil (producción, 2026-10-06): rendimiento 97–98, accesibilidad 100, buenas prácticas 100, SEO 66 **solo por el `noindex`** previo al lanzamiento (pasará a ~100 con `APP_INDEXABLE=true`). LCP 2,2 s, TBT 20–80 ms, CLS 0
- [x] Lighthouse móvil otra vez al máximo (producción, 2026-11-06, `f3661f0`; las dos portadas: rendimiento 100, accesibilidad 100, buenas prácticas 100, SEO 100, navegación agéntica 3/3; TBT 0–50 ms). Fuentes solo woff2 (se bajaban dos veces), bandera sin montar si no hay GPU (tarea de 640 ms), contraste de los textos, `ventanilla` responsive con hash y enlaces en `llms.txt`. **Medir en incógnito o en PageSpeed**: con las cookies aceptadas, el píxel de X (D-030) baja buenas prácticas a 77 por sus cookies de terceros

## Fase 2 · Alta gratuita de punta a punta (incluye cuenta mínima y login único)

Objetivo: alguien llega por un anuncio y sale con una cuenta completa: buzón, webmail sin volver a loguearse y el móvil configurado; y puede volver otro día a conectar más dispositivos. **No se abren altas hasta acabar esta fase.** (Decisión 2026-10-07: se traen aquí el login, un "Mi cuenta" mínimo y el login único, que estaban en la Fase 3; con contraseñas por dispositivo, sin ellos no habría forma de entrar al webmail ni de volver.)

### A · Cimientos en el servidor de correo
- [x] `mailserver.mailboxes`: columnas `user_id`, `plan_id`, `status` y `can_send`; `password_query` de Dovecot exige `status = 'active'` (suspendido = recibe pero no entra) — `server/sql/2026-10-07-mailboxes-portal-y-app-passwords.sql`
- [x] Contraseñas por dispositivo: tabla `mailserver.app_passwords` (selector de 6 caracteres + hash) + segundo `passdb` en Dovecot; probado en IMAP y SMTP, con revocadas, incorrectas y suspendidos
- [x] Bloqueo de envío hasta verificar el email de recuperación (`can_send`), en Postfix (`check_sasl_access`, 587 y 465)
- [x] Correo transaccional por el propio Postfix con `noreply@` (buzón con cuota de 100 MB, `tier=system`; recibe los rebotes), fuera del ratelimit de Rspamd (`whitelisted_user`); Laravel envía por SMTP 587 con DKIM. Contraseña solo en el `.env` del servidor

### B · El alta
- [x] Reserva temporal del nombre durante el alta (15 min, se renueva en cada paso; ligada a un token del alta en la sesión, no al id de sesión). Para otros, el nombre reservado sale como cogido
- [x] Paso 1: email de recuperación (con DNS válido, no desechable, no de nuestros dominios) + contraseña (mín. 10, comprobada contra filtraciones) + aceptar condiciones + Turnstile; 5 altas/hora y 20/día por IP
- [x] Verificación del email: un correo con código de 6 cifras y enlace firmado (sirve en otro dispositivo); 1 h de validez, 5 intentos por código, reenvío limitado
- [x] Paso 2: elección de plan (solo gratis; los de pago, "Muy pronto"); un nombre corto lo explica y ofrece cambiar de nombre
- [x] Provisión del buzón (`INSERT` en `mailserver.mailboxes` con `user_id`, `plan_id`, cuota, `tier`, `can_send=0` y contraseña interna aleatoria), volviendo a comprobar todo justo antes
- [x] Guardar con el usuario la atribución de campaña (`users.attribution`)
- [x] Puerta del alta: cerrada (`SIGNUP_OPEN=false`) salvo con `/alta?acceso=<SIGNUP_PREVIEW_TOKEN>` para probar en producción

### C · Cuenta mínima
- [x] Login en la web (`/entrar`, con el email de recuperación o cualquiera de sus direcciones; mismo error exista o no la cuenta; 5 intentos por cuenta e IP), recuperar contraseña (`/recuperar`, el enlace va siempre al email de recuperación; cierra las demás sesiones), cerrar sesión. Los admins no pueden entrar por aquí (saltarían su 2FA)
- [x] "Mi cuenta" mínimo (`/cuenta`): sus buzones y su estado, dispositivos conectados y "Conectar un dispositivo" (16 caracteres sin ambigüedades; se muestra una vez en la propia respuesta, sin pasar por la sesión; máx. 20 por buzón)
- [x] "Revocar" un dispositivo (traído de la Fase 3, 2026-10-07): Dovecot deja de aceptar su contraseña al momento; una conexión ya abierta (IMAP IDLE) puede durar hasta que el móvil reconecte (~30 min)

### D · Login único con el webmail
- [x] *Spike* de OAuth2: Roundcube 1.6.6 (opciones `oauth_*`, refresco de token, XOAUTH2 en IMAP y SMTP) y Dovecot 2.3.21 (`passdb oauth2` con introspección) lo soportan. Passport descartado (D-010 revisado)
- [x] Login único: "Abrir mi correo" entra al webmail sin contraseña. Proveedor OAuth2 propio en la web (`/oauth/authorize`, `/api/oauth/token|userinfo|introspect`), Roundcube con `oauth_*`, Dovecot con `passdb oauth2` (primero y solo para XOAUTH2/OAUTHBEARER) y PATH_INFO en el nginx del webmail. Probado en producción: web → webmail dentro de la bandeja; token válido entra en IMAP y SMTP, token falso no

### E · Clientes de correo
- [x] Pantalla "¡Listo!": "Abrir mi correo" (login único) y "Configura tu móvil" → "Configura un dispositivo" (`/cuenta/configurar/{buzón}`): se elige la app, se crea su contraseña y se muestran sus pasos
- [x] Perfil `.mobileconfig` para iPhone/iPad/Mac con la contraseña dentro (cifrado en caché 10 min, una descarga, solo su dueño; validado con `plutil`)
- [x] `autoconfig` (Thunderbird, apps de Android; en `autoconfig.` y en `/.well-known/autoconfig/`) y Autodiscover POX (Outlook), sin sesión; probados en producción
- [x] Registros SRV en Cloudflare (comprobados el 2026-10-08): `_imaps._tcp` 0 1 993, `_submissions._tcp` 0 1 465 y `_submission._tcp` 0 1 587, todos hacia `mail.unagrandeylibre.es`
- [x] Perfil de Apple firmado (2026-10-08) con el certificado de la web, al descargarlo, por `mail-provision sign-profile` (sudo solo para ese script). Si la firma falla, sale sin firmar
- [x] ~~Enviar la configuración a la ISPDB de Thunderbird~~ — descartado (2026-10-08): la ISPDB es para proveedores grandes que no publican su propio autoconfig, y prefieren que cada proveedor lo sirva él mismo, como ya hacemos
- [x] Guías públicas en `/ayuda/configurar` (iPhone/iPad, Mac, Android/Gmail, Outlook, Thunderbird, otra app), con los mismos pasos que ve el usuario al configurar
- [x] "Pídele ayuda a una IA" en los pasos manuales de "Configura un dispositivo" (2026-10-09; componente `x-ai-help`, `App\Support\MailClients\AiHelpPrompt`): botones con logo de ChatGPT, Claude, Gemini, DeepSeek, Le Chat (Mistral) y Perplexity que abren el chat con un prompt en español con la dirección y los servidores, **sin la contraseña** (se le explica a la IA que el usuario la copia de la web directamente en la app). En los que no admiten el texto en el enlace (Gemini, DeepSeek) se copia al portapapeles y se avisa de pegarlo. Logos de Simple Icons (CC0) en `resources/svg/ai/`; lista en `config/mail_clients.php` (`ai_helpers`). Evento `ai_help_clicked` (solo el asistente)

### F · Medición y lanzamiento
- [x] Evento de servidor `signup_completed` a PostHog al crearse el buzón (`App\Services\ServerAnalytics`, por la cola). Con consentimiento lleva el `distinct_id` del navegador (cierra el embudo del front) y la atribución completa; sin consentimiento, anónimo (id aleatorio, sin perfil, sin click IDs ni referrer completo). Nunca la dirección, el email ni la IP
- Abrir altas y el resto del lanzamiento: Fase 6

## Fase 3 · Área de cliente completa

- [x] Script privilegiado `mail-provision` (`server/bin/`, root; la web lo llama con sudo y solo a él): `sign-profile`, `kick`
- [x] "Mis buzones" en "Mi cuenta": plan, espacio usado (Dovecot `quota_clone` → `mailserver.quota_usage`; la cuota real sigue en maildir) y estado. Un buzón sin fila aún sale vacío hasta su primer cambio (correo nuevo o borrado)
- [x] Dispositivos: renombrar y "último uso" (Dovecot `last_login` → `mailserver.last_logins`, por id de contraseña de dispositivo; 0 = webmail), más "último acceso al webmail"
- [x] Al revocar, se cierran las conexiones abiertas del buzón (`mail-provision kick`, tras responder; no por la cola: el worker corre con `NoNewPrivileges`)
- [x] Añadir otro buzón (D-014): "Añadir otro buzón" en Mi cuenta → `/alta?nuevo=1` → nombre → plan. El gratis sale bloqueado con el motivo ("Tu cuenta ya tiene su buzón gratis…") y el servidor lo impide. Hasta la Fase 4 no se puede completar (los de pago están "Muy pronto")
- [x] "Añadir otro buzón" con plan de pago (Fase 4): el mismo alta de pago con Stripe Checkout; al volver, a Mi cuenta
- [x] Plugin de Roundcube `unagrandeylibre` (fuente en `server/roundcube/`): botón "Mi cuenta" en el menú; logo, nombre y enlace de ayuda en `config.inc.php`. Roundcube no tiene activado el plugin de cambio de contraseña (no hace falta desactivar nada)
- [x] Skin `unagrandeylibre` (Elastic con los colores de la web: rojo, amarillo, tinta y papel; claro y oscuro). En el login, el botón principal es "Iniciar sesión con unagrandeylibre.es" (login único). Fuente en `server/roundcube/skins/`, se compila y sube con `server/roundcube/build-skin.sh`
- [x] Cambiar el email de recuperación (pide la contraseña; código de 6 cifras al nuevo; aviso al anterior con la dirección medio oculta)
- [x] Borrar cuenta (D-009; `/cuenta/borrar`, con contraseña y casilla): buzones marcados como borrados (`status=deleted`, `active=0`, `deleted_at`), dispositivos y tokens revocados, correo borrado del disco al momento (`mail-provision delete-content`), usuario de la web borrado y aviso a su email. El nombre sigue ocupado 90 días; después lo libera el timer `mail-purge` (root, diario 05:15, `mail-provision purge-deleted`), que nunca libera un nombre si aún queda correo en disco
- [x] Copias de seguridad y borrado (D-015): retención de restic reducida a 7 diarias + 4 semanales (~1 mes); el correo de una cuenta borrada sale de las copias en ese plazo
- [x] Exportar el correo: "Descargar una copia" en Mi cuenta → la web deja `exports/requests/<id>.req` → `mail-export.path` (root) lanza `mail-provision process-exports` (`doveadm backup` a mbox + zip, un `.mbox` por carpeta con nombres en español) → `exports/files/<id>.zip`. El scheduler lo recoge cada minuto, avisa por email y la copia se puede descargar 48 h (solo su dueño). Una a la vez por buzón; también se borra al borrar la cuenta

## Fase 4 · Planes de pago (Stripe)

Todo en el **sandbox** de la cuenta "Servicio Correo Minorista" (D-016). Pasar a cobrar de verdad está en la Fase 6.

- [x] Laravel Cashier 16 (`User` es `Billable`; una suscripción por buzón: `type = mailbox:{id}`). Moneda EUR, locale `es_ES`
- [x] IVA del 21 % incluido (D-017): un Tax Rate `inclusive` que se crea solo y se aplica a todas las suscripciones (`User::taxRates()`)
- [x] Catálogo en Stripe desde el admin (`App\Services\StripeCatalog`): al guardar un plan, tramo u oferta se sincroniza (si Stripe falla, se guarda igual y avisa). Plan de pago → Product + Price `inclusive`; cambiar el precio crea un Price nuevo, archiva el viejo y los suscriptores lo conservan (D-007; tabla `plan_prices` para saber de qué plan es cada Price). Oferta → Coupon limitado al producto (si cambian sus condiciones, otro Coupon). Todo de golpe: `php artisan stripe:sync`
- [x] Sobrecoste de nombre corto como línea extra de la suscripción (Price mensual y anual por tramo; solo planes de pago)
- [x] Alta de pago con Stripe Checkout (`App\Services\PaidSignup`): buzón `pending` (ocupa el nombre; ni recibe ni entra) → Checkout (plan + sobrecoste + cupón, 30 min, en español) → al pagar, activo y con envío (D-006). Vuelve antes que el webhook: se confirma consultando la sesión. Cancelar o caducar: el buzón pendiente desaparece (`mail-provision delete-pending`) y el nombre se vuelve a reservar
- [x] Desistimiento: casilla obligatoria "quiero que empiece ya" (fecha guardada en `checkouts.immediate_start_consent_at`); las devoluciones, a mano desde Stripe
- [x] Webhook `POST /stripe/webhook` (firmado; creado en el sandbox con los eventos de `config/cashier.php` y el secreto escrito directamente en el `.env` del servidor) e idempotente (`stripe_events`)
- [x] Plan, impagos y fin de suscripción por webhook (`App\Services\MailboxBilling`): cambiar de plan ajusta plan, cuota y `tier` al momento; impago → aviso y `unpaid_since`; pagar → todo normal (y reactiva si estaba suspendido); fin del plan → a gratis si se puede (no tiene ya uno, cabe en la cuota y no es nombre corto); si no, camino del impago
- [x] Portal de cliente de Stripe ("Gestionar pago y facturas" en Mi cuenta): tarjeta, facturas y cancelar al final del periodo. **Sin cambio de plan** (desactivado en su configuración, que crea `stripe:sync`): los planes se gestionan solo desde Mi cuenta. Si un plan cambiara en Stripe por otra vía, el webhook `customer.subscription.updated` lo aplica igual
- [x] "Cambiar de plan" en todos los buzones, gratis y de pago (`/cuenta/plan/{buzón}`, `App\Services\PlanChange`): gratis → pago por Stripe Checkout (con la casilla de desistimiento); pago → pago al momento (subir cobra ya la diferencia prorrateada y, si el cobro falla, no cambia nada; bajar la deja como saldo); pago → gratis al final del periodo pagado, con "Deshacer" hasta entonces. Explica por qué no se puede pasar a gratis cuando no toca (D-014, nombre corto, espacio). Incluye el sobrecoste de nombre corto en el cambio
- [x] Mi cuenta más compacta: fila "Plan" en cada buzón (estado + "Cambiar de plan" + "Gestionar pago y facturas") y "Copia de tu correo" plegable (se abre sola si hay una copia en marcha o lista)
- [x] Ciclo de vida según D-009 (`App\Services\MailboxLifecycle`, cada día a las 04:45; plazos en `config/lifecycle.php`): impago → suspensión día 10 → aviso día 23 → borrado día 30 → nombre libre día 90 (`mailboxes.release_at`). El correo lo borra root esa misma noche (`mail-purge`), porque el scheduler no puede usar sudo
- [x] Política de inactividad de las cuentas gratis (D-009): 6 meses sin entrar → aviso → 30 días → borrado → nombre libre 60 días después. Cuenta como uso cualquier acceso IMAP o al webmail (`last_logins`)
- [x] Límites de envío por plan en Rspamd: la web sirve la lista de buzones de cada `tier` de pago (`/internal/rspamd/{tier}.map`, solo desde el servidor) y `ratelimit.conf` les aplica su cubo (gratis 20/h, Básico 100/h, Pro 300/h). Probado: el envío sigue funcionando
- [x] Evento de servidor `subscription_started` a PostHog (las conversiones a las plataformas de anuncios, en la Fase 5)
- [x] Vigilancia de los webhooks de Stripe (2026-10-09): `php artisan stripe:webhook-health` comprueba que el endpoint existe y está activo en Stripe y que no hay eventos de las últimas 24 h sin entregar; `mail-monitor` lo ejecuta cada 10 min y avisa por Telegram (y cuando se resuelve). Además, Stripe avisa por email si el endpoint falla varios días

## Fase 5 · Lo que falta de código antes de lanzar

- [x] Textos legales (borrador, 2026-10-09): aviso legal, privacidad, cookies, condiciones y uso aceptable en `/legal/…` (`resources/views/legal/`), con los datos de Tible Technologies, S.L. (de tibletech.com; la marca es el dominio) en `config/legal.php`. Adaptados a un servicio de correo para consumidores: desistimiento de 14 días, plazos de D-009, copias de ~1 mes (D-015), juzgados del domicilio del consumidor. No se publican el DNI del responsable ni datos de la gestoría. Llevan el aviso "Borrador pendiente de revisión" hasta que la asesoría los apruebe (`LEGAL_DRAFT=false`)
- [x] Infraestructura de pruebas A/B (2026-10-09, `App\Services\Experiments`): experimentos en el admin (Web → Pruebas A/B) con variantes, pesos y fechas; la variante se decide en el servidor (sin parpadeo; estable en la sesión) y puede cambiar cualquier texto de `config/landing.php`, o el código puede preguntar `variant('clave')`. Se mide en PostHog con consentimiento: `$feature/<clave>` en todos los eventos, también en `signup_completed` y `subscription_started` (`users.attribution.experiments`). Para probar: `?variante=clave:b`. Hay un ejemplo desactivado ("Ejemplo: título del hero")
- [x] Conversiones a Meta (Conversions API: `CompleteRegistration` y `Subscribe`) y Google Ads (`uploadClickConversions`) desde el servidor, al completarse el alta y el primer pago (`App\Services\AdConversions`, por la cola). Solo si el usuario aceptó las cookies al darse de alta y vino de un anuncio (fbclid / gclid, gbraid, wbraid); a Meta, el email cifrado con SHA-256. **Apagadas** hasta rellenar las claves (`config/ads.php`, Fase 6)
- [x] WebMCP (2026-10-09): `comprobar_disponibilidad`, `listar_planes`, `empezar_alta` (`resources/js/webmcp.js`), con `document.modelContext` y, si no, `navigator.modelContext` (el estándar es un borrador del W3C WebML CG de 2026 y cambió de sitio). API pública `GET /api/plans` y `llms.txt` ampliado
- [x] Verificación en dos pasos (TOTP, códigos de recuperación de un solo uso, código que no se puede reutilizar) y passkeys (`spatie/laravel-passkeys`, interfaz propia con `@simplewebauthn/browser`) en Mi cuenta → Seguridad; "Entrar con una passkey" en `/entrar`. Los admins siguen entrando solo por `/admin`. Cada cambio se avisa por email
- [x] Página de estado del servicio `/estado` (2026-10-09): `mail-monitor` escribe qué comprobaciones fallan en `/var/www/portal/shared/status.json` y la web lo traduce a componentes (recibir, enviar, apps, webmail, web, pagos) sin detalles técnicos; "sin datos recientes" si tiene más de 30 min. Enlazada en el pie. Al estar en el mismo servidor, si este cae, la página también
- [x] Confirmaciones propias (2026-10-09, `a0bcbb9`): `<dialog>` nativo con la estética de la web en lugar de `confirm()` del navegador (`resources/js/confirm.js`; en un formulario, `data-confirm="…"`)
- [x] Backups fuera del servidor (2026-10-09, `608de96`; probada la restauración desde el VPS): cada noche, tras la copia local, `mail-backup` hace `restic copy` al VPS de copias del dueño (`37.27.5.15`) y aplica la misma retención (D-015); los domingos comprueba 1/8 de los datos. Repositorio cifrado con la misma contraseña (el VPS no puede leerlo) en `/mnt/HC_Volume_35438240/unagrandeylibre/restic`, **separado** de las copias de clientes de ese VPS (fuera de `backup/`, que es lo único que tocan sus scripts y lo que sube a R2). Usuario `ugl-backup` solo SFTP, encerrado en esa carpeta, con una clave válida solo desde la IP del servidor de correo (`server/backup-vps/setup.sh`). `mail-monitor` avisa si la última copia externa tiene más de 36 h. Opción sencilla: si alguien es root en el servidor de correo podría borrarla también

## Fase 6 · Pre-lanzamiento

Lo que solo puede hacer el dueño. Lo hará al final, cuando el código esté terminado, lo haya probado todo y haya pasado su feedback con ajustes. El orden de los bloques es el recomendado; el último bloque abre altas.

### Probar y dar feedback
Probar la web entera (también en un iPhone, Thunderbird y Outlook) y pasar el feedback es continuo y lo lleva el dueño: no se apunta aquí como tarea (2026-10-14).
- [x] (2026-10-14, `eb477e1`…`beaaa12`) Feedback de Mi cuenta: cada buzón en su propia tarjeta con cabecera marcada (@ roja) y título "Tus N buzones"; en móvil la dirección parte por la @; dispositivos plegables (número + "Añadir"); sin dispositivos, "Configura un dispositivo" (recomendado) va arriba e igual de grande que "Abrir mi correo", los dos con icono y subtítulo
- [x] (2026-10-14, `ba6bcd7`) Textos legales: tres frases de condiciones y uso aceptable mostraban `@{{ $l['brand'] }}` en vez de la dirección (en Blade, `@{{` escribe las llaves tal cual). El test de legales ahora falla si aparece `{{`
- [x] (2026-10-14) Cancelar en Checkout (con `javier-checkout@`): pago anulado, sin suscripción, buzón provisional borrado y el nombre sigue reservado. Salió un fallo: al volver de Stripe, la pantalla de planes marcaba el gratis y, si fallaba la casilla de empezar ya, se quedaba en gratis con el aviso oculto. Ahora se vuelve con el mismo plan y un error mantiene el plan enviado (`old('plan')`)
- [x] (2026-10-14) Gmail (app del móvil) avisaba de "certificado no válido": rellena el servidor con `unagrandeylibre.es` y el certificado del correo solo tenía `mail.` y `webmail.`. Añadido el dominio a secas al certificado del correo (copia de `/etc/letsencrypt` antes)
- [x] (2026-10-14) Microsoft bloqueaba la IP `128.140.5.221` (rebote `550 5.7.1 … block list (S3150)`): no llegaba nada nuestro a hotmail/outlook/live. El dueño pidió quitarla en https://sender.office.com con `javier@` y Microsoft la sacó de la lista el mismo día
- [ ] Microsoft sigue rechazando con S3150 (22:09 del 2026-10-14, tras el desbloqueo): el bloqueo es del rango de red de Hetzner. **Dueño:** caso de soporte de Microsoft `01M4Y0WEKN1RZ145CFTRZFXSA8` (abierto desde `gandalfjavier@hotmail.es`). Comprobar con un reenvío del código de verificación de esa cuenta. Mientras tanto, el correo a Microsoft sale por SendGrid (D-027) y llega: ya no bloquea el lanzamiento. Cuando Microsoft lo quite, se puede volver a enviar directo (README → Salida por SendGrid)
- [ ] **Dueño:** confirmar en SendGrid que Open/Click Tracking están desactivados
- [x] (2026-10-15) Cuenta de SendGrid con el dominio verificado y la API key en el servidor (dueño)
- [x] (2026-10-15) Postfix: `transport_maps` (`/etc/postfix/transport_sendgrid`: hotmail, outlook, live .com/.es, msn, windowslive) → `[smtp.sendgrid.net]:587` con SASL y TLS `secure`. Sin cambio de SPF (SendGrid usa su subdominio `em…` autenticado). Copia de `main.cf` antes
- [x] (2026-10-15) Probado: el código de verificación a `gandalfjavier@hotmail.es` salió por `smtp.sendgrid.net` (`status=sent`) y llegó a la carpeta de spam de Hotmail; marcado como "No es spam" y cuenta verificada
- [ ] Política de privacidad: SendGrid (Twilio, EE. UU., DPF) como encargado para el correo a Microsoft; validar con la gestoría
- [x] (2026-10-14) "Cambiar de plan" marca de entrada el plan actual; el botón dice "Elige otro plan" y se activa al elegir otro
- [x] (2026-10-14) Subir de plan daba 500: Cashier manda `items[][tax_rates]` vacío y Stripe no lo admite con `pending_if_incomplete`. El IVA ya va en la suscripción (`default_tax_rates`), así que `App\Models\Subscription` lo quita; y un error de Stripe al cambiar de plan ya no da 500, sino un aviso sin cambiar nada
- [x] (2026-10-14) Subir de Básico a Pro (`javier-checkout@`): plan y 50 GB al momento, factura de 4,00 € (−0,99 de Básico sin usar con la oferta + 4,99 de Pro) con 0,69 € de IVA incluido, webhooks 200
- [x] (2026-10-14) Bajar de Pro a Básico: plan y 10 GB al momento, sin cobro; la diferencia (−4,99 + 0,99) queda para la próxima factura (14/11: −3,01 €, se paga 0 y sobra saldo). La oferta del 50 % del Básico se mantiene (cupón hasta el 14/01/2027)
- [x] (2026-10-14) Pasar a gratis y "Deshacer": la cancelación se programa al final del periodo y se anula (Stripe sin `cancel_at`, buzón en Básico), webhooks 200
- [x] (2026-10-14) Portal de Stripe ("Gestionar pago y facturas"): facturas, tarjeta y cancelar (al final del periodo; la web lo recibe por webhook). En Mi cuenta, una suscripción cancelada lleva la pastilla "Cancelado" y "Sigues con el plan X hasta el … y después pasa a gratis" (o "se suspende" si no cabe, `MailboxBilling::fitsFree`); antes decía "Cancelado: termina el …" y no se entendía. En el portal sale "Servicio Correo Minorista": se cambia con la información pública de la cuenta de Stripe (abajo)
- [x] (2026-10-14) Gratis → pago (`javier@` a Básico por Checkout): buzón en Básico al volver, factura de 1,49 € (1,99 + 0,50 de nombre corto de 5–7 caracteres − 50 % de la oferta sobre el Básico) con IVA. Ojo: `javier@` ya no puede volver a gratis (nombre corto); no cancelarlo, se decide al pasar a live
- [x] (2026-10-14) Aviso falso de `mail-monitor` "2 eventos sin entregar al webhook": comprobó Stripe 2 s después del pago, con los eventos aún entregándose. `stripe:webhook-health` ignora ahora los eventos de los últimos 15 minutos
- [x] (2026-10-14, D-026) Cancelar se quita del portal de Stripe y se hace en "Cambiar de plan": los buzones que no pueden pasar a gratis tienen «Cancelar mi plan» con confirmación (se pierde, con fechas), email `cancelled` con las fechas y el aviso "perderás este buzón" mientras se puede deshacer. Tras desplegar, `php artisan stripe:sync` para actualizar el portal en Stripe
- [x] (2026-10-15) `javier@` y `varela@` (del dueño) pasan a **cuenta interna** (`tier=system`, sin plan), como `soporte@` y `noreply@`: sin cobros, ciclo de vida ni "Cambiar de plan", 10 GB y el límite de envío del Pro. Sus suscripciones del sandbox, canceladas (la web ignora los webhooks de los internos). En Mi cuenta salen como "Cuenta interna · Sin plan"
- [x] Pagos en el sandbox de Stripe: alta de pago (2026-10-08, `varela@`), cancelar en Checkout, cambiar de plan, portal y gratis → pago (2026-10-14) Tarjeta de prueba `4242 4242 4242 4242`, cualquier fecha futura y CVC

### Contenido
- [x] Gmail web (2026-10-14): gmail.com en el ordenador ya no puede leer otras cuentas (Google lo quitó en enero de 2026). Explicado en la FAQ de la landing ("¿Puedo leerlo dentro de gmail.com?") y en una nota de la guía de Gmail (`setup/steps/android.blade.php`): en el ordenador, webmail, Outlook o Thunderbird
- [ ] Textos definitivos de la landing: hero, bloques informativos y FAQ (también cuentan para el SEO). Van en `portal/config/landing.php`. (2026-10-15) Secciones nuevas con tono neutro: "Así te verán" (bandeja de ejemplo con la dirección elegida) + alta en 3 pasos, "Pasarte es fácil" (reenvío desde Gmail y Outlook), contador "Ya somos N" (desde 100) y FAQ ampliada (gratis, alias, el +, anual, desistimiento). Falta: revisar el hero y los bloques con el dueño
- [x] Textos legales validados por la gestoría (2026-10-09); aviso de borrador quitado (`LEGAL_DRAFT=false`)

### Correo y reputación
- [x] (2026-10-14) Nombre visible "Javier · Una Grande y Libre" en la identidad de Roundcube de `javier@`. `test@` retirado (con copia restic antes): marcado como borrado, correo borrado con `mail-provision delete-content`, contraseñas de aplicación revocadas y su usuario de Roundcube quitado; el nombre queda en cuarentena 90 días
- Calentamiento del dominio y su criterio de salida: quitados del plan (D-023)

### Cobrar de verdad (Stripe)
- [x] (2026-10-15) Cuenta "Servicio Correo Minorista" activada; información pública: nombre comercial `unagrandeylibre.es`, descriptor `CORREO-UNAGRANDEYLIBRE`, soporte `soporte@unagrandeylibre.es` y `/soporte`, enlaces a privacidad y condiciones
- [x] (2026-10-15) Marca en la cuenta live (`acct_1UOL3pCWFy2ysxHN`): icono (la @ sobre la bandera) y colores `#AA151B`; recibos por email de pagos y devoluciones, en español. Sin logo alargado (no hay). La información pública (nombre `unagrandeylibre.es`, email de soporte, hoy `info@tibletech.com`) va con la activación
- [x] (2026-10-15) Gestoría: valen las facturas de Stripe (Tibletech ya factura con Stripe); no hace falta nada más
- [x] (2026-10-15, D-029) Planes antes de live: Gratis 500 MB y 20 envíos al día (cubo diario en Rspamd), alias 3/10, planes `basico-anual` (19,90 €) y `pro-anual` (49,90 €) con el selector Mensual / Anual en la portada, el alta y "Cambiar de plan", y avisos de espacio al 80 % y al 100 % (`QuotaWarnings`, cada hora)
- [x] (2026-10-15) Alias desde Mi cuenta: añadir y borrar, hasta `max_aliases` del plan (Básico 3, Pro 10, internos 50), mismas reglas que los nombres y sin nombres cortos con recargo. Se puede enviar desde ellos (Postfix `sender-login.cf` mira también los alias con dueño). Al borrarlos, o al borrar su buzón, quedan en cuarentena (`release_at`) y `mail-purge` los quita. Columnas nuevas en `mailserver.aliases` (`server/sql/2026-10-15-aliases-dueno-y-cuarentena.sql`)
- [x] (2026-10-15) **Dueño:** compra real de prueba (Básico, 0,99 € con la oferta), reembolsada desde Stripe y plan cancelado desde la web: webhooks en 200, suscripción cancelada a fin de periodo y aviso por email. El reembolso no cancela la suscripción (no escuchamos `charge.refunded`): hay que cancelar el plan aparte
- [x] (2026-10-15) **Dueño:** probar los alias (recibir y enviar desde uno en el webmail)
- [x] (2026-10-15) Identidades de los alias en el webmail, automáticas: el plugin `unagrandeylibre` de Roundcube crea una por alias activo y quita las de los alias borrados (al cargar el correo, al redactar y en Ajustes → Identidades). Solo toca las suyas (apuntadas en la preferencia `ugl_alias_identities`). El usuario `roundcube` de la BD lee `mailserver.aliases` y `mailserver.mailboxes` (copia previa en `/root/roundcube-identidades-2026-10-15-181813/`)
- [x] (2026-10-15) Al bajar de plan, los alias que no caben se quitan (los más nuevos) y quedan en cuarentena como al borrarlos (`Aliases::trimToPlan`, desde `MailboxBilling::applyPlan`): al pasar a gratis, todos. "Cambiar de plan" avisa en cada plan de cuántos se perderían, el mensaje tras el cambio y el email de paso a gratis dicen cuáles, y si la bajada llega por Stripe se avisa por email (`aliases_trimmed`)
- [x] (2026-10-15) **Stripe en live** con el script (copia en `/root/stripe-go-live-2026-10-15-180150/`). Revisado: los 4 precios (1,99 €/mes, 19,90 €/año, 4,99 €/mes, 49,90 €/año), los recargos de nombre corto (mensual y anual), la oferta −50 % 3 meses, el IVA 21 % incluido, el portal (sin cancelar ni cambiar de plan) y el webhook activo con 14 eventos, todo en `livemode`. Antes: `ssh -t root@128.140.5.221 stripe-go-live`. Pide las claves `pk_live_`/`sk_live_` sin enseñarlas y hace el resto: copia, limpieza del sandbox, `stripe:sync`, webhook de producción y su secreto. Ya no queda ningún buzón pagado en el sandbox (2026-10-15)

### Analítica y anuncios
- [x] (2026-10-15) PostHog: el proyecto estaba creado en la región de EE. UU. y la web manda a EU, así que no llegaba nada. Proyecto nuevo en `eu.posthog.com` y su clave en `POSTHOG_KEY` del `.env` del servidor (copia del `.env` antes)
- [x] (2026-10-15) PostHog: la captura automática de clics guardaba el texto de las sugerencias de nombre («javier-varela»). Los botones que muestran nombres o direcciones llevan `ph-no-capture` (y `data-ph-mask` para las grabaciones) y `before_send` quita cualquier texto con @ de los clics
- [x] (2026-10-15) PostHog (proyecto EU 307360): grabaciones activadas (sin logs de consola ni peticiones de red, mínimo 2 s), mapas de calor en las 3 URLs que permite el plan gratis (`/`, `/alta/*`, `/cuenta*`), `https://unagrandeylibre.es` autorizada, e insight «Embudo de alta» (portada → `name_checked` → `name_chosen` → `plan_selected` → `signup_completed`, ventana de 1 día) en el dashboard «Lanzamiento»
- [x] (2026-10-16) Decidido dónde anunciarse (D-030): X. Conversiones a X preparadas en la web (`AdConversions` + `SendAdConversion`, Conversions API con OAuth 1.0a; variables `X_*` de `config/ads.php`, vacías = apagado)
- [x] (2026-10-16) Cuenta de anuncios en X (`18ce55xv6zf`, cuenta de la marca @unagrandeyfree, Visa por defecto). (2026-10-19) Perfil completado (foto, cabecera, bio, web con `utm_medium=bio`) y 3 posts orgánicos, el de Hacienda fijado
- [x] (2026-10-20) Píxel de X `rhe58` con los eventos "Registro" (`tw-rhe58-rhmtd`) y "Compra" (`tw-rhe58-rhmte`), aceptada la oferta de 25 € de crédito (se abona al recibir el primer evento, plazo 60 días). En la web: `App\Services\AdPixel` deja los eventos en la sesión y `analytics.js` carga el píxel solo con consentimiento (cookie nueva `ugl_consent2`: a todos se les vuelve a preguntar). Banner, política de cookies y de privacidad actualizados (fecha 20/10/2026); **pendiente: que lo revise la gestoría**
- [ ] **Dueño:** acceso a la Ads API (developer.x.com: cuenta de desarrollador, app y solicitud de acceso a la Ads API) y token de acceso OAuth 1.0a de la cuenta de anuncios. Las claves se meten en el `.env` del servidor por consola (nunca por chat). Al activarlas, la IA añade X a la política de privacidad y al texto del banner de cookies
- [ ] Anuncio de prueba en X con la marca, el dominio y la bandera, enlazando con `?utm_source=x&utm_medium=paid&utm_campaign=…` (X añade el `twclid` solo). Ver si lo aceptan y el coste por alta en PostHog. (2026-10-17) Publicada la campaña "Correo @unagrandeylibre — Website traffic" (25 €/día, tope 25 €, clics, España, 18+, español, 20 palabras clave, parecidos a @EjercitoTierra/@Armada_esp/@CasaReal): viñetas de tebeo de alguien dando su correo a un funcionario, `utm_campaign=prueba` y `utm_content` por anuncio. Estuvo en "Halted" con la cuenta vacía; tras completar el perfil (2026-10-19) pasó a "In review". Pendiente: al aprobarse, apagar Registro civil, Registro del pueblo y "BORRAR · banco"; luego, coste por alta en PostHog. (2026-10-20) Gastados los 25 €: ~194 000 impresiones, 1920 clics (0,013 €/clic), 76 altas marcadas desde X (~0,33 €/alta), 1 de pago. Las mejores: «Ayuntamiento lápiz» y Correos. Las altas se pararon al acabar el presupuesto
- [x] (2026-10-20, D-032) Plan gratis cerrado a las altas: plan `mini-anual` (4,99 €/año) y `gratis` inactivo. Los planes sin gemelo mensual/anual salen siempre (portada, alta y «Cambiar de plan»); los buzones de antes siguen viendo «Gratis» si pueden pasar a él. Textos de la portada (paso 2 y preguntas) y condiciones del servicio (puntos 2, 3 y 5) actualizados; **pendiente: que la gestoría revise las condiciones**
- [x] (2026-10-21) Precios siempre al mes y selector Anual / Mensual en cada plan (arranca en el más barato) en la portada, el alta y «Cambiar de plan». Los anuncios anuncian el precio al mes (el Mini, 0,42 €/mes)
- [ ] Segunda ronda en X: 75 € (25 € del crédito del píxel + 50 € nuestros) con los anuncios que mejor fueron, ya con el Mini. Medir altas de pago y coste por cliente. (2026-10-20) Tope del grupo subido a 100 € (25 € ya gastados). Activos: Ayuntamiento lápiz (reactivado por decisión del dueño aunque dice «Elige el tuyo gratis»), Correos, Banco, Oficina de empleo y Hacienda (tebeo). Pendiente: sustituir el «lápiz» por una versión sin «gratis» (`utm_campaign=ronda2&utm_content=lapiz-mini`)

- [x] (2026-10-22) Página «Estadísticas» en el admin (`/admin/estadisticas`, últimos 7/30/90 días): visitas y orígenes, cuentas nuevas y conversión, buzones gratis y de pago, ingresos al mes, pagos sin terminar, registrados sin buzón, bajas; disco, correo guardado y cuota media, buzones en uso, enviados y recibidos (totales, por día y los que más). Visitas y correo los guarda cada hora `mail-stats` (root) en `stats_days` y `stats_mailbox_days`; relleno inicial con `--days 31`
### Moderación de nombres y precios nuevos (2026-12-19)
- [x] (2026-12-19, D-031) Diccionario de palabras prohibidas en el admin para buzones y alias, con variantes (cifras por letras, símbolos en medio, letras repetidas) y excepciones; comandos `names:scan` y `mailbox:ban`
- [x] (2026-12-19, D-031) Baneados 9 buzones gratis con nombres de odio u ofensivos, sin aviso por email (decisión del dueño). De pago no hay ninguno que contactar. Copia previa en `/root/baneos-precios-2026-12-19/`
- [x] (2026-12-19, D-033, `610a405`) Precios nuevos en la web y en Stripe live; las suscripciones de antes siguen con su Price. De paso, arreglado `StripeCatalog`: Stripe no deja archivar un Price mientras es el predeterminado, y cambiar un precio desde el admin se quedaba a medias (la web con el nuevo y el cobro con el viejo)
- [ ] `KickMailboxConnections` falla siempre en la cola: `portal-queue.service` lleva `NoNewPrivileges` y no puede usar `sudo`. Al desconectar un dispositivo, sus conexiones abiertas no se cortan (las nuevas sí se rechazan). `mailbox:ban` no depende de esto
- [ ] **Dueño:** revisar los anuncios de X: los que digan «0,42 €/mes» hay que pararlos o cambiarlos a 1,66 €/mes

### Abrir altas (hecho el 2026-10-09, `7326012`)
- [x] `SIGNUP_OPEN=true`, `APP_INDEXABLE=true` y sitemap con la ayuda, los textos legales y `/estado`. Se abrió antes de terminar el calentamiento: los amigos que prueban ayudan a calentar el dominio
- [x] Quitada de `AGENTS.md` (regla 4) y de la skill `mail-server-ops` la nota de "todavía no hay usuarios reales": **en producción con usuarios reales desde el 2026-10-09**

## Fase 7 · Soporte por tickets (cerrada el 2026-10-14)

Pedido el 2026-10-14. Decisiones D-018 a D-021. Cada parte se puede subir por separado.

### A · Formulario y tickets
- [x] (2026-10-14, `d5b22dc`) Tablas `support_tickets` (número `#NNNN`, usuario o email, asunto, estado abierto/cerrado), `support_messages` (hilo: del cliente o nuestro, origen web/email) y adjuntos en disco privado
- [x] Página `/soporte` (contacto y soporte son lo mismo): email si no hay sesión (con sesión, el de recuperación), asunto, descripción, hasta 3 imágenes (8 MB en total; JPG, PNG, WebP, HEIC) con el aviso de `transfer.tibletech.com` para lo demás, Turnstile y límite por IP
- [x] Interruptor "Tickets sin sesión" en el admin (activado de entrada); apagado, `/soporte` pide entrar
- [x] Autoconfirmación al cliente con `[#NNNN]` en el asunto
- [x] Botones de ayuda: icono arriba a la derecha (cabecera de la web y de Mi cuenta), enlace en el footer y botón flotante en la home al hacer scroll

### B · Admin
- [x] Recurso de Filament "Tickets": lista con estado y filtros, contador de abiertos en el menú, hilo con las imágenes
- [x] Responder desde el admin (sale de `soporte@` con `[#NNNN]` en el asunto), abrir y cerrar
- [x] Aviso de ticket nuevo a `javier@`

### C · Respuestas por email
- [x] (2026-10-14, desplegado `b66e816`) Buzón `soporte@` en el servidor (id 10, 1 GB) (`tier=system`, como `noreply@`) y un mailer propio en Laravel con sus credenciales (Postfix no deja enviar como otro: `reject_sender_login_mismatch`). Cambio en producción: con confirmación
- [x] (2026-10-14, `ecadc9d`) Lector IMAP cada minuto (`support:fetch`): los correos con `[#NNNN]` del cliente se añaden al hilo (sin la cita del correo anterior, con sus imágenes) y reabren el ticket; los demás se quedan en el buzón y se avisa a `javier@` con "Responder a" al remitente
- [x] Desplegado el 2026-10-14 (`b66e816`); `support:fetch` entra en `soporte@` por IMAP
- [x] (2026-10-14) Probado en producción de punta a punta con los tickets #0002 y #0003 (formulario → confirmación → respuesta desde el admin → respuesta del cliente por email). Hubo que arreglar tres cosas al estrenarlo (las tres en el README):
  - `storage/app` es de root y la web no podía crear `app/private` para las imágenes: 500 al adjuntar. Creada a mano
  - Los correos al cliente salían autenticados como `noreply@` y Postfix los rechazaba: Laravel pisa el mailer del Mailable al encolar (`c87cc04`)
  - `support:fetch` con `runInBackground` moría al terminar el scheduler oneshot y no entraban las respuestas (`03cb69b`)

### D · Privacidad
- [x] (2026-10-14) Borrador de los cambios en la política de privacidad (ya aplicado y borrado). Proponía guardar las consultas 2 años desde el último mensaje y borrarlas con la cuenta
- [x] (2026-10-14) **Dueño:** validado por la gestoría, con el plazo de 2 años (D-024)
- [x] (2026-10-14) Al borrar la cuenta se borran sus tickets con sus imágenes, también los que abrió sin sesión con su email de recuperación (`Support::deleteForUser`, desde `AccountDeletion`). Así se cumple lo que ya promete la política. La página de borrar cuenta lo avisa
- [x] (2026-10-14) Texto aplicado en `privacidad.blade.php` (fila de soporte, Turnstile y Cloudflare también en el formulario, plazo en el punto 3; fecha en `config/legal.php`) y tarea diaria `limpiar-soporte` (04:50) que borra las consultas caducadas con sus imágenes (`Support::deleteExpired`, `support.retention_months`)

### F · Correos nuevos a soporte@ (D-028)
- [x] (2026-10-15) Un correo a `soporte@` sin `[#NNNN]` abre un ticket (`SupportInbox::newTicket`, `Support::openFromEmail`); si el remitente es cliente, va a su cuenta. Dos interruptores independientes en el admin (Tickets): «Formulario sin sesión» (D-021) y «Email de desconocidos» (los clientes siempre pueden); los dos, activados de entrada. Los correos de la web («Si tienes dudas, escríbenos a…») dan `soporte@`

### E · Avisos a Telegram (D-022)
- [x] (2026-10-14) Aviso de cada ticket nuevo y de cada respuesta del cliente: número, asunto, quién, adjuntos y el mensaje recortado (`Support::telegramText`, por la cola)
- [x] (2026-10-14) Resumen diario: `report:daily-stats` (web) + `mail-daily-report` y su timer (servidor) + muestras de CPU/RAM en `mail-monitor`. Probado con `--dry-run` en producción
- [x] (2026-10-14) Resumen de prueba enviado y recibido (17:06); el primero de verdad, el 2026-10-15 a las 09:00
- [x] (2026-10-14) **Dueño:** comprobado que llega el aviso de Telegram al abrir un ticket o responder a uno por email
- [x] (2026-10-14, `e74c5b3`) Instalado en el servidor (script, timer a las 09:00 y `mail-monitor`), token del bot en el `.env` de la web y desplegado

## Después del lanzamiento

- [ ] Dashboard de embudo en PostHog; revisar mapas de calor y grabaciones de las primeras campañas
- [ ] Primeros A/B: texto del hero, orden/precio de planes, CTA. (2026-10-16) En marcha `hero-elige` (50/50): A «Consigue tu cuenta de correo» / B «Elige tu dirección de correo» con subtítulo «Escribe el nombre que quieras y te decimos al momento si está libre:». Se mira en PostHog por `$feature/hero-elige` cuando haya tráfico de campañas (unos cientos de visitas por variante). (2026-10-22) `hero-elige` se para y entra `home-c` (50/50): A la home de siempre / B la home C, rediseño oscuro con aspecto de producto (`resources/views/landing-c.blade.php`: maqueta del webmail con la dirección elegida, sección «Infraestructura», ayuda con IA; mismo comprobador de nombres, planes y enlaces al alta). Es una prueba de rediseño completo: dice cuál convierte mejor, no qué parte. En local se ve en `/home-c`; en producción, con `?variante=home-c:b`

## Futuro (sin fecha)

- [ ] Varios dominios en el alta (`domains.public_signup`), con su autoconfig, SRV y DKIM
- [ ] Store interna de nombres premium y/o dominios (`reserved_names.price_cents`)
- [ ] Dominios propios del cliente
- [ ] Reenvíos, respuesta automática y filtros (managesieve) desde el portal (los alias ya están, 2026-10-15)
- [ ] Separar la web a otro servidor
- [ ] Autoalojar PostHog cuando deje de ser gratis o haya máquina
- [ ] Programa de referidos
