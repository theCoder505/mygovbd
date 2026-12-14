<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('services', 'sort_order')) {
            Schema::table('services', function (Blueprint $table) {
                $table->unsignedInteger('sort_order')->default(0)->after('is_active');
            });

            $services = DB::table('services')->orderBy('id')->get(['id']);
            foreach ($services as $index => $row) {
                DB::table('services')
                    ->where('id', $row->id)
                    ->update(['sort_order' => $index + 1]);
            }
        }
    }

    public function down()
    {
        if (Schema::hasColumn('services', 'sort_order')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropColumn('sort_order');
            });
        }
    }
};
