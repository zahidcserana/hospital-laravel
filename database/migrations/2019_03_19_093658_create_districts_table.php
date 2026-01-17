<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDistrictsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('districts', function (Blueprint $table) {
            $table->increments('district_id');
            $table->unsignedInteger('division_id');
            $table->string('name');
            $table->string('bn_name')->nullable();
            $table->string('lang_key');
            $table->string('latitude_longitude');
            $table->string('website')->nullable();
            $table->boolean('is_active');
            $table->integer('ref_district_id');
            $table->integer('ref_division_id');
            $table->timestamps();

            $table->foreign('division_id')->references('division_id')->on('divisions')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('districts');
    }
}
