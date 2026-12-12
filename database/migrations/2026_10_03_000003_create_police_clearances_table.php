<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('police_clearances', function (Blueprint $table) {
            $table->id();
            $table->string('ref_no', 20)->unique();
            $table->string('certificate_id', 32)->unique();
            $table->string('certificate_type', 100);
            $table->string('title', 20);
            $table->string('relation', 20);
            $table->string('full_name');
            $table->string('father_name')->nullable();
            $table->string('village_area')->nullable();
            $table->string('post_office')->nullable();
            $table->string('post_code', 20)->nullable();
            $table->string('district')->nullable();
            $table->string('police_station')->nullable();
            $table->string('country')->default('Bangladesh');
            $table->string('pass_no', 50)->index();
            $table->date('issue_date')->nullable();
            $table->date('publish_date');
            $table->string('issued_at')->nullable();
            $table->string('status', 50)->default('Active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('police_clearances');
    }
};
