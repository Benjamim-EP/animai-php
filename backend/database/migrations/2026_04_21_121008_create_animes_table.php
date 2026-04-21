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
        Schema::create('animes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo')->index();
            $table->string('tipo')->nullable();
            $table->string('episodios')->nullable();
            $table->text('descricao_anime')->nullable();
            $table->string('running_time')->nullable();
            $table->string('imagem')->nullable();
            $table->string('year')->nullable();
            $table->string('season')->nullable();
            $table->decimal('rating_valor', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animes');
    }
};
