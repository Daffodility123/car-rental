<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('car_name');
            $table->string('brand');
            $table->decimal('price', 10, 2);
            $table->string('transmission');
            $table->enum('status', ['available', 'reserved', 'maintenance'])->default('available');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->integer('seats')->default(5);
            $table->string('fuel_type')->default('Gasoline');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cars');
    }
};
