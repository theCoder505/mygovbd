<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('service_groups', 'is_active')) {
            Schema::table('service_groups', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('sort_order');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('service_groups', 'is_active')) {
            Schema::table('service_groups', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }
};
