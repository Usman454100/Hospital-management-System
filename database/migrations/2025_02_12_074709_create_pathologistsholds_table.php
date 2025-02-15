<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePathologistsholdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pathologistsholds', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('email')->nullable(); 
            $table->string('phone');
            $table->string('cnic')->nullable();
            $table->integer('age');
            $table->string('gender');
            $table->string('address');
            $table->dateTime('recive_date');
            $table->json('report');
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
        Schema::dropIfExists('pathologistsholds');
    }
}
