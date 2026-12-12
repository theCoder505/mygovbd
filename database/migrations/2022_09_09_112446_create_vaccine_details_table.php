<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vaccine_details', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_no');
            $table->string('nid');
            $table->string('passport_no')->nullable();
            $table->string('nationality');
            $table->string('name');
            $table->string('dob');
            $table->string('url');
            $table->string('gender');
            $table->string('date_of_vaccine_1')->nullable();
            $table->string('name_of_vaccine_1')->nullable();
            $table->string('date_of_vaccine_2')->nullable();
            $table->string('name_of_vaccine_2')->nullable();
            $table->string('date_of_vaccine_3')->nullable();
            $table->string('name_of_vaccine_3')->nullable();
            $table->string('vaccination_center')->nullable();
            $table->string('vaccinated_by')->nullable();
//            $table->string('total_doses_given')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vaccine_details');
    }
};
