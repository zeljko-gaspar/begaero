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
        Schema::create('flight_announcement_exports', function (Blueprint $table) {
            $table->id();
            $table->string('flight_number');
            $table->string('destination')->nullable();
            $table->time('time');
            $table->string('shipment_type');
            $table->json('shipment_category')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('completed')->default(false);
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_announcement_exports');
    }
};
