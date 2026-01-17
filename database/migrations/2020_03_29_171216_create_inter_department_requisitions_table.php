<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInterDepartmentRequisitionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inter_department_requisitions', function (Blueprint $table) {
            $table->increments('id');
            $table->string( 'requisition_number')->nullable();
            $table->string( 'requisition_date')->nullable();
            $table->unsignedInteger('requested_by');
            $table->unsignedInteger('department_id')->nullable();
            $table->unsignedInteger('branch_id')->nullable();
            $table->unsignedInteger('store_id')->nullable();
            $table->string( 'expected_delivery_date')->nullable();
            $table->text( 'remarks')->nullable();
            $table->boolean('admin_recommendation')->default(false);
            $table->boolean('facility_director_approval')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('requested_by')->references('id')->on('users')->onDelete('CASCADE');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('CASCADE');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('CASCADE');
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('CASCADE');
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
        Schema::dropIfExists('inter_department_requisitions');
    }
}
