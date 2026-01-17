<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->increments('id');
            $table->string('date')->nullable();
            $table->unsignedInteger('patient_id')->nullable();
            $table->unsignedInteger('doctor_id')->nullable();
            $table->unsignedInteger('billing_id')->nullable();
            $table->enum('visit_category', ['new_visit', 'same_day_visit', 'follow_up_visit'])->nullable();
            $table->string('op_number')->nullable();
            $table->unsignedInteger('referred_by')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('CASCADE');
            // $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('CASCADE');
            // $table->foreign('referred_by')->references('id')->on('doctors')->onDelete('CASCADE');
            $table->foreign('billing_id')->references('id')->on('billings')->onDelete('CASCADE');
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
        Schema::dropIfExists('visits');
    }
}
