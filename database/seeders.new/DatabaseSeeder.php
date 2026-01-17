<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // DB::table('permissions')->truncate();
        // DB::table('resources')->truncate();
        // DB::table('branches')->truncate();
        // DB::table('doctors')->truncate();

        $this->call(UserTableSeeder::class);
        $this->call(RoleTableSeeder::class);
        $this->call(ResourceTableSeeder::class);
        $this->call(PermissionTableSeeder::class);
        $this->call(UserRoleTableSeeder::class);
        $this->call(DivisionTableSeeder::class);
        $this->call(DistrictTableSeeder::class);
        $this->call(UpazilaTableSeeder::class);
        $this->call(BranchTableSeeder::class);
        $this->call(DoctorTableSeeder::class);
        $this->call(DepartmentTableSeeder::class);
        $this->call(DesignationTableSeeder::class);
        $this->call(DoctorSpecialityTableSeeder::class);
    }
}
