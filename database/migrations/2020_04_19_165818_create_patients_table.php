<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('branch_id')->nullable();
            $table->string('patient_number')->nullable();
            $table->string('full_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('email')->nullable();
            $table->string('date_of_birth')->nullable();
            $table->string('age')->nullable();

            $table->string('spouse_name')->nullable();
            $table->string('emg_cont_name')->nullable();
            $table->string('emg_cont_mobile', 20)->nullable();
            $table->string('emg_cont_email')->nullable();
            $table->string('emg_cont_relation', 50)->nullable();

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
            $table->string('occupation')->nullable();
            $table->string('referred')->nullable();
            $table->string('profile_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('CASCADE');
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
        Schema::dropIfExists('patients');
    }
}
