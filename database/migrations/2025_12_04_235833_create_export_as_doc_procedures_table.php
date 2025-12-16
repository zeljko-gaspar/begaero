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
        Schema::create('export_as_doc_procedures', function (Blueprint $table) {
            $table->id();
            $table->string('destination'); // label/ime destinacije
            $table->text('doc_prepare')->nullable();
            $table->text('binder')->nullable();
            $table->text('kos')->nullable();
            $table->text('customs')->nullable();
            $table->text('envelope')->nullable();
            $table->text('above_envelope')->nullable();
            $table->text('coordinator')->nullable();
            $table->text('pir')->nullable();
            $table->text('uld')->nullable();
            $table->text('flights')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('export_as_doc_procedures');
    }
};
