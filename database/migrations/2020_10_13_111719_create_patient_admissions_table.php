<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientAdmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patient_admissions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('uid')->nullable();
            $table->unsignedInteger( 'patient_id')->nullable();
            $table->unsignedInteger( 'doctor_id')->nullable();
            $table->string('relative_name')->nullable();
            $table->string('relative_relation')->nullable();
            $table->string('relative_mobile')->nullable();
            $table->string('admitted_from')->nullable();
            $table->dateTime('admitted_datetime')->nullable();
            $table->dateTime('release_datetime')->nullable();
            $table->string('cabin_no')->nullable();
            $table->string('floor_no')->nullable();
            $table->string('admitted_for')->nullable();
            $table->string('remarks')->nullable();
            $table->enum('status', ['open', 'close'])->default('open');
            $table->unsignedInteger('created_by');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('CASCADE');
            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('CASCADE');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('CASCADE');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patient_admissions');
    }
}
