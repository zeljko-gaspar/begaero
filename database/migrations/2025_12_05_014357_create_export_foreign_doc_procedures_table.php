<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('export_foreign_doc_procedures', function (Blueprint $table) {
            $table->id();
            $table->string('company_code'); // LH, OS, LX ...
            $table->text('label')->nullable();
            $table->text('manifest')->nullable();
            $table->text('gatepass')->nullable();
            $table->text('weight_statement')->nullable();
            $table->text('notoc')->nullable();
            $table->text('dokumentacija')->nullable();
            $table->text('tegovi')->nullable();
            $table->text('letovi')->nullable();
            $table->text('mejlovi')->nullable();
            $table->text('napomene')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_foreign_doc_procedures');
    }
};

