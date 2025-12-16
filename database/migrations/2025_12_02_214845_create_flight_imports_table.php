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
        Schema::create('flight_imports', function (Blueprint $table) {
            $table->id();
            $table->string('flight_number');
            $table->string('arrival_time');
            $table->string('origin');
            $table->integer('total_awb')->nullable();
            $table->integer('total_pcs')->nullable();
            $table->decimal('total_weight', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_imports');
    }
};
