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
        Schema::create('ulds', function (Blueprint $table) {
            $table->string('id')->primary(); // koristimo uniqid()
            $table->string('company');
            $table->string('uldType');
            $table->string('uldCode');
            $table->enum('status', ['zadužen', 'razdužen'])->default('zadužen');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulds');
    }
};
