<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('service_groups')) {
            Schema::table('service_groups', function (Blueprint $table) {
                if (! Schema::hasColumn('service_groups', 'icon_class')) {
                    $table->string('icon_class', 100)->nullable()->default('fas fa-folder')->after('slug');
                }
                if (! Schema::hasColumn('service_groups', 'icon_path')) {
                    $table->string('icon_path')->nullable()->after('icon_class');
                }
            });

            DB::table('service_groups')
                ->whereNull('icon_class')
                ->update(['icon_class' => 'fas fa-folder']);
        }

        if (Schema::hasTable('services')) {
            Schema::table('services', function (Blueprint $table) {
                if (! Schema::hasColumn('services', 'icon_class')) {
                    $table->string('icon_class', 100)->nullable()->default('fa fa-layer-group')->after('icon_path');
                }
            });

            DB::table('services')
                ->whereNull('icon_class')
                ->update(['icon_class' => 'fa fa-layer-group']);
        }
    }

    public function down()
    {
        if (Schema::hasTable('service_groups')) {
            Schema::table('service_groups', function (Blueprint $table) {
                if (Schema::hasColumn('service_groups', 'icon_path')) {
                    $table->dropColumn('icon_path');
                }
                if (Schema::hasColumn('service_groups', 'icon_class')) {
                    $table->dropColumn('icon_class');
                }
            });
        }

        if (Schema::hasTable('services')) {
            Schema::table('services', function (Blueprint $table) {
                if (Schema::hasColumn('services', 'icon_class')) {
                    $table->dropColumn('icon_class');
                }
            });
        }
    }
};
