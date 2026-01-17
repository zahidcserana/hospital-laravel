<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCorporateDiscountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('corporate_discounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger( 'corporate_company_id')->nullable();
            $table->unsignedInteger( 'service_id')->nullable();
            $table->string('contact_person_name')->nullable();
            $table->string('company_name')->nullable();
            $table->string('contact_person_mobile')->nullable();
            $table->string('contact_person_email')->nullable();

            $table->double('discount_percent', 15, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');

            $table->timestamps();

            $table->softDeletes();

            $table->foreign('service_id')->references('id')->on('ipd_services')->onDelete('CASCADE');
            // $table->foreign('corporate_company_id')->references('id')->on('corporate_companies')->onDelete('CASCADE');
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
        Schema::dropIfExists('corporate_discounts');
    }
}
