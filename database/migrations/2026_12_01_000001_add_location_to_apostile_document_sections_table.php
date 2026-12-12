<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apostile_document_sections', function (Blueprint $table) {
            $table->string('location')->nullable()->after('designation');
        });
    }

    public function down(): void
    {
        Schema::table('apostile_document_sections', function (Blueprint $table) {
            $table->dropColumn('location');
        });
    }
};