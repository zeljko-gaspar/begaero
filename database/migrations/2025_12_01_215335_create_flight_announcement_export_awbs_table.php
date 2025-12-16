<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flight_announcement_export_awbs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_announcement_export_id');
            $table->string('awb_prefix');
            $table->string('awb_suffix');
            $table->integer('quantity');
            $table->decimal('weight', 8, 2);
            $table->timestamps();

            // ručno postavljamo kraći naziv foreign key-a
            $table->foreign('flight_announcement_export_id', 'fk_awbs_flight_export')
                ->references('id')
                ->on('flight_announcement_exports')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flight_announcement_export_awbs');
    }
};

