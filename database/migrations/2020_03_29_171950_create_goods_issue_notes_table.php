<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGoodsIssueNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('goods_issue_notes', function (Blueprint $table) {
            $table->increments('id');
            $table->string( 'issue_date')->nullable();
            $table->string( 'issue_number')->nullable();
            $table->unsignedInteger('issued_by')->nullable();
            $table->unsignedInteger('requisition_id')->nullable();
            $table->string( 'requisition_number')->nullable();
            $table->unsignedInteger('department_id')->nullable();
            $table->unsignedInteger('branch_id')->nullable();
            $table->unsignedInteger('store_id')->nullable();
            $table->text( 'remarks')->nullable();
            $table->string('status')->default(0);
            $table->boolean('is_local_purchase')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('issued_by')->references('id')->on('users')->onDelete('CASCADE');
            $table->foreign('requisition_id')->references('id')->on('inter_department_requisitions')->onDelete('CASCADE');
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
        Schema::dropIfExists('goods_issue_notes');
    }
}
