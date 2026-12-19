<?php

namespace App\Services;

use App\Models\BannedWord;
use Illuminate\Support\Collection;

/** Busca en un nombre las palabras prohibidas del diccionario (admin → Palabras prohibidas). */
class BannedWords
{
    private const LEET = ['0' => 'o', '1' => 'i', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't'];

    /** Las palabras más cortas no se buscan saltándose los símbolos: "ana.zidane" no lleva "nazi". */
    private const MIN_JOINED = 5;

    /** @var Collection<int, BannedWord>|null */
    private ?Collection $words = null;

    public function match(string $localPart): ?BannedWord
    {
        $this->words ??= BannedWord::all();
        $name = mb_strtolower($localPart);

        return $this->words->first(fn (BannedWord $word) => $word->word !== '' && $this->hits($name, $word));
    }

    private function hits(string $name, BannedWord $word): bool
    {
        return match ($word->match) {
            'number' => in_array($word->word, preg_split('/\D+/', $name), true),
            'word' => in_array($word->word, preg_split('/[^a-z]+/', $name), true),
            default => $this->contains($name, $word),
        };
    }

    private function contains(string $name, BannedWord $word): bool
    {
        $joined = preg_replace('/[^a-z0-9]/', '', $name);
        $texts = preg_split('/[^a-z0-9]+/', $name);
        if (strlen($word->word) >= self::MIN_JOINED || strlen($joined) === strlen($word->word)) {
            $texts[] = $joined;
        }

        foreach ($texts as $text) {
            $plain = strtr($text, self::LEET);
            // Tal cual, con las cifras como letras y sin letras repetidas (hittler)
            foreach ([$text, $plain, preg_replace('/(.)\1+/', '$1', $plain)] as $variant) {
                // La excepción se cambia por un separador para no juntar lo de los lados
                if (str_contains(str_replace($word->exceptionList(), ' ', $variant), $word->word)) {
                    return true;
                }
            }
        }

        return false;
    }
}
