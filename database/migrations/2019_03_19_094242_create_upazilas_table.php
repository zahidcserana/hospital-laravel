<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUpazilasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('upazilas', function (Blueprint $table) {
            $table->increments('upazila_id');
            $table->unsignedInteger('district_id');
            $table->string('name');
            $table->string('bn_name')->nullable();
            $table->string('lang_key');
            $table->string('latitude_longitude');
            $table->boolean('is_active');
            $table->integer('ref_upazila_id');
            $table->integer('ref_district_id');
            $table->integer('ref_division_id');
            $table->timestamps();

            $table->foreign('district_id')->references('district_id')->on('districts')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('upazilas');
    }
}
