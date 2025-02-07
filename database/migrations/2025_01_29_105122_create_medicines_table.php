<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMedicinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('medicine_name');
            $table->string('medicine_code')->unique();
            $table->string('category');
            $table->text('description');
            $table->string('brand');
            $table->decimal('price', 8, 2);
            $table->decimal('purchase_price', 8, 2);
            $table->integer('stock_quantity');
            $table->date('expiration_date');
            $table->string('supplier_name');
            $table->string('dosage');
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
        Schema::dropIfExists('medicines');
    }
}
