<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('service_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('label');
            $table->string('field_key');
            $table->string('type'); // text, number, date, textarea, select, radio, checkbox, image, file
            $table->json('options')->nullable();
            $table->json('allowed_file_types')->nullable(); // ['image', 'pdf', 'word', 'xlsx']
            $table->string('placeholder')->nullable();
            $table->boolean('is_required')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['service_id', 'field_key']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('service_fields');
    }
};
