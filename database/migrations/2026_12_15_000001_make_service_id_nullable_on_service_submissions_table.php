<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('service_submissions', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
        });

        DB::statement('ALTER TABLE service_submissions MODIFY service_id BIGINT UNSIGNED NULL');

        Schema::table('service_submissions', function (Blueprint $table) {
            $table->foreign('service_id')
                ->references('id')
                ->on('services')
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('service_submissions', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
        });

        DB::table('service_submissions')->whereNull('service_id')->delete();
        DB::statement('ALTER TABLE service_submissions MODIFY service_id BIGINT UNSIGNED NOT NULL');

        Schema::table('service_submissions', function (Blueprint $table) {
            $table->foreign('service_id')
                ->references('id')
                ->on('services')
                ->cascadeOnDelete();
        });
    }
};
