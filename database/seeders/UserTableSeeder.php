<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserTableSeeder extends Seeder {

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        $this->_create(['user_name' => 'AnalyticalJ','full_name' => 'AnalyticalJ', 'email' => 'analyticalj@admin.com', 'password' => bcrypt('secret'), 'branch_id'=>'1', 'role_id' => '1','is_active'=>true, 'gender' => 'male']);
        $this->_create(['user_name' => 'Admin','full_name' => 'Mr. Admin', 'email' => 'admin@aj.com', 'password' => bcrypt('secret'), 'branch_id'=>'1', 'role_id' => '1','is_active'=>true, 'gender' => 'male']);
        $this->_create(['user_name' => 'Member','full_name' => 'Mr. Member', 'email' => 'member@aj.com', 'password' => bcrypt('secret'), 'branch_id'=>'1', 'role_id' => '2','is_active'=>true,'gender' => 'male']);
    }

    private function _create(array $data){
        return User::create($data);
    }

}
