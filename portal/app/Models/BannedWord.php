<?php

namespace App\Models;

use App\Models\Concerns\OnPortalDatabase;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Palabra que no puede llevar ningún nombre de buzón ni alias (D-031). La busca App\Services\BannedWords:
 * - contains: en cualquier parte, también con puntos en medio o cifras por letras (h1t.ler).
 * - word: solo suelta, entre símbolos, cifras o extremos ("ss" en waffen.ss o ss88, no en vanessa).
 * - number: la cifra exacta ("88" en juan88, no en juan1988 ni en 688123456).
 * `exceptions`: textos que se permiten aunque contengan la palabra (ignazio para "nazi").
 */
class BannedWord extends Model
{
    use OnPortalDatabase;

    protected $guarded = ['id'];

    protected function word(): Attribute
    {
        return Attribute::make(set: fn (string $value) => preg_replace('/[^a-z0-9]/', '', mb_strtolower(Str::ascii($value))));
    }

    /** @return list<string> */
    public function exceptionList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', mb_strtolower((string) $this->exceptions)))));
    }
}
