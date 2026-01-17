<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('speciality_id')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->string('doctor_number')->nullable();
            $table->string('full_name')->nullable();
            $table->string('bmdc_no')->nullable();

            $table->boolean('is_outside_doctor')->default(false);
            $table->string('institute')->nullable();
            $table->string('chamber_address')->nullable();


            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('email')->nullable();
            $table->string('date_of_birth')->nullable();
            $table->string('age')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->enum('blood_group', ['a_positive', 'o_positive', 'b_positive', 'ab_positive', 'a_negative', 'o_negative', 'b_negative', 'ab_negative'])->nullable();
            $table->enum('marital_status', ['married', 'unmarried', 'divorced'])->nullable();
            $table->string('birth_country')->nullable();
            $table->string('country')->nullable();
            $table->string('nationality')->nullable();
            $table->unsignedInteger('division_id')->nullable();
            $table->unsignedInteger('district_id')->nullable();
            $table->unsignedInteger('upazila_id')->nullable();
            $table->string('postal_code')->nullable();
            $table->text('address')->nullable();;
            $table->string('nid')->nullable();
            $table->enum('religion', ['islam', 'hindu', 'christian', 'buddhist', 'other'])->nullable();
            $table->string('profile_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

            // $table->foreign('speciality_id')->references('id')->on('doctor_specialities')->onDelete('CASCADE');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('CASCADE');
            $table->foreign('division_id')->references('division_id')->on('divisions')->onDelete('CASCADE');
            $table->foreign('district_id')->references('district_id')->on('districts')->onDelete('CASCADE');
            $table->foreign('upazila_id')->references('upazila_id')->on('upazilas')->onDelete('CASCADE');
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
        Schema::dropIfExists('doctors');
    }
}
