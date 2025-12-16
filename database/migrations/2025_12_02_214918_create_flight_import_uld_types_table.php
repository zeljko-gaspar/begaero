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
        Schema::create('flight_import_uld_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flight_import_id')->constrained()->onDelete('cascade');
            $table->string('type');     // Bulk, PMC, AKA
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_import_uld_types');
    }
};
