<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Division;

class DivisionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Division::create( [
            'division_id'=>1,
            'name'=>'Barisal',
            'bn_name'=>'বরিশাল',
            'lang_key'=>'barisal',
            'latitude_longitude'=>'22.936970,90.454459',
            'is_active'=>1,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:27:07',
            'updated_at'=>'2018-03-19 07:27:07'
        ] );



        Division::create( [
            'division_id'=>2,
            'name'=>'Chittagong',
            'bn_name'=>'চট্টগ্রাম',
            'lang_key'=>'chittagong',
            'latitude_longitude'=>'23.9982242,91.9881527',
            'is_active'=>1,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:08',
            'updated_at'=>'2018-03-19 07:27:08'
        ] );



        Division::create( [
            'division_id'=>3,
            'name'=>'Dhaka',
            'bn_name'=>'ঢাকা',
            'lang_key'=>'dhaka',
            'latitude_longitude'=>'23.556690,90.562822',
            'is_active'=>1,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:08',
            'updated_at'=>'2018-03-19 07:27:08'
        ] );



        Division::create( [
            'division_id'=>4,
            'name'=>'Khulna',
            'bn_name'=>'খুলনা',
            'lang_key'=>'khulna',
            'latitude_longitude'=>'23.8087816,89.24671910000006',
            'is_active'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:08',
            'updated_at'=>'2018-03-19 07:27:08'
        ] );



        Division::create( [
            'division_id'=>5,
            'name'=>'Rajshahi',
            'bn_name'=>'রাজশাহী',
            'lang_key'=>'rajshahi',
            'latitude_longitude'=>'24.594163,89.239139',
            'is_active'=>1,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:27:08',
            'updated_at'=>'2018-03-19 07:27:08'
        ] );



        Division::create( [
            'division_id'=>6,
            'name'=>'Sylhet',
            'bn_name'=>'সিলেট',
            'lang_key'=>'sylhet',
            'latitude_longitude'=>'24.7049811,92.67606909999995',
            'is_active'=>1,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:27:08',
            'updated_at'=>'2018-03-19 07:27:08'
        ] );



        Division::create( [
            'division_id'=>7,
            'name'=>'Rangpur',
            'bn_name'=>'রংপুর',
            'lang_key'=>'rangpur',
            'latitude_longitude'=>'25.848339,89.941387',
            'is_active'=>1,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:27:08',
            'updated_at'=>'2018-03-19 07:27:08'
        ] );



        Division::create( [
            'division_id'=>8,
            'name'=>'Mymensingh',
            'bn_name'=>'ময়মনসিংহ',
            'lang_key'=>'mymensingh',
            'latitude_longitude'=>'25.71362,90.450237',
            'is_active'=>1,
            'ref_division_id'=>35,
            'created_at'=>'2018-03-19 07:27:08',
            'updated_at'=>'2018-03-19 07:27:08'
        ] );
    }
}
