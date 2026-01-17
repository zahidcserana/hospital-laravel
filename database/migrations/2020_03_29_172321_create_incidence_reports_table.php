<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncidenceReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incidence_reports', function (Blueprint $table) {
            $table->increments('id');
            $table->string( 'date_of_report')->nullable();
            $table->string( 'place')->nullable();
            $table->string( 'time')->nullable();
            $table->unsignedInteger('reporting_person');
            $table->string( 'report_type')->nullable();
            $table->longText( 'report_description')->nullable();
            $table->string( 'recommendation')->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();


            $table->foreign('reporting_person')->references('id')->on('users')->onDelete('CASCADE');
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
        Schema::dropIfExists('incidence_reports');
    }
}
