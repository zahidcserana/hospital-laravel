<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorTableSeeder extends Seeder {

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        Doctor::create(['full_name'=> "Default", 'is_active'=> true, 'created_by' => 1, 'updated_by' => 1]);
    }
}
