<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Diccionario de palabras que no puede llevar ningún nombre de buzón ni alias (D-031)
        Schema::create('banned_words', function (Blueprint $table) {
            $table->id();
            $table->string('word', 64)->unique();
            $table->enum('match', ['contains', 'word', 'number']);   // ver App\Models\BannedWord
            $table->string('exceptions')->nullable();                // separadas por comas
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('mailbox_states', function (Blueprint $table) {
            $table->timestamp('banned_at')->nullable();      // cerrado por incumplir el uso aceptable
            $table->string('ban_reason')->nullable();        // interno: no se enseña al usuario
        });
    }

    public function down(): void
    {
        Schema::table('mailbox_states', fn (Blueprint $table) => $table->dropColumn(['banned_at', 'ban_reason']));
        Schema::dropIfExists('banned_words');
    }
};
