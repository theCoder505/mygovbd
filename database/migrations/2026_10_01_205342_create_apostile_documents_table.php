<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('apostile_documents', function (Blueprint $table) {
            $table->id();
            $table->string('front_page')->nullable();
            $table->string('back_page')->nullable();
            $table->date('date')->nullable();
            $table->foreignId('apostile_id')->constrained('apostilles')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apostile_documents');
    }
};
