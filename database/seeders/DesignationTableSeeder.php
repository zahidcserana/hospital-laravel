<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Designation;

class DesignationTableSeeder extends Seeder {

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        Designation::create(['name'=> "Default", 'is_active'=> true, 'created_by' => 1, 'updated_by' => 1]);
    }
}
