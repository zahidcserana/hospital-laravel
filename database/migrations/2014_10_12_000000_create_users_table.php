<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_name');
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('mobile_number_one')->nullable();
            $table->string('mobile_number_two')->nullable();
            $table->string('age')->nullable();
            $table->string('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->default('male');
            $table->unsignedInteger('branch_id')->nullable();
            $table->unsignedInteger('role_id');
            $table->unsignedInteger('department_id')->nullable();
            $table->unsignedInteger('designation_id')->nullable();
            $table->unsignedInteger('division_id')->nullable();
            $table->unsignedInteger('district_id')->nullable();
            $table->unsignedInteger('upazila_id')->nullable();
            $table->text('address_line_one')->nullable();
            $table->text('address_line_two')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('profile_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            // $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            // $table->foreign('role_id')->references('role_id')->on('roles')->onDelete('cascade');
            // $table->foreign('department_id')->references('id')->on('departments')->onDelete('CASCADE');
            // $table->foreign('designation_id')->references('id')->on('designations')->onDelete('CASCADE');
            // $table->foreign('division_id')->references('division_id')->on('divisions')->onDelete('CASCADE');
            // $table->foreign('district_id')->references('district_id')->on('districts')->onDelete('CASCADE');
            // $table->foreign('upazila_id')->references('upazila_id')->on('upazilas')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
