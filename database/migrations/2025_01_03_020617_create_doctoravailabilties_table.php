<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctoravailabiltiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctoravailabilties', function (Blueprint $table) {
            $table->id();
            $table->string('doctor_id');
            $table->integer('consultation_duration');
            $table->string('shift');
            $table->string('charge_type');
            $table->decimal('amount', 8, 2);
            $table->string('room_assignment')->nullable();
            $table->string('specializations')->nullable();
            $table->json('schedule')->nullable(); // Stores all day schedules in JSON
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
        Schema::dropIfExists('doctoravailabilties');
    }
}
