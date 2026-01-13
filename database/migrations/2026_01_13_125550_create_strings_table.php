<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('strings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // chave pra pegar o valor, exemplo 'contact.title'
            $table->text('value'); // texto a ser retornado
            $table->string('locale')->default('pt_BR'); // ptbr por padrão, pq é a unica linguagem suportada
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('strings');
    }
};
