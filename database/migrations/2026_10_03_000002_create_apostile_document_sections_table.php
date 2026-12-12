<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apostile_document_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apostile_document_id')->constrained('apostile_documents')->cascadeOnDelete();
            $table->string('section_type')->nullable();
            $table->string('dsb_sign_image')->nullable();
            $table->date('date')->nullable();
            $table->string('name')->nullable();
            $table->string('designation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apostile_document_sections');
    }
};
