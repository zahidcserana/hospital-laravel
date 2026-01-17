<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdBillingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_billing_items', function (Blueprint $table) {
            $table->increments('id');
            $table->string( 'date')->nullable();
            $table->string('billing_number')->nullable();
            $table->unsignedInteger( 'billing_id')->nullable();
            $table->unsignedInteger( 'patient_id')->nullable();
            $table->unsignedInteger( 'service_id')->nullable();
            $table->string('unit_price');
            $table->string('quantity');
            $table->string('subtotal')->default(0);
            $table->boolean('is_paid')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('billing_id')->references('id')->on('ipd_billings')->onDelete('CASCADE');
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('CASCADE');
            // $table->foreign('service_id')->references('id')->on('ipd_services')->onDelete('CASCADE');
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
        Schema::dropIfExists('ipd_billing_items');
    }
}
