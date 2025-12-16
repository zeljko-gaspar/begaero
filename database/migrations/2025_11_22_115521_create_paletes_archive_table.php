<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paletes_archive', function (Blueprint $table) {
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paletes_archive');
    }
};
