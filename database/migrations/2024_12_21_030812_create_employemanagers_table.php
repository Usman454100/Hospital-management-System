<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployemanagersTable extends Migration
{
    /** 
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employemanagers', function (Blueprint $table) {
        $table->id();
        $table->string('role');
        $table->string('department');
        $table->string('specialist');
        $table->string('first_name');
        $table->string('last_name');
        $table->string('father_name');
        $table->enum('gender', ['Male', 'Female', 'Other']);
        $table->enum('marital_status', ['Single', 'Married', 'Divorced']);
        $table->string('blood_group');
        $table->date('date_of_birth');
        $table->date('date_of_joining');
        $table->string('phone');
        $table->string('emergency_contact');
        $table->string('email')->unique();
        $table->string('photo')->nullable();
        $table->text('current_address');
        $table->string('qualification');
        $table->text('work_experience')->nullable();
        $table->string('specialization')->nullable();
        $table->text('note')->nullable();
        $table->string('cnic_no')->unique();
        $table->decimal('basic_salary', 10, 2);
        $table->enum('contract_type', ['Permanent', 'Probation']);
        $table->integer('work_shift_hours');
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
        Schema::dropIfExists('employemanagers');
    }
}
