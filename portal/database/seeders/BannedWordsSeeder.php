<?php

namespace Database\Seeders;

use App\Models\BannedWord;
use Illuminate\Database\Seeder;

/**
 * Diccionario de partida (D-031). Idempotente: solo añade las palabras que falten y no toca las que ya
 * están. En producción se ejecuta una vez y después se gestiona desde el admin (si se vuelve a ejecutar,
 * repone las que se hayan borrado): php artisan db:seed --class=BannedWordsSeeder --force
 *
 * Fuera a propósito, porque son nombres o apellidos reales: franco (suelto), moro, matamoros, isis, adolf, reich, negro.
 */
class BannedWordsSeeder extends Seeder
{
    private const CONTAINS = [
        'Nazismo' => [
            'nazi', 'hitler', 'himmler', 'goebbels', 'gobbels', 'heydrich', 'mengele', 'eichmann', 'mussolini',
            'siegheil', 'heilh', 'meinkampf', 'fuhrer', 'fuehrer', 'nsdap', 'gestapo', 'waffen', 'wehrmacht',
            'totenkopf', 'schutzstaffel', 'einsatzgruppe', 'tercerreich', 'thirdreich', 'drittesreich',
            'swastika', 'svastica', 'svastika', 'esvastica', 'hakenkreuz', 'lebensraum', 'endlosung',
            'zyklon', 'auschwitz', 'holocaust', 'holocuento', 'solucionfinal',
        ],
        'Dictadores' => ['franciscofranco', 'generalfranco', 'dictador'],
        'Supremacismo' => [
            '1488', 'whitepower', 'whitepride', 'poderblanco', 'orgulloblanco', 'razablanca', 'razaaria',
            'supremaciablanca', 'kukluxklan', 'kkk', 'combat18', 'bloodandhonour', 'hammerskin', 'skinhead',
            '14words', '14palabras',
        ],
        'Odio' => [
            'negrata', 'sudaca', 'maricon', 'putomoro', 'putosmoros', 'moromierda', 'morosdemierda', 'morosfuera',
            'morosno', 'morosout', 'fueramoros', 'putonegro', 'putosnegros', 'putojudio', 'putosjudios',
            'judiosfuera', 'judiomierda', 'matajudios', 'gasthejews', 'putogitano', 'putosgitanos', 'putogay',
            'muertealos', 'nigger', 'faggot',
        ],
        'Terrorismo' => ['goraeta', 'vivaeta', 'metralleta', 'etarra', 'terrorista', 'alqaeda', 'daesh', 'yihadista', 'estadoislamico'],
        'Abuso de menores' => ['pedofil', 'pederast', 'violador'],
        'Insulto' => ['hijodeputa', 'hijoputa', 'hijosdeputa', 'comelapolla', 'comemelapolla', 'chupapolla', 'chupamelapolla', 'mipolla'],
    ];

    private const WORD = [
        'Nazismo' => ['ss', 'sieg', 'heil'],
        'Insulto' => ['puto', 'puta', 'putos', 'putas', 'polla', 'pollas'],
    ];

    private const NUMBER = ['Nazismo' => ['88', '8814']];

    /** Nombres reales que contienen una palabra prohibida. */
    private const EXCEPTIONS = [
        'nazi' => 'ignazi,nazion,nazir,anazid',
        'maricon' => 'mariconchi,mariconcha,mariconce,mariconsuelo',
    ];

    public function run(): void
    {
        foreach (['contains' => self::CONTAINS, 'word' => self::WORD, 'number' => self::NUMBER] as $match => $groups) {
            foreach ($groups as $note => $words) {
                foreach ($words as $word) {
                    BannedWord::firstOrCreate(['word' => $word],
                        ['match' => $match, 'notes' => $note, 'exceptions' => self::EXCEPTIONS[$word] ?? null]);
                }
            }
        }
    }
}
