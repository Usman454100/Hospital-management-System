<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->enum("position", ["nurse", "doctor", "accountant", "pharmacist", "receptionist", "cleaner", "security", "other"]);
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
            //Payroll
            $table->decimal('basic_salary', 10, 2);
            $table->enum('contract_type', ['Permanent', 'Probation']);
            $table->integer('work_shift_hours');
            //Leaves Count
            $table->string('casual_leave');
            $table->string('annual_leave');
            $table->string('sick_leave');
            $table->string('maternity_leave');
            $table->string('paternity_leave');
            //Bank Account Details
            $table->string('account_title');
            $table->string('bank_account');
            $table->string('bank_name');
            $table->string('branch_code');
            $table->string('bank_branch');
            //Upload Files
            $table->string('resume_file');
            $table->string('resignation_letter');
            $table->string('joining_letter');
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
        Schema::dropIfExists('employees');
    }
}
