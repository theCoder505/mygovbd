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
        Schema::create('apostilles', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no')->nullable();
            $table->string('certificate_no')->unique();
            $table->date('certificate_date');
            $table->string('dsb_signature_name');
            $table->string('seal_or_stamp_location');
            $table->string('acting_in_capacity_of');
            $table->string('ministry_signature_name')->nullable();
            $table->string('ministry_signature_image')->nullable();
            $table->string('status')->default('Active');
            $table->boolean('is_generate_qr')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apostilles');
    }
};
