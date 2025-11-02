<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestedAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requested_appointments', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('patient_phone'); 
            $table->integer('patient_age');
            $table->enum('patient_gender', ['Male', 'Female', 'Other']);
            $table->string('patient_email');
            $table->date('appointment_date');
            $table->foreignId('doctor_id')->constrained('doctoravailabilties')->onDelete('cascade');
            $table->string('shift');
            $table->decimal('amount', 8, 2);
            $table->string('room');
            $table->string('specialization');
            $table->string('slot');
            $table->text('description')->nullable();
            $table->string('status')->default('Pending');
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
        Schema::dropIfExists('requested_appointments');
    }
}
