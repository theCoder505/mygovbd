<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apostilles', function (Blueprint $table) {
            $table->string('certified_location')->nullable()->after('acting_in_capacity_of');
            $table->string('digitally_signed_by')->nullable()->after('ministry_signature_name');
        });
    }

    public function down(): void
    {
        Schema::table('apostilles', function (Blueprint $table) {
            $table->dropColumn(['certified_location', 'digitally_signed_by']);
        });
    }
};
