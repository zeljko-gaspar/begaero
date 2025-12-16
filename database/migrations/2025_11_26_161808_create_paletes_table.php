<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tabela već postoji u bazi, zato je NE kreiramo ponovo
        if (!Schema::hasTable('paletes')) {
            Schema::create('paletes', function (Blueprint $table) {
                $table->id();
                $table->date('date')->nullable();
                $table->string('time', 10)->nullable();
                $table->enum('type', ['unos', 'razduzenje']);
                $table->string('spediter');
                $table->integer('quantity');
                $table->string('note')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Ovo neće uraditi ništa u produkciji,
        // ali omogućava migrate:fresh tokom razvoja
        Schema::dropIfExists('paletes');
    }
};
