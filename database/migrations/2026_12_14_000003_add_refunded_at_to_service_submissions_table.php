<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('service_submissions', 'refunded_at')) {
            Schema::table('service_submissions', function (Blueprint $table) {
                $table->timestamp('refunded_at')->nullable()->after('reviewed_at');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('service_submissions', 'refunded_at')) {
            Schema::table('service_submissions', function (Blueprint $table) {
                $table->dropColumn('refunded_at');
            });
        }
    }
};
