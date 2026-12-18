<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('services') && ! Schema::hasColumn('services', 'information')) {
            Schema::table('services', function (Blueprint $table) {
                $table->text('information')->nullable()->after('description');
            });
        }

        if (Schema::hasTable('service_fields') && ! Schema::hasColumn('service_fields', 'reference_image_path')) {
            Schema::table('service_fields', function (Blueprint $table) {
                $table->string('reference_image_path')->nullable()->after('placeholder');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('services') && Schema::hasColumn('services', 'information')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropColumn('information');
            });
        }

        if (Schema::hasTable('service_fields') && Schema::hasColumn('service_fields', 'reference_image_path')) {
            Schema::table('service_fields', function (Blueprint $table) {
                $table->dropColumn('reference_image_path');
            });
        }
    }
};
