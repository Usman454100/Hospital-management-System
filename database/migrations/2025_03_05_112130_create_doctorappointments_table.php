<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorappointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctorappointments', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('email');
            $table->string('phone');
            $table->string('address');
            $table->string('cnic');
            $table->integer('age');
            $table->foreignId('doctor_id')->constrained('doctoravailabilties')->onDelete('cascade');
            $table->string('shift');
            $table->string('slot');
            $table->decimal('fee', 8, 2);
            $table->string('payment_mode')->nullable();
            $table->string('payment_status')->default('pending'); // pending, paid
            $table->string('payment_proof')->nullable();
            $table->string('gender');
            $table->string('discount')->nullable();
            $table->string('type');
            $table->text('message')->nullable();
            $table->integer('token')->nullable(); // Token for appointments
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
        Schema::dropIfExists('doctorappointments');
    }
}
