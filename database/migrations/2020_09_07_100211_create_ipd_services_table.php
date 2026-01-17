<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpdServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ipd_services', function (Blueprint $table) {
            $table->increments('id');
            $table->string('service_code')->nullable();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->float('unit', 4, 2)->default(1);
            $table->float('charge', 8, 2)->default(0);
            $table->enum('service_status', ['fixed', 'open'])->nullable();
            $table->enum('package_type', ['single', 'package'])->nullable();
            $table->text('package_details')->nullable();
            $table->enum('product_type', ['service', 'product'])->nullable();
            $table->unsignedInteger('department_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('department_id')->references('id')->on('departments')->onDelete('CASCADE');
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
        Schema::dropIfExists('ipd_services');
    }
}
