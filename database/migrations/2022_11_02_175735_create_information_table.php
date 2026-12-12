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
        Schema::create('information', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_no');
            $table->string('nid',30)->nullable();
            $table->string('birth_certificate',30)->nullable();
            $table->string('passport',40)->nullable();
            $table->string('nationality')->default('Bangladeshi');
            $table->string('name',50);
            $table->string('dob');
            $table->integer('gender_id');
            $table->string('date_of_dose1')->nullable();
            $table->integer('name_of_dose1')->nullable();
            $table->string('date_of_dose2')->nullable();
            $table->integer('name_of_dose2')->nullable();
            $table->string('date_of_dose3')->nullable();
            $table->integer('name_of_dose3')->nullable();
            $table->integer('hospital_id')->nullable();
            $table->integer('total_dose')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('information');
    }
};
