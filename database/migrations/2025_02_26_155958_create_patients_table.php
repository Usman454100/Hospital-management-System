<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            //Patient Detailes
            $table->string('patient_name')->nullable();
            $table->string('email')->nullable(); 
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('cnic')->nullable();
            $table->integer('age')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            
            // Foreign Keys
            $table->foreignId('doctor_id')->nullable()->constrained('employees')->onDelete('cascade');
            $table->foreignId('block_id')->nullable()->constrained('blocks')->onDelete('cascade');
            
            // Admission Details
            $table->string("disease")->nullable();
            $table->dateTime("admit_date")->nullable();
            $table->unsignedSmallInteger('room_no')->nullable();
            $table->unsignedSmallInteger('bed_no')->nullable();
            $table->text("description")->nullable();
            $table->uuid('token')->unique();
        
            // Discharge Details
            $table->dateTime("discharge_date")->nullable();
            $table->enum('discharge_status', ['normal', 'death', 'referral'])->nullable();
            $table->text('home_treatment')->nullable();
            $table->text('other_notes')->nullable();
        
            // Death Fields
            $table->date('death_date')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('death_report')->nullable();
            $table->string('death_picture')->nullable();
        
            // Referral Fields
            $table->date('referral_date')->nullable();
            $table->string('referral_hospital')->nullable();
            $table->text('referral_reason')->nullable();
        
            // Metadata
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patients');
    }
}
