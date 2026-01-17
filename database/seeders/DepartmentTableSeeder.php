<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentTableSeeder extends Seeder {

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        Department::create(['name'=> "Default", 'is_active'=> true, 'created_by' => 1, 'updated_by' => 1]);
    }
}
