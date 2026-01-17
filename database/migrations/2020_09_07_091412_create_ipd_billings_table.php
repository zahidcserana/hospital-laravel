<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdBillingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_billings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('date')->nullable();
            $table->text('remarks')->nullable();
            $table->string('billing_number')->nullable();
            $table->unsignedInteger( 'branch_id')->nullable();
            $table->unsignedInteger( 'patient_id')->nullable();
            $table->unsignedInteger( 'doctor_id')->nullable();
            $table->string('discount')->default(0);
            $table->boolean('is_paid')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('CASCADE');
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('CASCADE');
            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('CASCADE');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('CASCADE');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ipd_billings');
    }
}
