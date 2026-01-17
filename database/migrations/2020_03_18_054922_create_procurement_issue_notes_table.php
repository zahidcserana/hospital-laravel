<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcurementIssueNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('procurement_issue_notes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('branch_id')->nullable();
            $table->unsignedInteger('store_id')->nullable();
            $table->unsignedInteger('requisition_id')->nullable();
            $table->string( 'requisition_number')->nullable();
            $table->string( 'issue_date')->nullable();
            $table->string( 'issue_number')->nullable();
            $table->string( 'work_order_number')->nullable();
            $table->text( 'remarks')->nullable();
            $table->string('status')->default(0);
            $table->boolean('has_local_purchase')->default(false);
            $table->boolean('is_partially_processed')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('CASCADE');
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('CASCADE');
            $table->foreign('requisition_id')->references('id')->on('procurement_requisitions')->onDelete('CASCADE');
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
        Schema::dropIfExists('procurement_issue_notes');
    }
}
