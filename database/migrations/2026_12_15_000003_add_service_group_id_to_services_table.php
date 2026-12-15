<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('services', 'service_group_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->foreignId('service_group_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('service_groups')
                    ->nullOnDelete();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('services', 'service_group_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropConstrainedForeignId('service_group_id');
            });
        }
    }
};
