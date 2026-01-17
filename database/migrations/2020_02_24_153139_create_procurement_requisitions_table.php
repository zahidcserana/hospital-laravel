<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcurementRequisitionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('procurement_requisitions', function (Blueprint $table) {
            $table->increments('id');
            $table->string( 'requisition_number')->nullable();
            $table->string( 'requisition_date')->nullable();
            $table->text( 'remarks')->nullable();
            $table->boolean('store_manager_approval')->default(false);
            $table->boolean('facility_director_approval')->default(false);
            $table->boolean('procurement_executive_ho_approval')->default(false);
            $table->boolean('procurement_manager_ho_approval')->default(false);
            $table->boolean('is_active')->default(true);
            $table->enum('status', array('none', 'onhold', 'cancelled'))->default('none');
            $table->boolean('is_partially_processed')->default(false);
            $table->unsignedInteger('branch_id')->nullable();
            $table->unsignedInteger('store_id')->nullable();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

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
        Schema::dropIfExists('procurement_requisitions');
    }
}
