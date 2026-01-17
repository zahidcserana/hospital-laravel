<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Upazila;

class UpazilaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(){
        Upazila::create( [
            'upazila_id'=>1,
            'district_id'=>1,
            'name'=>'Amtali',
            'bn_name'=>'আমতলী',
            'lang_key'=>'amtali',
            'latitude_longitude'=>'22.149759,90.285118',
            'is_active'=>1,
            'ref_upazila_id'=>9,
            'ref_district_id'=>4,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:38',
            'updated_at'=>'2018-03-19 07:29:38'
        ] );



        Upazila::create( [
            'upazila_id'=>2,
            'district_id'=>1,
            'name'=>'Bamna',
            'bn_name'=>'বামনা',
            'lang_key'=>'bamna',
            'latitude_longitude'=>'22.283364,90.059038',
            'is_active'=>1,
            'ref_upazila_id'=>19,
            'ref_district_id'=>4,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:38',
            'updated_at'=>'2018-03-19 07:29:38'
        ] );



        Upazila::create( [
            'upazila_id'=>3,
            'district_id'=>1,
            'name'=>'Barguna Sadar',
            'bn_name'=>'বরগুনা সদর',
            'lang_key'=>'barguna_sadar',
            'latitude_longitude'=>'22.157553,90.117147',
            'is_active'=>1,
            'ref_upazila_id'=>28,
            'ref_district_id'=>4,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:38',
            'updated_at'=>'2018-03-19 07:29:38'
        ] );



        Upazila::create( [
            'upazila_id'=>4,
            'district_id'=>1,
            'name'=>'Betagi',
            'bn_name'=>'বেতাগি',
            'lang_key'=>'betagi',
            'latitude_longitude'=>'22.370885,90.153346',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>4,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:38',
            'updated_at'=>'2018-03-19 07:29:38'
        ] );



        Upazila::create( [
            'upazila_id'=>5,
            'district_id'=>1,
            'name'=>'Patharghata',
            'bn_name'=>'পাথরঘাটা',
            'lang_key'=>'patharghata',
            'latitude_longitude'=>'22.105691,89.958575',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>4,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:38',
            'updated_at'=>'2018-03-19 07:29:38'
        ] );



        Upazila::create( [
            'upazila_id'=>6,
            'district_id'=>2,
            'name'=>'Agailjhara',
            'bn_name'=>'আগাইলঝরা',
            'lang_key'=>'agailjhara',
            'latitude_longitude'=>'22.970314,90.147926',
            'is_active'=>1,
            'ref_upazila_id'=>2,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:38',
            'updated_at'=>'2018-03-19 07:29:38'
        ] );



        Upazila::create( [
            'upazila_id'=>7,
            'district_id'=>2,
            'name'=>'Babuganj',
            'bn_name'=>'বাবুগঞ্জ',
            'lang_key'=>'babuganj',
            'latitude_longitude'=>'22.829030,90.307015',
            'is_active'=>1,
            'ref_upazila_id'=>3,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:39',
            'updated_at'=>'2018-03-19 07:29:39'
        ] );



        Upazila::create( [
            'upazila_id'=>8,
            'district_id'=>2,
            'name'=>'Bakerganj',
            'bn_name'=>'বাকেরগঞ্জ',
            'lang_key'=>'bakerganj',
            'latitude_longitude'=>'22.557641,90.403263',
            'is_active'=>1,
            'ref_upazila_id'=>7,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:39',
            'updated_at'=>'2018-03-19 07:29:39'
        ] );



        Upazila::create( [
            'upazila_id'=>9,
            'district_id'=>2,
            'name'=>'Banari Para',
            'bn_name'=>'বানারী পাড়া',
            'lang_key'=>'banari_para',
            'latitude_longitude'=>'22.808104,90.128357',
            'is_active'=>1,
            'ref_upazila_id'=>10,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:39',
            'updated_at'=>'2018-03-19 07:29:39'
        ] );



        Upazila::create( [
            'upazila_id'=>10,
            'district_id'=>2,
            'name'=>'Gaurnadi',
            'bn_name'=>'গৌরনদী',
            'lang_key'=>'gaurnadi',
            'latitude_longitude'=>'22.935261,90.261394',
            'is_active'=>1,
            'ref_upazila_id'=>32,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:39',
            'updated_at'=>'2018-03-19 07:29:39'
        ] );



        Upazila::create( [
            'upazila_id'=>11,
            'district_id'=>2,
            'name'=>'Hizla',
            'bn_name'=>'হিজলা',
            'lang_key'=>'hizla',
            'latitude_longitude'=>'22.966174,90.526139',
            'is_active'=>1,
            'ref_upazila_id'=>36,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:39',
            'updated_at'=>'2018-03-19 07:29:39'
        ] );



        Upazila::create( [
            'upazila_id'=>12,
            'district_id'=>2,
            'name'=>'Barisal Sadar',
            'bn_name'=>'বরিশাল সদর',
            'lang_key'=>'barisal_sadar',
            'latitude_longitude'=>'22.721127,90.339658',
            'is_active'=>1,
            'ref_upazila_id'=>51,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:39',
            'updated_at'=>'2018-03-19 07:29:39'
        ] );



        Upazila::create( [
            'upazila_id'=>13,
            'district_id'=>2,
            'name'=>'Mehendiganj',
            'bn_name'=>'মেহেদিগঞ্জ ',
            'lang_key'=>'mehendiganj',
            'latitude_longitude'=>'22.833589,90.544696',
            'is_active'=>1,
            'ref_upazila_id'=>62,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:39',
            'updated_at'=>'2018-03-19 07:29:39'
        ] );



        Upazila::create( [
            'upazila_id'=>14,
            'district_id'=>2,
            'name'=>'Muladi',
            'bn_name'=>'মুলাদি',
            'lang_key'=>'muladi',
            'latitude_longitude'=>'22.967427,90.405592',
            'is_active'=>1,
            'ref_upazila_id'=>69,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:39',
            'updated_at'=>'2018-03-19 07:29:39'
        ] );



        Upazila::create( [
            'upazila_id'=>15,
            'district_id'=>2,
            'name'=>'Wazirpur',
            'bn_name'=>'ওয়াজিরপুর',
            'lang_key'=>'wazirpur',
            'latitude_longitude'=>'22.870257,90.189769',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:39',
            'updated_at'=>'2018-03-19 07:29:39'
        ] );



        Upazila::create( [
            'upazila_id'=>16,
            'district_id'=>3,
            'name'=>'Bhola Sadar',
            'bn_name'=>'ভোলা সদর',
            'lang_key'=>'bhola_sadar',
            'latitude_longitude'=>'22.672658,90.613592',
            'is_active'=>1,
            'ref_upazila_id'=>18,
            'ref_district_id'=>9,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:40',
            'updated_at'=>'2018-03-19 07:29:40'
        ] );



        Upazila::create( [
            'upazila_id'=>17,
            'district_id'=>3,
            'name'=>'Burhanuddin',
            'bn_name'=>'বুরহানউদ্দিন',
            'lang_key'=>'burhanuddin',
            'latitude_longitude'=>'22.497525,90.716235',
            'is_active'=>1,
            'ref_upazila_id'=>21,
            'ref_district_id'=>9,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:40',
            'updated_at'=>'2018-03-19 07:29:40'
        ] );



        Upazila::create( [
            'upazila_id'=>18,
            'district_id'=>3,
            'name'=>'Char Fasson',
            'bn_name'=>'চর ফ্যাশন',
            'lang_key'=>'char_fasson',
            'latitude_longitude'=>'22.176408,90.724448',
            'is_active'=>1,
            'ref_upazila_id'=>25,
            'ref_district_id'=>9,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:40',
            'updated_at'=>'2018-03-19 07:29:40'
        ] );



        Upazila::create( [
            'upazila_id'=>19,
            'district_id'=>3,
            'name'=>'Daulat Khan',
            'bn_name'=>'দৌলত খান',
            'lang_key'=>'daulat_khan',
            'latitude_longitude'=>'22.601970,90.699946',
            'is_active'=>1,
            'ref_upazila_id'=>29,
            'ref_district_id'=>9,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:40',
            'updated_at'=>'2018-03-19 07:29:40'
        ] );



        Upazila::create( [
            'upazila_id'=>20,
            'district_id'=>3,
            'name'=>'Lalmohan',
            'bn_name'=>'লালমোহন',
            'lang_key'=>'lalmohan',
            'latitude_longitude'=>'22.332006,90.745900',
            'is_active'=>1,
            'ref_upazila_id'=>54,
            'ref_district_id'=>9,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:40',
            'updated_at'=>'2018-03-19 07:29:40'
        ] );



        Upazila::create( [
            'upazila_id'=>21,
            'district_id'=>3,
            'name'=>'Manpura',
            'bn_name'=>'মনপুরা',
            'lang_key'=>'manpura',
            'latitude_longitude'=>'22.256112,90.972257',
            'is_active'=>1,
            'ref_upazila_id'=>65,
            'ref_district_id'=>9,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:40',
            'updated_at'=>'2018-03-19 07:29:40'
        ] );



        Upazila::create( [
            'upazila_id'=>22,
            'district_id'=>3,
            'name'=>'Tazumuddin',
            'bn_name'=>'তাজুমুদ্দিন',
            'lang_key'=>'tazumuddin',
            'latitude_longitude'=>'22.410438,90.834904',
            'is_active'=>1,
            'ref_upazila_id'=>91,
            'ref_district_id'=>9,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:40',
            'updated_at'=>'2018-03-19 07:29:40'
        ] );



        Upazila::create( [
            'upazila_id'=>23,
            'district_id'=>4,
            'name'=>'Jhalokati Sadar',
            'bn_name'=>'ঝালকাঠি সদর',
            'lang_key'=>'jhalokati_sadar',
            'latitude_longitude'=>'22.679598,90.205724',
            'is_active'=>1,
            'ref_upazila_id'=>40,
            'ref_district_id'=>42,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:40',
            'updated_at'=>'2018-03-19 07:29:40'
        ] );



        Upazila::create( [
            'upazila_id'=>24,
            'district_id'=>4,
            'name'=>'Kanthalia',
            'bn_name'=>'কাঁঠালিয়া',
            'lang_key'=>'kanthalia',
            'latitude_longitude'=>'22.422395,90.097436',
            'is_active'=>1,
            'ref_upazila_id'=>43,
            'ref_district_id'=>42,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>25,
            'district_id'=>4,
            'name'=>'Nalchity',
            'bn_name'=>'নালচিতি',
            'lang_key'=>'nalchity',
            'latitude_longitude'=>'22.602454,90.264313',
            'is_active'=>1,
            'ref_upazila_id'=>73,
            'ref_district_id'=>42,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>26,
            'district_id'=>4,
            'name'=>'Rajapur',
            'bn_name'=>'রাজাপুর',
            'lang_key'=>'rajapur',
            'latitude_longitude'=>'22.553626,90.126018',
            'is_active'=>1,
            'ref_upazila_id'=>84,
            'ref_district_id'=>42,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>27,
            'district_id'=>5,
            'name'=>'Bauphal',
            'bn_name'=>'বাউফল',
            'lang_key'=>'bauphal',
            'latitude_longitude'=>'22.426914,90.536687',
            'is_active'=>1,
            'ref_upazila_id'=>38,
            'ref_district_id'=>78,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>28,
            'district_id'=>5,
            'name'=>'Dashmina',
            'bn_name'=>'দশমিনা',
            'lang_key'=>'dashmina',
            'latitude_longitude'=>'22.289127,90.548884',
            'is_active'=>1,
            'ref_upazila_id'=>52,
            'ref_district_id'=>78,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>29,
            'district_id'=>5,
            'name'=>'Dumki',
            'bn_name'=>'ডুমকি',
            'lang_key'=>'dumki',
            'latitude_longitude'=>'22.462251177218,90.36635498541',
            'is_active'=>1,
            'ref_upazila_id'=>55,
            'ref_district_id'=>78,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>30,
            'district_id'=>5,
            'name'=>'Galachipa',
            'bn_name'=>'গলাচিপা',
            'lang_key'=>'galachipa',
            'latitude_longitude'=>'22.164042,90.444634',
            'is_active'=>1,
            'ref_upazila_id'=>57,
            'ref_district_id'=>78,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>31,
            'district_id'=>5,
            'name'=>'Kala Para',
            'bn_name'=>'কলাপাড়া\r\n',
            'lang_key'=>'kala_para',
            'latitude_longitude'=>'21.941702,90.225122',
            'is_active'=>1,
            'ref_upazila_id'=>66,
            'ref_district_id'=>78,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>32,
            'district_id'=>5,
            'name'=>'Mirzaganj',
            'bn_name'=>'মির্জাগঞ্জ ',
            'lang_key'=>'mirzaganj',
            'latitude_longitude'=>'22.365873,90.209587',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>78,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>33,
            'district_id'=>5,
            'name'=>'Patuakhali Sadar',
            'bn_name'=>'পটুয়াখালী সদর',
            'lang_key'=>'patuakhali_sadar',
            'latitude_longitude'=>'22.340412,90.389295',
            'is_active'=>1,
            'ref_upazila_id'=>95,
            'ref_district_id'=>78,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:41',
            'updated_at'=>'2018-03-19 07:29:41'
        ] );



        Upazila::create( [
            'upazila_id'=>34,
            'district_id'=>6,
            'name'=>'Bhandaria',
            'bn_name'=>'ভ্যান্ডারিয়া',
            'lang_key'=>'bhandaria',
            'latitude_longitude'=>'22.463540,90.018064',
            'is_active'=>1,
            'ref_upazila_id'=>14,
            'ref_district_id'=>79,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:42',
            'updated_at'=>'2018-03-19 07:29:42'
        ] );



        Upazila::create( [
            'upazila_id'=>35,
            'district_id'=>6,
            'name'=>'Kawkhali',
            'bn_name'=>'কাউখালী',
            'lang_key'=>'kawkhali',
            'latitude_longitude'=>'22.649197,91.995283',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>79,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:42',
            'updated_at'=>'2018-03-19 07:29:42'
        ] );



        Upazila::create( [
            'upazila_id'=>36,
            'district_id'=>6,
            'name'=>'Mathbaria',
            'bn_name'=>'মাঠবাড়িয়া',
            'lang_key'=>'mathbaria',
            'latitude_longitude'=>'22.292991,89.954862',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>79,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:42',
            'updated_at'=>'2018-03-19 07:29:42'
        ] );



        Upazila::create( [
            'upazila_id'=>37,
            'district_id'=>6,
            'name'=>'Nazirpur',
            'bn_name'=>'নাজিরপুর',
            'lang_key'=>'nazirpur',
            'latitude_longitude'=>'22.762066,89.971074',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>79,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:42',
            'updated_at'=>'2018-03-19 07:29:42'
        ] );



        Upazila::create( [
            'upazila_id'=>38,
            'district_id'=>6,
            'name'=>'Pirojpur Sadar',
            'bn_name'=>'পিরোজপুর সদর',
            'lang_key'=>'pirojpur_sadar',
            'latitude_longitude'=>'22.619775,89.979644',
            'is_active'=>1,
            'ref_upazila_id'=>80,
            'ref_district_id'=>79,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:42',
            'updated_at'=>'2018-03-19 07:29:42'
        ] );



        Upazila::create( [
            'upazila_id'=>39,
            'district_id'=>6,
            'name'=>'Nesarabad',
            'bn_name'=>'নেসারাবাদ',
            'lang_key'=>'nesarabad',
            'latitude_longitude'=>'22.729048,90.083360',
            'is_active'=>1,
            'ref_upazila_id'=>87,
            'ref_district_id'=>79,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:42',
            'updated_at'=>'2018-03-19 07:29:42'
        ] );



        Upazila::create( [
            'upazila_id'=>40,
            'district_id'=>6,
            'name'=>'Zianagar',
            'bn_name'=>'জিয়ানগর',
            'lang_key'=>'zianagar',
            'latitude_longitude'=>'22.474267357958,89.961072422851',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>79,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:29:42',
            'updated_at'=>'2018-03-19 07:29:42'
        ] );



        Upazila::create( [
            'upazila_id'=>41,
            'district_id'=>7,
            'name'=>'Alikadam',
            'bn_name'=>'আলীকদম',
            'lang_key'=>'alikadam',
            'latitude_longitude'=>'21.564217,92.411214',
            'is_active'=>1,
            'ref_upazila_id'=>4,
            'ref_district_id'=>3,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:42',
            'updated_at'=>'2018-03-19 07:29:42'
        ] );



        Upazila::create( [
            'upazila_id'=>42,
            'district_id'=>7,
            'name'=>'Bandarban Sadar',
            'bn_name'=>'বান্দরবন সদর',
            'lang_key'=>'bandarban_sadar',
            'latitude_longitude'=>'22.266313,92.222752',
            'is_active'=>1,
            'ref_upazila_id'=>14,
            'ref_district_id'=>3,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:43',
            'updated_at'=>'2018-03-19 07:29:43'
        ] );



        Upazila::create( [
            'upazila_id'=>43,
            'district_id'=>7,
            'name'=>'Lama',
            'bn_name'=>'লামা',
            'lang_key'=>'lama',
            'latitude_longitude'=>'21.79033737002,92.295055092',
            'is_active'=>1,
            'ref_upazila_id'=>51,
            'ref_district_id'=>3,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:43',
            'updated_at'=>'2018-03-19 07:29:43'
        ] );



        Upazila::create( [
            'upazila_id'=>44,
            'district_id'=>7,
            'name'=>'Naikhongchhari',
            'bn_name'=>'নাইখংছড়ি ',
            'lang_key'=>'naikhongchhari',
            'latitude_longitude'=>'21.507066,92.259380',
            'is_active'=>1,
            'ref_upazila_id'=>73,
            'ref_district_id'=>3,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:43',
            'updated_at'=>'2018-03-19 07:29:43'
        ] );



        Upazila::create( [
            'upazila_id'=>45,
            'district_id'=>7,
            'name'=>'Rowangchhari',
            'bn_name'=>'রউয়াংছড়ি ',
            'lang_key'=>'rowangchhari',
            'latitude_longitude'=>'22.185838,92.359559',
            'is_active'=>1,
            'ref_upazila_id'=>89,
            'ref_district_id'=>3,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:43',
            'updated_at'=>'2018-03-19 07:29:43'
        ] );



        Upazila::create( [
            'upazila_id'=>46,
            'district_id'=>7,
            'name'=>'Ruma',
            'bn_name'=>'রুমা',
            'lang_key'=>'ruma',
            'latitude_longitude'=>'22.038356,92.423632',
            'is_active'=>1,
            'ref_upazila_id'=>91,
            'ref_district_id'=>3,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:43',
            'updated_at'=>'2018-03-19 07:29:43'
        ] );



        Upazila::create( [
            'upazila_id'=>47,
            'district_id'=>7,
            'name'=>'Thanchi',
            'bn_name'=>'থানচি',
            'lang_key'=>'thanchi',
            'latitude_longitude'=>'21.821662,92.436991',
            'is_active'=>1,
            'ref_upazila_id'=>95,
            'ref_district_id'=>3,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:43',
            'updated_at'=>'2018-03-19 07:29:43'
        ] );



        Upazila::create( [
            'upazila_id'=>48,
            'district_id'=>8,
            'name'=>'Akhaura',
            'bn_name'=>'আখাউরা',
            'lang_key'=>'akhaura',
            'latitude_longitude'=>'23.82954691615,91.2019154443',
            'is_active'=>1,
            'ref_upazila_id'=>2,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:43',
            'updated_at'=>'2018-03-19 07:29:43'
        ] );



        Upazila::create( [
            'upazila_id'=>49,
            'district_id'=>8,
            'name'=>'Banchharampur',
            'bn_name'=>'বাঞ্ছারামপুর',
            'lang_key'=>'banchharampur',
            'latitude_longitude'=>'23.785661,90.82705',
            'is_active'=>1,
            'ref_upazila_id'=>4,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:43',
            'updated_at'=>'2018-03-19 07:29:43'
        ] );



        Upazila::create( [
            'upazila_id'=>50,
            'district_id'=>8,
            'name'=>'Bijoynagar',
            'bn_name'=>'বিজয় নগর',
            'lang_key'=>'bijoynagar',
            'latitude_longitude'=>'23.9952617819,91.22114151855',
            'is_active'=>1,
            'ref_upazila_id'=>7,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>51,
            'district_id'=>8,
            'name'=>'Brahmanbaria Sadar',
            'bn_name'=>'ব্রাহ্মণবাড়িয়া সদর',
            'lang_key'=>'brahmanbaria_sadar',
            'latitude_longitude'=>'23.929164,91.127975',
            'is_active'=>1,
            'ref_upazila_id'=>13,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>52,
            'district_id'=>8,
            'name'=>'Ashuganj',
            'bn_name'=>'আশুগঞ্জ',
            'lang_key'=>'ashuganj',
            'latitude_longitude'=>'24.02536889791,91.0343739404',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>53,
            'district_id'=>8,
            'name'=>'Kasba',
            'bn_name'=>'কসবা',
            'lang_key'=>'kasba',
            'latitude_longitude'=>'23.778208,91.138288',
            'is_active'=>1,
            'ref_upazila_id'=>63,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>54,
            'district_id'=>8,
            'name'=>'Nabinagar',
            'bn_name'=>'নবীনগর',
            'lang_key'=>'nabinagar',
            'latitude_longitude'=>'23.853135,90.988554',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>55,
            'district_id'=>8,
            'name'=>'Nasirnagar',
            'bn_name'=>'নাসির নগর',
            'lang_key'=>'nasirnagar',
            'latitude_longitude'=>'24.184398,91.199815',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>56,
            'district_id'=>8,
            'name'=>'Sarail',
            'bn_name'=>'সরাইল',
            'lang_key'=>'sarail',
            'latitude_longitude'=>'24.099212,91.118049',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>57,
            'district_id'=>9,
            'name'=>'Chandpur Sadar',
            'bn_name'=>'চাঁদপুর সদর',
            'lang_key'=>'chandpur_sadar',
            'latitude_longitude'=>'23.230310,90.664093',
            'is_active'=>1,
            'ref_upazila_id'=>22,
            'ref_district_id'=>13,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>58,
            'district_id'=>9,
            'name'=>'Faridganj',
            'bn_name'=>'ফরিদগঞ্জ',
            'lang_key'=>'faridganj',
            'latitude_longitude'=>'23.161343,90.768268',
            'is_active'=>1,
            'ref_upazila_id'=>45,
            'ref_district_id'=>13,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>59,
            'district_id'=>9,
            'name'=>'Haim Char',
            'bn_name'=>'হাইম চর',
            'lang_key'=>'haim_char',
            'latitude_longitude'=>'23.0698525945,90.6059071435',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>13,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:44',
            'updated_at'=>'2018-03-19 07:29:44'
        ] );



        Upazila::create( [
            'upazila_id'=>60,
            'district_id'=>9,
            'name'=>'Hajiganj',
            'bn_name'=>'হাজীগঞ্জ',
            'lang_key'=>'hajiganj',
            'latitude_longitude'=>'23.272264,90.818693',
            'is_active'=>1,
            'ref_upazila_id'=>49,
            'ref_district_id'=>13,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:45',
            'updated_at'=>'2018-03-19 07:29:45'
        ] );



        Upazila::create( [
            'upazila_id'=>61,
            'district_id'=>9,
            'name'=>'Kachua',
            'bn_name'=>'কচুয়া',
            'lang_key'=>'kachua',
            'latitude_longitude'=>'22.625116,89.869942',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>13,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:45',
            'updated_at'=>'2018-03-19 07:29:45'
        ] );



        Upazila::create( [
            'upazila_id'=>62,
            'district_id'=>9,
            'name'=>'Matlab',
            'bn_name'=>'মতলব উত্তর',
            'lang_key'=>'matlab',
            'latitude_longitude'=>'23.3588741384,90.76246231933',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>13,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:45',
            'updated_at'=>'2018-03-19 07:29:45'
        ] );



        Upazila::create( [
            'upazila_id'=>63,
            'district_id'=>9,
            'name'=>'Matlab Uttar',
            'bn_name'=>'মতলব উত্তর',
            'lang_key'=>'matlab_uttar',
            'latitude_longitude'=>'23.4055131406,90.63062638183',
            'is_active'=>1,
            'ref_upazila_id'=>79,
            'ref_district_id'=>13,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:45',
            'updated_at'=>'2018-03-19 07:29:45'
        ] );



        Upazila::create( [
            'upazila_id'=>64,
            'district_id'=>9,
            'name'=>'Shahrasti',
            'bn_name'=>'শাহরাস্তি',
            'lang_key'=>'shahrasti',
            'latitude_longitude'=>'23.20371321584,90.9615895166',
            'is_active'=>1,
            'ref_upazila_id'=>95,
            'ref_district_id'=>13,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:45',
            'updated_at'=>'2018-03-19 07:29:45'
        ] );



        Upazila::create( [
            'upazila_id'=>65,
            'district_id'=>10,
            'name'=>'Anowara',
            'bn_name'=>'আনোয়ারা',
            'lang_key'=>'anowara',
            'latitude_longitude'=>'22.19968249604,91.8738152782',
            'is_active'=>1,
            'ref_upazila_id'=>4,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:45',
            'updated_at'=>'2018-03-19 07:29:45'
        ] );



        Upazila::create( [
            'upazila_id'=>66,
            'district_id'=>10,
            'name'=>'Bayejid Bostami Thana',
            'bn_name'=>'বায়েজিদ বোস্তামি থানা',
            'lang_key'=>'bayejid_bostami_thana',
            'latitude_longitude'=>'22.4264599932917,91.801717499933',
            'is_active'=>1,
            'ref_upazila_id'=>6,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:45',
            'updated_at'=>'2018-03-19 07:29:45'
        ] );



        Upazila::create( [
            'upazila_id'=>67,
            'district_id'=>10,
            'name'=>'Banshkhali',
            'bn_name'=>'বাশখালি',
            'lang_key'=>'banshkhali',
            'latitude_longitude'=>'22.038915,91.945641',
            'is_active'=>1,
            'ref_upazila_id'=>8,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:45',
            'updated_at'=>'2018-03-19 07:29:45'
        ] );



        Upazila::create( [
            'upazila_id'=>68,
            'district_id'=>10,
            'name'=>'Bakalia Thana',
            'bn_name'=>'বাকলিয়া থানা',
            'lang_key'=>'bakalia_thana',
            'latitude_longitude'=>'22.348368181674,91.86008236809',
            'is_active'=>1,
            'ref_upazila_id'=>10,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:45',
            'updated_at'=>'2018-03-19 07:29:45'
        ] );



        Upazila::create( [
            'upazila_id'=>69,
            'district_id'=>10,
            'name'=>'Boalkhali',
            'bn_name'=>'বোয়ালখালি',
            'lang_key'=>'boalkhali',
            'latitude_longitude'=>'22.380435,91.918101',
            'is_active'=>1,
            'ref_upazila_id'=>12,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>70,
            'district_id'=>10,
            'name'=>'Chandanaish',
            'bn_name'=>'চন্দনাইশ',
            'lang_key'=>'chandanaish',
            'latitude_longitude'=>'22.19713948774,92.04959652825',
            'is_active'=>1,
            'ref_upazila_id'=>18,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>71,
            'district_id'=>10,
            'name'=>'Chandgaon Thana',
            'bn_name'=>'চান্দগাঁও থানা',
            'lang_key'=>'chandgaon_thana',
            'latitude_longitude'=>'22.383911998275,91.86880981747',
            'is_active'=>1,
            'ref_upazila_id'=>19,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>72,
            'district_id'=>10,
            'name'=>'Chittagong Port Thana',
            'bn_name'=>'চিটাগাং পোর্ট থানা',
            'lang_key'=>'chittagong_port_thana',
            'latitude_longitude'=>'22.298823851984,91.78455136223',
            'is_active'=>1,
            'ref_upazila_id'=>20,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>73,
            'district_id'=>10,
            'name'=>'Double Mooring Thana',
            'bn_name'=>'ডাবল মুরিং থানা',
            'lang_key'=>'double_mooring_thana',
            'latitude_longitude'=>'22.32714805514,91.81675668545',
            'is_active'=>1,
            'ref_upazila_id'=>28,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>74,
            'district_id'=>10,
            'name'=>'Fatikchhari',
            'bn_name'=>'ফটিকছড়ি',
            'lang_key'=>'fatikchhari',
            'latitude_longitude'=>'22.746853,91.727209',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>75,
            'district_id'=>10,
            'name'=>'Halishahar Thana',
            'bn_name'=>'হালিশহর থানা',
            'lang_key'=>'halishahar_thana',
            'latitude_longitude'=>'22.33381715521,91.777617891513',
            'is_active'=>1,
            'ref_upazila_id'=>35,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>76,
            'district_id'=>10,
            'name'=>'Hathazari',
            'bn_name'=>'হাঠহাজারী',
            'lang_key'=>'hathazari',
            'latitude_longitude'=>'22.527109,91.779365',
            'is_active'=>1,
            'ref_upazila_id'=>37,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>77,
            'district_id'=>10,
            'name'=>'Kotwali Thana',
            'bn_name'=>'কোতয়ালী থানা',
            'lang_key'=>'kotwali_thana',
            'latitude_longitude'=>'23.70958211666,90.41132611432',
            'is_active'=>1,
            'ref_upazila_id'=>41,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>78,
            'district_id'=>10,
            'name'=>'Khulshi Thana',
            'bn_name'=>'খুলশী থানা',
            'lang_key'=>'khulshi_thana',
            'latitude_longitude'=>'22.36271290290,91.8088602621',
            'is_active'=>1,
            'ref_upazila_id'=>43,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:46',
            'updated_at'=>'2018-03-19 07:29:46'
        ] );



        Upazila::create( [
            'upazila_id'=>79,
            'district_id'=>10,
            'name'=>'Lohagara',
            'bn_name'=>'লোহাগারা',
            'lang_key'=>'lohagara',
            'latitude_longitude'=>'23.208573,89.621003',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>80,
            'district_id'=>10,
            'name'=>'Mirsharai',
            'bn_name'=>'মিরসরাই',
            'lang_key'=>'mirsharai',
            'latitude_longitude'=>'22.80552981179,91.53425187011',
            'is_active'=>1,
            'ref_upazila_id'=>53,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>81,
            'district_id'=>10,
            'name'=>'Pahartali Thana',
            'bn_name'=>'পাহাড়তলী থানা',
            'lang_key'=>'pahartali_thana',
            'latitude_longitude'=>'22.3604340066,91.771505097589',
            'is_active'=>1,
            'ref_upazila_id'=>55,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>82,
            'district_id'=>10,
            'name'=>'Panchlaish Thana',
            'bn_name'=>'পাঁচলাইশ থানা',
            'lang_key'=>'panchlaish_thana',
            'latitude_longitude'=>'22.3731337459644,91.83124325676',
            'is_active'=>1,
            'ref_upazila_id'=>57,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>83,
            'district_id'=>10,
            'name'=>'Patiya',
            'bn_name'=>'পটিয়া',
            'lang_key'=>'patiya',
            'latitude_longitude'=>'22.312135,91.989945',
            'is_active'=>1,
            'ref_upazila_id'=>61,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>84,
            'district_id'=>10,
            'name'=>'Patenga Thana',
            'bn_name'=>'পতেঙ্গা থানা',
            'lang_key'=>'patenga_thana',
            'latitude_longitude'=>'22.239556,91.814225',
            'is_active'=>1,
            'ref_upazila_id'=>65,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>85,
            'district_id'=>10,
            'name'=>'Rangunia',
            'bn_name'=>'রাঙ্গুনিয়া',
            'lang_key'=>'rangunia',
            'latitude_longitude'=>'22.513123,92.057199',
            'is_active'=>1,
            'ref_upazila_id'=>70,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>86,
            'district_id'=>10,
            'name'=>'Raozan',
            'bn_name'=>'রাউজান',
            'lang_key'=>'raozan',
            'latitude_longitude'=>'22.536811,91.914968',
            'is_active'=>1,
            'ref_upazila_id'=>74,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>87,
            'district_id'=>10,
            'name'=>'Sandwip',
            'bn_name'=>'সন্দ্বীপ',
            'lang_key'=>'sandwip',
            'latitude_longitude'=>'22.500316,91.486554',
            'is_active'=>1,
            'ref_upazila_id'=>78,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>88,
            'district_id'=>10,
            'name'=>'Satkania',
            'bn_name'=>'সাতকানিয়া',
            'lang_key'=>'satkania',
            'latitude_longitude'=>'22.106249,92.045535',
            'is_active'=>1,
            'ref_upazila_id'=>82,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:47',
            'updated_at'=>'2018-03-19 07:29:47'
        ] );



        Upazila::create( [
            'upazila_id'=>89,
            'district_id'=>10,
            'name'=>'Sitakunda',
            'bn_name'=>'সীতাকুণ্ড',
            'lang_key'=>'sitakunda',
            'latitude_longitude'=>'22.549200,91.701587',
            'is_active'=>1,
            'ref_upazila_id'=>86,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:48',
            'updated_at'=>'2018-03-19 07:29:48'
        ] );



        Upazila::create( [
            'upazila_id'=>90,
            'district_id'=>11,
            'name'=>'Barura',
            'bn_name'=>'বড়ুরা',
            'lang_key'=>'barura',
            'latitude_longitude'=>'23.351410,91.039870',
            'is_active'=>1,
            'ref_upazila_id'=>9,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:48',
            'updated_at'=>'2018-03-19 07:29:48'
        ] );



        Upazila::create( [
            'upazila_id'=>91,
            'district_id'=>11,
            'name'=>'Brahmanpara',
            'bn_name'=>'ব্রাহ্মণপাড়া',
            'lang_key'=>'brahmanpara',
            'latitude_longitude'=>'23.659855,91.096312',
            'is_active'=>1,
            'ref_upazila_id'=>15,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:48',
            'updated_at'=>'2018-03-19 07:29:48'
        ] );



        Upazila::create( [
            'upazila_id'=>92,
            'district_id'=>11,
            'name'=>'Burichang',
            'bn_name'=>'বুড়িচং',
            'lang_key'=>'burichang',
            'latitude_longitude'=>'23.557140,91.127053',
            'is_active'=>1,
            'ref_upazila_id'=>18,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:48',
            'updated_at'=>'2018-03-19 07:29:48'
        ] );



        Upazila::create( [
            'upazila_id'=>93,
            'district_id'=>11,
            'name'=>'Chandina',
            'bn_name'=>'চান্দিনা',
            'lang_key'=>'chandina',
            'latitude_longitude'=>'23.44835611944,90.93824356933',
            'is_active'=>1,
            'ref_upazila_id'=>27,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:48',
            'updated_at'=>'2018-03-19 07:29:48'
        ] );



        Upazila::create( [
            'upazila_id'=>94,
            'district_id'=>11,
            'name'=>'Chauddagram',
            'bn_name'=>'চৌদ্দগ্রাম',
            'lang_key'=>'chauddagram',
            'latitude_longitude'=>'23.250553,91.273512',
            'is_active'=>1,
            'ref_upazila_id'=>31,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:49',
            'updated_at'=>'2018-03-19 07:29:49'
        ] );



        Upazila::create( [
            'upazila_id'=>95,
            'district_id'=>11,
            'name'=>'Comilla Sadar Dakshin',
            'bn_name'=>'কুমিল্লা সদর দক্ষিণ',
            'lang_key'=>'comilla_sadar_dakshin',
            'latitude_longitude'=>'23.34752703530,91.16346329589',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:49',
            'updated_at'=>'2018-03-19 07:29:49'
        ] );



        Upazila::create( [
            'upazila_id'=>96,
            'district_id'=>11,
            'name'=>'Daudkandi',
            'bn_name'=>'দাউদকান্দি',
            'lang_key'=>'daudkandi',
            'latitude_longitude'=>'23.497086,90.760124',
            'is_active'=>1,
            'ref_upazila_id'=>36,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:49',
            'updated_at'=>'2018-03-19 07:29:49'
        ] );



        Upazila::create( [
            'upazila_id'=>97,
            'district_id'=>11,
            'name'=>'Debidwar',
            'bn_name'=>'দেবীদ্বার',
            'lang_key'=>'debidwar',
            'latitude_longitude'=>'23.559179278332,90.99592179199',
            'is_active'=>1,
            'ref_upazila_id'=>40,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:49',
            'updated_at'=>'2018-03-19 07:29:49'
        ] );



        Upazila::create( [
            'upazila_id'=>98,
            'district_id'=>11,
            'name'=>'Homna',
            'bn_name'=>'হোমনা',
            'lang_key'=>'homna',
            'latitude_longitude'=>'23.681421,90.822148',
            'is_active'=>1,
            'ref_upazila_id'=>54,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:49',
            'updated_at'=>'2018-03-19 07:29:49'
        ] );



        Upazila::create( [
            'upazila_id'=>99,
            'district_id'=>11,
            'name'=>'Comilla Adarsha Sadar',
            'bn_name'=>'কুমিল্লা আদর্শ সদর',
            'lang_key'=>'comilla_adarsha_sadar',
            'latitude_longitude'=>'23.473966,91.182052',
            'is_active'=>1,
            'ref_upazila_id'=>67,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:49',
            'updated_at'=>'2018-03-19 07:29:49'
        ] );



        Upazila::create( [
            'upazila_id'=>100,
            'district_id'=>11,
            'name'=>'Laksam',
            'bn_name'=>'লাকসাম',
            'lang_key'=>'laksam',
            'latitude_longitude'=>'23.234646,91.099853',
            'is_active'=>1,
            'ref_upazila_id'=>72,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:49',
            'updated_at'=>'2018-03-19 07:29:49'
        ] );



        Upazila::create( [
            'upazila_id'=>101,
            'district_id'=>11,
            'name'=>'Manoharganj',
            'bn_name'=>'মনোহরগঞ্জ',
            'lang_key'=>'manoharganj',
            'latitude_longitude'=>'23.149427377328,91.057719887695',
            'is_active'=>1,
            'ref_upazila_id'=>74,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:49',
            'updated_at'=>'2018-03-19 07:29:49'
        ] );



        Upazila::create( [
            'upazila_id'=>102,
            'district_id'=>11,
            'name'=>'Meghna',
            'bn_name'=>'মেঘনা',
            'lang_key'=>'meghna',
            'latitude_longitude'=>'23.637203173690,90.689677895507',
            'is_active'=>1,
            'ref_upazila_id'=>75,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:49',
            'updated_at'=>'2018-03-19 07:29:49'
        ] );



        Upazila::create( [
            'upazila_id'=>103,
            'district_id'=>11,
            'name'=>'Muradnagar',
            'bn_name'=>'মুরাদনগর',
            'lang_key'=>'muradnagar',
            'latitude_longitude'=>'23.686712,90.944496',
            'is_active'=>1,
            'ref_upazila_id'=>81,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:50',
            'updated_at'=>'2018-03-19 07:29:50'
        ] );



        Upazila::create( [
            'upazila_id'=>104,
            'district_id'=>11,
            'name'=>'Nangalkot',
            'bn_name'=>'নাঙ্গালকোট',
            'lang_key'=>'nangalkot',
            'latitude_longitude'=>'23.132248,91.204472',
            'is_active'=>1,
            'ref_upazila_id'=>87,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:50',
            'updated_at'=>'2018-03-19 07:29:50'
        ] );



        Upazila::create( [
            'upazila_id'=>105,
            'district_id'=>11,
            'name'=>'Titas',
            'bn_name'=>'তিতাস',
            'lang_key'=>'titas',
            'latitude_longitude'=>'23.6039012404403,90.77551147949',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:50',
            'updated_at'=>'2018-03-19 07:29:50'
        ] );



        Upazila::create( [
            'upazila_id'=>106,
            'district_id'=>12,
            'name'=>'Chakoria',
            'bn_name'=>'চকরিয়া',
            'lang_key'=>'chakoria',
            'latitude_longitude'=>'21.730786,92.054109',
            'is_active'=>1,
            'ref_upazila_id'=>16,
            'ref_district_id'=>22,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:50',
            'updated_at'=>'2018-03-19 07:29:50'
        ] );



        Upazila::create( [
            'upazila_id'=>107,
            'district_id'=>12,
            'name'=>'Cox\'s Bazar Sadar',
            'bn_name'=>'কক্স বাজার সদর',
            'lang_key'=>'cox-s_bazar_sadar',
            'latitude_longitude'=>'21.510234,92.032630',
            'is_active'=>1,
            'ref_upazila_id'=>24,
            'ref_district_id'=>22,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:50',
            'updated_at'=>'2018-03-19 07:29:50'
        ] );



        Upazila::create( [
            'upazila_id'=>108,
            'district_id'=>12,
            'name'=>'Kutubdia',
            'bn_name'=>'কুতুবদিয়া',
            'lang_key'=>'kutubdia',
            'latitude_longitude'=>'21.867189,91.866299',
            'is_active'=>1,
            'ref_upazila_id'=>45,
            'ref_district_id'=>22,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:50',
            'updated_at'=>'2018-03-19 07:29:50'
        ] );



        Upazila::create( [
            'upazila_id'=>109,
            'district_id'=>12,
            'name'=>'Maheshkhali',
            'bn_name'=>'মহেশখালী',
            'lang_key'=>'maheshkhali',
            'latitude_longitude'=>'21.626335,91.935470',
            'is_active'=>1,
            'ref_upazila_id'=>49,
            'ref_district_id'=>22,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:50',
            'updated_at'=>'2018-03-19 07:29:50'
        ] );



        Upazila::create( [
            'upazila_id'=>110,
            'district_id'=>12,
            'name'=>'Pekua',
            'bn_name'=>'পেকুয়া',
            'lang_key'=>'pekua',
            'latitude_longitude'=>'21.834961270242,91.9407460107',
            'is_active'=>1,
            'ref_upazila_id'=>56,
            'ref_district_id'=>22,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:50',
            'updated_at'=>'2018-03-19 07:29:50'
        ] );



        Upazila::create( [
            'upazila_id'=>111,
            'district_id'=>12,
            'name'=>'Ramu',
            'bn_name'=>'রামু',
            'lang_key'=>'ramu',
            'latitude_longitude'=>'21.453282,92.140090',
            'is_active'=>1,
            'ref_upazila_id'=>66,
            'ref_district_id'=>22,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:50',
            'updated_at'=>'2018-03-19 07:29:50'
        ] );



        Upazila::create( [
            'upazila_id'=>112,
            'district_id'=>12,
            'name'=>'Teknaf',
            'bn_name'=>'টেকনাফ',
            'lang_key'=>'teknaf',
            'latitude_longitude'=>'21.0701505519,92.20290387464',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>22,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:51',
            'updated_at'=>'2018-03-19 07:29:51'
        ] );



        Upazila::create( [
            'upazila_id'=>113,
            'district_id'=>12,
            'name'=>'Ukhia',
            'bn_name'=>'উখিয়া',
            'lang_key'=>'ukhia',
            'latitude_longitude'=>'21.216562,92.109792',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>22,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:51',
            'updated_at'=>'2018-03-19 07:29:51'
        ] );



        Upazila::create( [
            'upazila_id'=>114,
            'district_id'=>13,
            'name'=>'Chhagalnaiya',
            'bn_name'=>'ছাগলনাইয়া',
            'lang_key'=>'chhagalnaiya',
            'latitude_longitude'=>'23.021543,91.514921',
            'is_active'=>1,
            'ref_upazila_id'=>14,
            'ref_district_id'=>30,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:51',
            'updated_at'=>'2018-03-19 07:29:51'
        ] );



        Upazila::create( [
            'upazila_id'=>115,
            'district_id'=>13,
            'name'=>'Daganbhuiyan',
            'bn_name'=>'দাগনভূইয়াঁ',
            'lang_key'=>'daganbhuiyan',
            'latitude_longitude'=>'22.971368,91.298412',
            'is_active'=>1,
            'ref_upazila_id'=>25,
            'ref_district_id'=>30,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:51',
            'updated_at'=>'2018-03-19 07:29:51'
        ] );



        Upazila::create( [
            'upazila_id'=>116,
            'district_id'=>13,
            'name'=>'Feni Sadar',
            'bn_name'=>'ফেনী সদর',
            'lang_key'=>'feni_sadar',
            'latitude_longitude'=>'23.001348,91.422093',
            'is_active'=>1,
            'ref_upazila_id'=>29,
            'ref_district_id'=>30,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:52',
            'updated_at'=>'2018-03-19 07:29:52'
        ] );



        Upazila::create( [
            'upazila_id'=>117,
            'district_id'=>13,
            'name'=>'Fulgazi',
            'bn_name'=>'ফুলগাজী',
            'lang_key'=>'fulgazi',
            'latitude_longitude'=>'23.13048527914,91.4298817529',
            'is_active'=>1,
            'ref_upazila_id'=>41,
            'ref_district_id'=>30,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:52',
            'updated_at'=>'2018-03-19 07:29:52'
        ] );



        Upazila::create( [
            'upazila_id'=>118,
            'district_id'=>13,
            'name'=>'Parshuram',
            'bn_name'=>'পরশুরাম',
            'lang_key'=>'parshuram',
            'latitude_longitude'=>'23.19740204065,91.4298817529',
            'is_active'=>1,
            'ref_upazila_id'=>51,
            'ref_district_id'=>30,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:52',
            'updated_at'=>'2018-03-19 07:29:52'
        ] );



        Upazila::create( [
            'upazila_id'=>119,
            'district_id'=>13,
            'name'=>'Sonagazi',
            'bn_name'=>'সোনাগাজি',
            'lang_key'=>'sonagazi',
            'latitude_longitude'=>'22.885040,91.396840',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>30,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:52',
            'updated_at'=>'2018-03-19 07:29:52'
        ] );



        Upazila::create( [
            'upazila_id'=>120,
            'district_id'=>14,
            'name'=>'Dighinala',
            'bn_name'=>'দিঘিনালা ',
            'lang_key'=>'dighinala',
            'latitude_longitude'=>'23.451025,92.034740',
            'is_active'=>1,
            'ref_upazila_id'=>43,
            'ref_district_id'=>46,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:53',
            'updated_at'=>'2018-03-19 07:29:53'
        ] );



        Upazila::create( [
            'upazila_id'=>121,
            'district_id'=>14,
            'name'=>'Khagrachhari Sadar',
            'bn_name'=>'খাগড়াছড়ি সদর',
            'lang_key'=>'khagrachhari_sadar',
            'latitude_longitude'=>'23.158271,91.978214',
            'is_active'=>1,
            'ref_upazila_id'=>49,
            'ref_district_id'=>46,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:53',
            'updated_at'=>'2018-03-19 07:29:53'
        ] );



        Upazila::create( [
            'upazila_id'=>122,
            'district_id'=>14,
            'name'=>'Lakshmichhari',
            'bn_name'=>'লক্ষ্মীছড়ি',
            'lang_key'=>'lakshmichhari',
            'latitude_longitude'=>'22.810485,91.933517',
            'is_active'=>1,
            'ref_upazila_id'=>61,
            'ref_district_id'=>46,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:53',
            'updated_at'=>'2018-03-19 07:29:53'
        ] );



        Upazila::create( [
            'upazila_id'=>123,
            'district_id'=>14,
            'name'=>'Mahalchhari',
            'bn_name'=>'মহলছড়ি',
            'lang_key'=>'mahalchhari',
            'latitude_longitude'=>'22.986801,92.051737',
            'is_active'=>1,
            'ref_upazila_id'=>65,
            'ref_district_id'=>46,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:54',
            'updated_at'=>'2018-03-19 07:29:54'
        ] );



        Upazila::create( [
            'upazila_id'=>124,
            'district_id'=>14,
            'name'=>'Manikchhari',
            'bn_name'=>'মানিকছড়ি',
            'lang_key'=>'manikchhari',
            'latitude_longitude'=>'22.867748,91.824291',
            'is_active'=>1,
            'ref_upazila_id'=>67,
            'ref_district_id'=>46,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:54',
            'updated_at'=>'2018-03-19 07:29:54'
        ] );



        Upazila::create( [
            'upazila_id'=>125,
            'district_id'=>14,
            'name'=>'Matiranga',
            'bn_name'=>'মাটিরাঙ্গা',
            'lang_key'=>'matiranga',
            'latitude_longitude'=>'23.11406662,91.89405411',
            'is_active'=>1,
            'ref_upazila_id'=>70,
            'ref_district_id'=>46,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:54',
            'updated_at'=>'2018-03-19 07:29:54'
        ] );



        Upazila::create( [
            'upazila_id'=>126,
            'district_id'=>14,
            'name'=>'Panchhari',
            'bn_name'=>'পানছড়ি',
            'lang_key'=>'panchhari',
            'latitude_longitude'=>'23.351547,91.922091',
            'is_active'=>1,
            'ref_upazila_id'=>77,
            'ref_district_id'=>46,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:54',
            'updated_at'=>'2018-03-19 07:29:54'
        ] );



        Upazila::create( [
            'upazila_id'=>127,
            'district_id'=>14,
            'name'=>'Ramgarh',
            'bn_name'=>'রামগড়',
            'lang_key'=>'ramgarh',
            'latitude_longitude'=>'22.964782,91.777234',
            'is_active'=>1,
            'ref_upazila_id'=>80,
            'ref_district_id'=>46,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:54',
            'updated_at'=>'2018-03-19 07:29:54'
        ] );



        Upazila::create( [
            'upazila_id'=>128,
            'district_id'=>15,
            'name'=>'Kamalnagar',
            'bn_name'=>'কামাল নগর',
            'lang_key'=>'kamalnagar',
            'latitude_longitude'=>'22.7548830078,90.8448597802',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>51,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:55',
            'updated_at'=>'2018-03-19 07:29:55'
        ] );



        Upazila::create( [
            'upazila_id'=>129,
            'district_id'=>15,
            'name'=>'Lakshmipur Sadar',
            'bn_name'=>'লক্ষ্মীপুর সদর',
            'lang_key'=>'lakshmipur_sadar',
            'latitude_longitude'=>'22.911206,90.874667',
            'is_active'=>1,
            'ref_upazila_id'=>43,
            'ref_district_id'=>51,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:55',
            'updated_at'=>'2018-03-19 07:29:55'
        ] );



        Upazila::create( [
            'upazila_id'=>130,
            'district_id'=>15,
            'name'=>'Roypur',
            'bn_name'=>'রায়পুর',
            'lang_key'=>'roypur',
            'latitude_longitude'=>'23.003769,90.716374',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>51,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:55',
            'updated_at'=>'2018-03-19 07:29:55'
        ] );



        Upazila::create( [
            'upazila_id'=>131,
            'district_id'=>15,
            'name'=>'Ramganj',
            'bn_name'=>'রামগঞ্জ',
            'lang_key'=>'ramganj',
            'latitude_longitude'=>'23.108987,90.892894',
            'is_active'=>1,
            'ref_upazila_id'=>65,
            'ref_district_id'=>51,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:55',
            'updated_at'=>'2018-03-19 07:29:55'
        ] );



        Upazila::create( [
            'upazila_id'=>132,
            'district_id'=>15,
            'name'=>'Ramgati',
            'bn_name'=>'রামগতি',
            'lang_key'=>'ramgati',
            'latitude_longitude'=>'22.640859066,90.8942982568',
            'is_active'=>1,
            'ref_upazila_id'=>73,
            'ref_district_id'=>51,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:55',
            'updated_at'=>'2018-03-19 07:29:55'
        ] );



        Upazila::create( [
            'upazila_id'=>133,
            'district_id'=>16,
            'name'=>'Begumganj',
            'bn_name'=>'বেগমগঞ্জ',
            'lang_key'=>'begumganj',
            'latitude_longitude'=>'22.931848,91.072623',
            'is_active'=>1,
            'ref_upazila_id'=>7,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:56',
            'updated_at'=>'2018-03-19 07:29:56'
        ] );



        Upazila::create( [
            'upazila_id'=>134,
            'district_id'=>16,
            'name'=>'Chatkhil',
            'bn_name'=>'চাটখিল',
            'lang_key'=>'chatkhil',
            'latitude_longitude'=>'23.054799,90.952653',
            'is_active'=>1,
            'ref_upazila_id'=>10,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:56',
            'updated_at'=>'2018-03-19 07:29:56'
        ] );



        Upazila::create( [
            'upazila_id'=>135,
            'district_id'=>16,
            'name'=>'Companiganj',
            'bn_name'=>'কোম্পানিগঞ্জ',
            'lang_key'=>'companiganj',
            'latitude_longitude'=>'25.087550, 91.789215',
            'is_active'=>1,
            'ref_upazila_id'=>21,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:56',
            'updated_at'=>'2018-03-19 07:29:56'
        ] );



        Upazila::create( [
            'upazila_id'=>136,
            'district_id'=>16,
            'name'=>'Hatiya',
            'bn_name'=>'হাতিয়া',
            'lang_key'=>'hatiya',
            'latitude_longitude'=>'22.450608848,91.0590931787',
            'is_active'=>1,
            'ref_upazila_id'=>36,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:56',
            'updated_at'=>'2018-03-19 07:29:56'
        ] );



        Upazila::create( [
            'upazila_id'=>137,
            'district_id'=>16,
            'name'=>'Kabirhat',
            'bn_name'=>'কবিরহাট',
            'lang_key'=>'kabirhat',
            'latitude_longitude'=>'22.814391068734,91.1868092431',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:57',
            'updated_at'=>'2018-03-19 07:29:57'
        ] );



        Upazila::create( [
            'upazila_id'=>138,
            'district_id'=>16,
            'name'=>'Senbagh',
            'bn_name'=>'সেনবাগ',
            'lang_key'=>'senbagh',
            'latitude_longitude'=>'23.002146,91.234620',
            'is_active'=>1,
            'ref_upazila_id'=>80,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:57',
            'updated_at'=>'2018-03-19 07:29:57'
        ] );



        Upazila::create( [
            'upazila_id'=>139,
            'district_id'=>16,
            'name'=>'Sonaimuri',
            'bn_name'=>'সোনাইমুরি',
            'lang_key'=>'sonaimuri',
            'latitude_longitude'=>'23.031465421,91.07007950',
            'is_active'=>1,
            'ref_upazila_id'=>83,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:57',
            'updated_at'=>'2018-03-19 07:29:57'
        ] );



        Upazila::create( [
            'upazila_id'=>140,
            'district_id'=>16,
            'name'=>'Subarnachar',
            'bn_name'=>'সুবর্ণচর',
            'lang_key'=>'subarnachar',
            'latitude_longitude'=>'22.64212652055,91.1126515283',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:57',
            'updated_at'=>'2018-03-19 07:29:57'
        ] );



        Upazila::create( [
            'upazila_id'=>141,
            'district_id'=>16,
            'name'=>'Noakhali Sadar',
            'bn_name'=>'নোয়াখালী সদর',
            'lang_key'=>'noakhali_sadar',
            'latitude_longitude'=>'22.816771,91.044964',
            'is_active'=>1,
            'ref_upazila_id'=>87,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:57',
            'updated_at'=>'2018-03-19 07:29:57'
        ] );



        Upazila::create( [
            'upazila_id'=>142,
            'district_id'=>17,
            'name'=>'Baghaichhari',
            'bn_name'=>'বাঘাইছড়ি',
            'lang_key'=>'baghaichhari',
            'latitude_longitude'=>'23.450407,92.202196',
            'is_active'=>1,
            'ref_upazila_id'=>7,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:58',
            'updated_at'=>'2018-03-19 07:29:58'
        ] );



        Upazila::create( [
            'upazila_id'=>143,
            'district_id'=>17,
            'name'=>'Barkal',
            'bn_name'=>'বরকল',
            'lang_key'=>'barkal',
            'latitude_longitude'=>'22.832679,92.379608',
            'is_active'=>1,
            'ref_upazila_id'=>21,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:58',
            'updated_at'=>'2018-03-19 07:29:58'
        ] );



        Upazila::create( [
            'upazila_id'=>144,
            'district_id'=>17,
            'name'=>'Kawkhali',
            'bn_name'=>'কাউখালী',
            'lang_key'=>'kawkhali',
            'latitude_longitude'=>'22.649197,91.995283',
            'is_active'=>1,
            'ref_upazila_id'=>25,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:58',
            'updated_at'=>'2018-03-19 07:29:58'
        ] );



        Upazila::create( [
            'upazila_id'=>145,
            'district_id'=>17,
            'name'=>'Belai Chhari',
            'bn_name'=>'বেলায় ছাড়ি',
            'lang_key'=>'belai_chhari',
            'latitude_longitude'=>'22.369885,92.496723',
            'is_active'=>1,
            'ref_upazila_id'=>29,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:59',
            'updated_at'=>'2018-03-19 07:29:59'
        ] );



        Upazila::create( [
            'upazila_id'=>146,
            'district_id'=>17,
            'name'=>'Kaptai',
            'bn_name'=>'কাপ্তাই',
            'lang_key'=>'kaptai',
            'latitude_longitude'=>'22.5267895582,92.2253684224',
            'is_active'=>1,
            'ref_upazila_id'=>36,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:59',
            'updated_at'=>'2018-03-19 07:29:59'
        ] );



        Upazila::create( [
            'upazila_id'=>147,
            'district_id'=>17,
            'name'=>'Jurai Chhari',
            'bn_name'=>'জুড়াই ছাড়ি',
            'lang_key'=>'jurai_chhari',
            'latitude_longitude'=>'22.632435,92.401531',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:59',
            'updated_at'=>'2018-03-19 07:29:59'
        ] );



        Upazila::create( [
            'upazila_id'=>148,
            'district_id'=>17,
            'name'=>'Langadu',
            'bn_name'=>'লাঙ্গাডু',
            'lang_key'=>'langadu',
            'latitude_longitude'=>'22.988655,92.197683',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:59',
            'updated_at'=>'2018-03-19 07:29:59'
        ] );



        Upazila::create( [
            'upazila_id'=>149,
            'district_id'=>17,
            'name'=>'Naniarchar',
            'bn_name'=>'নানিয়ারচর',
            'lang_key'=>'naniarchar',
            'latitude_longitude'=>'22.848338,92.017567',
            'is_active'=>1,
            'ref_upazila_id'=>75,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:59',
            'updated_at'=>'2018-03-19 07:29:59'
        ] );



        Upazila::create( [
            'upazila_id'=>150,
            'district_id'=>17,
            'name'=>'Rajasthali',
            'bn_name'=>'রাজাস্থলি',
            'lang_key'=>'rajasthali',
            'latitude_longitude'=>'22.378352,92.276211',
            'is_active'=>1,
            'ref_upazila_id'=>78,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:29:59',
            'updated_at'=>'2018-03-19 07:29:59'
        ] );



        Upazila::create( [
            'upazila_id'=>151,
            'district_id'=>17,
            'name'=>'Rangamati Sadar',
            'bn_name'=>'রাঙ্গামাটি সদর',
            'lang_key'=>'rangamati_sadar',
            'latitude_longitude'=>'22.684066,92.113461',
            'is_active'=>1,
            'ref_upazila_id'=>87,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:30:00',
            'updated_at'=>'2018-03-19 07:30:00'
        ] );



        Upazila::create( [
            'upazila_id'=>152,
            'district_id'=>18,
            'name'=>'Adabor Thana',
            'bn_name'=>'আদাবর থানা',
            'lang_key'=>'adabor_thana',
            'latitude_longitude'=>'23.761899994,90.3496548195',
            'is_active'=>1,
            'ref_upazila_id'=>2,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:00',
            'updated_at'=>'2018-03-19 07:30:00'
        ] );



        Upazila::create( [
            'upazila_id'=>153,
            'district_id'=>18,
            'name'=>'Badda Thana',
            'bn_name'=>'বাড্ডা থানা',
            'lang_key'=>'badda_thana',
            'latitude_longitude'=>'23.7743951110,90.443336154',
            'is_active'=>1,
            'ref_upazila_id'=>4,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:01',
            'updated_at'=>'2018-03-19 07:30:01'
        ] );



        Upazila::create( [
            'upazila_id'=>154,
            'district_id'=>18,
            'name'=>'Bangshal Thana',
            'bn_name'=>'বঙ্গশাল থানা',
            'lang_key'=>'bangshal_thana',
            'latitude_longitude'=>'23.717179719143,90.406798215863',
            'is_active'=>1,
            'ref_upazila_id'=>5,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:01',
            'updated_at'=>'2018-03-19 07:30:01'
        ] );



        Upazila::create( [
            'upazila_id'=>155,
            'district_id'=>18,
            'name'=>'Biman Bandar Thana',
            'bn_name'=>'বিমানে বন্দর থানা',
            'lang_key'=>'biman_bandar_thana',
            'latitude_longitude'=>'23.841816237,90.4084339325',
            'is_active'=>1,
            'ref_upazila_id'=>6,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:01',
            'updated_at'=>'2018-03-19 07:30:01'
        ] );



        Upazila::create( [
            'upazila_id'=>156,
            'district_id'=>18,
            'name'=>'Cantonment Thana',
            'bn_name'=>'ক্যান্টনমেন্ট থানা',
            'lang_key'=>'cantonment_thana',
            'latitude_longitude'=>'23.824513,90.405598',
            'is_active'=>1,
            'ref_upazila_id'=>8,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:01',
            'updated_at'=>'2018-03-19 07:30:01'
        ] );



        Upazila::create( [
            'upazila_id'=>157,
            'district_id'=>18,
            'name'=>'Chak Bazar Thana',
            'bn_name'=>'চক বাজার থানা',
            'lang_key'=>'chak_bazar_thana',
            'latitude_longitude'=>'23.7131835661,90.395895667',
            'is_active'=>1,
            'ref_upazila_id'=>9,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:01',
            'updated_at'=>'2018-03-19 07:30:01'
        ] );



        Upazila::create( [
            'upazila_id'=>158,
            'district_id'=>18,
            'name'=>'Dakshinkhan Thana',
            'bn_name'=>'দক্ষিণখান থানা',
            'lang_key'=>'dakshinkhan_thana',
            'latitude_longitude'=>'23.85480591427,90.4317652377',
            'is_active'=>1,
            'ref_upazila_id'=>10,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:02',
            'updated_at'=>'2018-03-19 07:30:02'
        ] );



        Upazila::create( [
            'upazila_id'=>159,
            'district_id'=>18,
            'name'=>'Darus Salam Thana',
            'bn_name'=>'দারুস সালাম থানা',
            'lang_key'=>'darus_salam_thana',
            'latitude_longitude'=>'23.78469133330,90.3477275258',
            'is_active'=>1,
            'ref_upazila_id'=>11,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:02',
            'updated_at'=>'2018-03-19 07:30:02'
        ] );



        Upazila::create( [
            'upazila_id'=>160,
            'district_id'=>18,
            'name'=>'Demra Thana',
            'bn_name'=>'ডেমরা থানা',
            'lang_key'=>'demra_thana',
            'latitude_longitude'=>'23.721510,90.478076',
            'is_active'=>1,
            'ref_upazila_id'=>12,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:02',
            'updated_at'=>'2018-03-19 07:30:02'
        ] );



        Upazila::create( [
            'upazila_id'=>161,
            'district_id'=>18,
            'name'=>'Dhamrai',
            'bn_name'=>'ধামরাইয়ে',
            'lang_key'=>'dhamrai',
            'latitude_longitude'=>'23.945240,90.145316',
            'is_active'=>1,
            'ref_upazila_id'=>14,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:03',
            'updated_at'=>'2018-03-19 07:30:03'
        ] );



        Upazila::create( [
            'upazila_id'=>162,
            'district_id'=>18,
            'name'=>'Dhanmondi Thana',
            'bn_name'=>'ধানমন্ডি থানা',
            'lang_key'=>'dhanmondi_thana',
            'latitude_longitude'=>'23.7438393,90.375633945',
            'is_active'=>1,
            'ref_upazila_id'=>16,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:03',
            'updated_at'=>'2018-03-19 07:30:03'
        ] );



        Upazila::create( [
            'upazila_id'=>163,
            'district_id'=>18,
            'name'=>'Dohar',
            'bn_name'=>'দোহার',
            'lang_key'=>'dohar',
            'latitude_longitude'=>'23.618833,90.121742',
            'is_active'=>1,
            'ref_upazila_id'=>18,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:03',
            'updated_at'=>'2018-03-19 07:30:03'
        ] );



        Upazila::create( [
            'upazila_id'=>164,
            'district_id'=>18,
            'name'=>'Gendaria Thana',
            'bn_name'=>'গেন্ডারিয়া থানা',
            'lang_key'=>'gendaria_thana',
            'latitude_longitude'=>'23.70486686065,90.426432315500',
            'is_active'=>1,
            'ref_upazila_id'=>24,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:03',
            'updated_at'=>'2018-03-19 07:30:03'
        ] );



        Upazila::create( [
            'upazila_id'=>165,
            'district_id'=>18,
            'name'=>'Gulshan Thana',
            'bn_name'=>'গুলশান থানা',
            'lang_key'=>'gulshan_thana',
            'latitude_longitude'=>'23.793399,90.410778',
            'is_active'=>1,
            'ref_upazila_id'=>26,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:03',
            'updated_at'=>'2018-03-19 07:30:03'
        ] );



        Upazila::create( [
            'upazila_id'=>166,
            'district_id'=>18,
            'name'=>'Hazaribagh Thana',
            'bn_name'=>'হাজারীবাগ থানা',
            'lang_key'=>'hazaribagh_thana',
            'latitude_longitude'=>'23.734787,90.365204',
            'is_active'=>1,
            'ref_upazila_id'=>28,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:03',
            'updated_at'=>'2018-03-19 07:30:03'
        ] );



        Upazila::create( [
            'upazila_id'=>167,
            'district_id'=>18,
            'name'=>'Jatrabari Thana',
            'bn_name'=>'যাত্রাবাড়ী থানা',
            'lang_key'=>'jatrabari_thana',
            'latitude_longitude'=>'23.710622712234,90.4527851953',
            'is_active'=>1,
            'ref_upazila_id'=>29,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>168,
            'district_id'=>18,
            'name'=>'Kafrul Thana',
            'bn_name'=>'কাফরুল থানা',
            'lang_key'=>'kafrul_thana',
            'latitude_longitude'=>'23.80228329747,90.38514970606',
            'is_active'=>1,
            'ref_upazila_id'=>30,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>169,
            'district_id'=>18,
            'name'=>'Kadamtali Thana',
            'bn_name'=>'কাদামাটি থানা',
            'lang_key'=>'kadamtali_thana',
            'latitude_longitude'=>'23.68804772680,90.4542414585',
            'is_active'=>1,
            'ref_upazila_id'=>32,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>170,
            'district_id'=>18,
            'name'=>'Kalabagan Thana',
            'bn_name'=>'কালাবগান থানা',
            'lang_key'=>'kalabagan_thana',
            'latitude_longitude'=>'23.743522,90.388254',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>171,
            'district_id'=>18,
            'name'=>'Kamrangir Char Thana',
            'bn_name'=>'কামরঙ্গীর চর থানা',
            'lang_key'=>'kamrangir_char_thana',
            'latitude_longitude'=>'23.718714,90.367741',
            'is_active'=>1,
            'ref_upazila_id'=>34,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>172,
            'district_id'=>18,
            'name'=>'Khilgaon Thana',
            'bn_name'=>'খিলগাঁও থানা',
            'lang_key'=>'khilgaon_thana',
            'latitude_longitude'=>'23.76348109143,90.4679743687',
            'is_active'=>1,
            'ref_upazila_id'=>36,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>173,
            'district_id'=>18,
            'name'=>'Khilkhet Thana',
            'bn_name'=>'খিলক্ষেত থানা',
            'lang_key'=>'khilkhet_thana',
            'latitude_longitude'=>'23.825212102372355,90.45982240503554',
            'is_active'=>1,
            'ref_upazila_id'=>37,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>174,
            'district_id'=>18,
            'name'=>'Keraniganj',
            'bn_name'=>'কেরানীগঞ্জ',
            'lang_key'=>'keraniganj',
            'latitude_longitude'=>'23.6938043200,90.310649575',
            'is_active'=>1,
            'ref_upazila_id'=>38,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>175,
            'district_id'=>18,
            'name'=>'Kotwali Thana',
            'bn_name'=>'কোতয়ালী থানা',
            'lang_key'=>'kotwali_thana',
            'latitude_longitude'=>'23.70958211666,90.41132611432',
            'is_active'=>1,
            'ref_upazila_id'=>40,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>176,
            'district_id'=>18,
            'name'=>'Lalbagh Thana',
            'bn_name'=>'লালবাগ থানা',
            'lang_key'=>'lalbagh_thana',
            'latitude_longitude'=>'23.719083,90.386828',
            'is_active'=>1,
            'ref_upazila_id'=>42,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:04',
            'updated_at'=>'2018-03-19 07:30:04'
        ] );



        Upazila::create( [
            'upazila_id'=>177,
            'district_id'=>18,
            'name'=>'Mirpur Thana',
            'bn_name'=>'মিরপুর থানা',
            'lang_key'=>'mirpur_thana',
            'latitude_longitude'=>'23.79178666787,90.36420079257',
            'is_active'=>1,
            'ref_upazila_id'=>48,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:05',
            'updated_at'=>'2018-03-19 07:30:05'
        ] );



        Upazila::create( [
            'upazila_id'=>178,
            'district_id'=>18,
            'name'=>'Mohammadpur Thana',
            'bn_name'=>'মোহাম্মদপুর থানা',
            'lang_key'=>'mohammadpur_thana',
            'latitude_longitude'=>'23.75567900,90.3636561187',
            'is_active'=>1,
            'ref_upazila_id'=>50,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:05',
            'updated_at'=>'2018-03-19 07:30:05'
        ] );



        Upazila::create( [
            'upazila_id'=>179,
            'district_id'=>18,
            'name'=>'Motijheel Thana',
            'bn_name'=>'মতিঝিল থানা',
            'lang_key'=>'motijheel_thana',
            'latitude_longitude'=>'23.73179506,90.425454214',
            'is_active'=>1,
            'ref_upazila_id'=>54,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:05',
            'updated_at'=>'2018-03-19 07:30:05'
        ] );



        Upazila::create( [
            'upazila_id'=>180,
            'district_id'=>18,
            'name'=>'Nawabganj',
            'bn_name'=>'নবাবগঞ্জ',
            'lang_key'=>'nawabganj',
            'latitude_longitude'=>'25.431047, 89.088295',
            'is_active'=>1,
            'ref_upazila_id'=>62,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:05',
            'updated_at'=>'2018-03-19 07:30:05'
        ] );



        Upazila::create( [
            'upazila_id'=>181,
            'district_id'=>18,
            'name'=>'New Market Thana',
            'bn_name'=>'নতুন বাজার থানা',
            'lang_key'=>'new_market_thana',
            'latitude_longitude'=>'23.733159,90.386893',
            'is_active'=>1,
            'ref_upazila_id'=>63,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:05',
            'updated_at'=>'2018-03-19 07:30:05'
        ] );



        Upazila::create( [
            'upazila_id'=>182,
            'district_id'=>18,
            'name'=>'Pallabi Thana',
            'bn_name'=>'পল্লবী থানা',
            'lang_key'=>'pallabi_thana',
            'latitude_longitude'=>'23.82442693630,90.3695285207',
            'is_active'=>1,
            'ref_upazila_id'=>64,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:05',
            'updated_at'=>'2018-03-19 07:30:05'
        ] );



        Upazila::create( [
            'upazila_id'=>183,
            'district_id'=>18,
            'name'=>'Paltan Thana',
            'bn_name'=>'পল্টন থানা',
            'lang_key'=>'paltan_thana',
            'latitude_longitude'=>'23.736172,90.416189',
            'is_active'=>1,
            'ref_upazila_id'=>65,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:05',
            'updated_at'=>'2018-03-19 07:30:05'
        ] );



        Upazila::create( [
            'upazila_id'=>184,
            'district_id'=>18,
            'name'=>'Ramna Thana',
            'bn_name'=>'রমনা থানা',
            'lang_key'=>'ramna_thana',
            'latitude_longitude'=>'23.7544309199,90.4114229126',
            'is_active'=>1,
            'ref_upazila_id'=>66,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:05',
            'updated_at'=>'2018-03-19 07:30:05'
        ] );



        Upazila::create( [
            'upazila_id'=>185,
            'district_id'=>18,
            'name'=>'Rampura Thana',
            'bn_name'=>'রামপুরা থানা',
            'lang_key'=>'rampura_thana',
            'latitude_longitude'=>'23.76006998855,90.4231282239',
            'is_active'=>1,
            'ref_upazila_id'=>67,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:05',
            'updated_at'=>'2018-03-19 07:30:05'
        ] );



        Upazila::create( [
            'upazila_id'=>186,
            'district_id'=>18,
            'name'=>'Sabujbagh Thana',
            'bn_name'=>'সবুজবাগ থানা',
            'lang_key'=>'sabujbagh_thana',
            'latitude_longitude'=>'23.73178685149,90.4438992505',
            'is_active'=>1,
            'ref_upazila_id'=>68,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>187,
            'district_id'=>18,
            'name'=>'Savar',
            'bn_name'=>'সাভার',
            'lang_key'=>'savar',
            'latitude_longitude'=>'23.886945,90.287521',
            'is_active'=>1,
            'ref_upazila_id'=>72,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>188,
            'district_id'=>18,
            'name'=>'Shah Ali Thana',
            'bn_name'=>'শাহ আলী থানা',
            'lang_key'=>'shah_ali_thana',
            'latitude_longitude'=>'23.805506,90.348864',
            'is_active'=>1,
            'ref_upazila_id'=>74,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>189,
            'district_id'=>18,
            'name'=>'Shahbagh Thana',
            'bn_name'=>'শাহবাগ থানা',
            'lang_key'=>'shahbagh_thana',
            'latitude_longitude'=>'23.7291441225,90.403167391',
            'is_active'=>1,
            'ref_upazila_id'=>75,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>190,
            'district_id'=>18,
            'name'=>'Shyampur Thana',
            'bn_name'=>'শ্যামপুর থানা',
            'lang_key'=>'shyampur_thana',
            'latitude_longitude'=>'23.6945902745,90.4314991845',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>191,
            'district_id'=>18,
            'name'=>'Sher-E-Bangla Nagar Thana',
            'bn_name'=>'শেরেবাংলা নগর থানা',
            'lang_key'=>'sher-e-bangla_nagar_thana',
            'latitude_longitude'=>'23.7668543718,90.3791347991',
            'is_active'=>1,
            'ref_upazila_id'=>80,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>192,
            'district_id'=>18,
            'name'=>'Sutrapur Thana',
            'bn_name'=>'সুত্রাপুর থানা',
            'lang_key'=>'sutrapur_thana',
            'latitude_longitude'=>'23.713518,90.420650',
            'is_active'=>1,
            'ref_upazila_id'=>88,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>193,
            'district_id'=>18,
            'name'=>'Tejgaon Thana',
            'bn_name'=>'তেজগাঁও থানা',
            'lang_key'=>'tejgaon_thana',
            'latitude_longitude'=>'23.759848,90.390432',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>194,
            'district_id'=>18,
            'name'=>'Tejgaon Ind. Area Thana',
            'bn_name'=>'তেজগাঁও শিল্প এলাকা থানা',
            'lang_key'=>'tejgaon_ind-_area_thana',
            'latitude_longitude'=>'23.76419809430,90.4037891707',
            'is_active'=>1,
            'ref_upazila_id'=>92,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>195,
            'district_id'=>18,
            'name'=>'Turag Thana',
            'bn_name'=>'তুরাগ থানা',
            'lang_key'=>'turag_thana',
            'latitude_longitude'=>'23.862142412244634,90.36983329447',
            'is_active'=>1,
            'ref_upazila_id'=>93,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:06',
            'updated_at'=>'2018-03-19 07:30:06'
        ] );



        Upazila::create( [
            'upazila_id'=>196,
            'district_id'=>18,
            'name'=>'Uttara Thana',
            'bn_name'=>'উত্তরা থানা',
            'lang_key'=>'uttara_thana',
            'latitude_longitude'=>'23.868965647,90.39817973090',
            'is_active'=>1,
            'ref_upazila_id'=>95,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:07',
            'updated_at'=>'2018-03-19 07:30:07'
        ] );



        Upazila::create( [
            'upazila_id'=>197,
            'district_id'=>18,
            'name'=>'Uttar Khan Thana',
            'bn_name'=>'উত্তর খান থানা',
            'lang_key'=>'uttar_khan_thana',
            'latitude_longitude'=>'23.8775684647,90.445498147861',
            'is_active'=>1,
            'ref_upazila_id'=>96,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:07',
            'updated_at'=>'2018-03-19 07:30:07'
        ] );



        Upazila::create( [
            'upazila_id'=>198,
            'district_id'=>19,
            'name'=>'Alfadanga',
            'bn_name'=>'আলফাডাঙ্গা',
            'lang_key'=>'alfadanga',
            'latitude_longitude'=>'23.277783,89.690899',
            'is_active'=>1,
            'ref_upazila_id'=>3,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:07',
            'updated_at'=>'2018-03-19 07:30:07'
        ] );



        Upazila::create( [
            'upazila_id'=>199,
            'district_id'=>19,
            'name'=>'Bhanga',
            'bn_name'=>'ভাঙ্গা',
            'lang_key'=>'bhanga',
            'latitude_longitude'=>'23.389780,90.009256',
            'is_active'=>1,
            'ref_upazila_id'=>10,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:07',
            'updated_at'=>'2018-03-19 07:30:07'
        ] );



        Upazila::create( [
            'upazila_id'=>200,
            'district_id'=>19,
            'name'=>'Boalmari',
            'bn_name'=>'বোয়ালমারী',
            'lang_key'=>'boalmari',
            'latitude_longitude'=>'23.404985,89.666772',
            'is_active'=>1,
            'ref_upazila_id'=>18,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:07',
            'updated_at'=>'2018-03-19 07:30:07'
        ] );



        Upazila::create( [
            'upazila_id'=>201,
            'district_id'=>19,
            'name'=>'Char Bhadrasan',
            'bn_name'=>'চার ভদ্রাসন',
            'lang_key'=>'char_bhadrasan',
            'latitude_longitude'=>'23.603153,89.965407',
            'is_active'=>1,
            'ref_upazila_id'=>21,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:08',
            'updated_at'=>'2018-03-19 07:30:08'
        ] );



        Upazila::create( [
            'upazila_id'=>202,
            'district_id'=>19,
            'name'=>'Faridpur Sadar',
            'bn_name'=>'ফরিদপুর সদর',
            'lang_key'=>'faridpur_sadar',
            'latitude_longitude'=>'23.601239,89.810195',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:08',
            'updated_at'=>'2018-03-19 07:30:08'
        ] );



        Upazila::create( [
            'upazila_id'=>203,
            'district_id'=>19,
            'name'=>'Madhukhali',
            'bn_name'=>'মধুখালি',
            'lang_key'=>'madhukhali',
            'latitude_longitude'=>'23.541270,89.608094',
            'is_active'=>1,
            'ref_upazila_id'=>56,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:08',
            'updated_at'=>'2018-03-19 07:30:08'
        ] );



        Upazila::create( [
            'upazila_id'=>204,
            'district_id'=>19,
            'name'=>'Nagarkanda',
            'bn_name'=>'নগরকান্ড',
            'lang_key'=>'nagarkanda',
            'latitude_longitude'=>'23.456057,89.900199',
            'is_active'=>1,
            'ref_upazila_id'=>62,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:08',
            'updated_at'=>'2018-03-19 07:30:08'
        ] );



        Upazila::create( [
            'upazila_id'=>205,
            'district_id'=>19,
            'name'=>'Sadarpur',
            'bn_name'=>'সদরপুর',
            'lang_key'=>'sadarpur',
            'latitude_longitude'=>'23.499372,90.025340',
            'is_active'=>1,
            'ref_upazila_id'=>84,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:08',
            'updated_at'=>'2018-03-19 07:30:08'
        ] );



        Upazila::create( [
            'upazila_id'=>206,
            'district_id'=>19,
            'name'=>'Saltha',
            'bn_name'=>'সালথা',
            'lang_key'=>'saltha',
            'latitude_longitude'=>'23.447096230008,89.7901722802',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:08',
            'updated_at'=>'2018-03-19 07:30:08'
        ] );



        Upazila::create( [
            'upazila_id'=>207,
            'district_id'=>20,
            'name'=>'Gazipur Sadar',
            'bn_name'=>'গাজীপুর সদর',
            'lang_key'=>'gazipur_sadar',
            'latitude_longitude'=>'24.000974,90.405710',
            'is_active'=>1,
            'ref_upazila_id'=>30,
            'ref_district_id'=>33,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:09',
            'updated_at'=>'2018-03-19 07:30:09'
        ] );



        Upazila::create( [
            'upazila_id'=>208,
            'district_id'=>20,
            'name'=>'Kaliakair',
            'bn_name'=>'কালিয়াকৈর',
            'lang_key'=>'kaliakair',
            'latitude_longitude'=>'24.093547,90.273144',
            'is_active'=>1,
            'ref_upazila_id'=>32,
            'ref_district_id'=>33,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:09',
            'updated_at'=>'2018-03-19 07:30:09'
        ] );



        Upazila::create( [
            'upazila_id'=>209,
            'district_id'=>20,
            'name'=>'Kaliganj',
            'bn_name'=>'কালীগঞ্জ',
            'lang_key'=>'kaliganj',
            'latitude_longitude'=>'22.4661172530,89.103248756',
            'is_active'=>1,
            'ref_upazila_id'=>34,
            'ref_district_id'=>33,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:09',
            'updated_at'=>'2018-03-19 07:30:09'
        ] );



        Upazila::create( [
            'upazila_id'=>210,
            'district_id'=>20,
            'name'=>'Kapasia',
            'bn_name'=>'কাপাসিয়া',
            'lang_key'=>'kapasia',
            'latitude_longitude'=>'24.162902,90.611178',
            'is_active'=>1,
            'ref_upazila_id'=>36,
            'ref_district_id'=>33,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:09',
            'updated_at'=>'2018-03-19 07:30:09'
        ] );



        Upazila::create( [
            'upazila_id'=>211,
            'district_id'=>20,
            'name'=>'Sreepur',
            'bn_name'=>'শ্রীপুর',
            'lang_key'=>'sreepur',
            'latitude_longitude'=>'23.57365495779,89.413890541',
            'is_active'=>1,
            'ref_upazila_id'=>86,
            'ref_district_id'=>33,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:09',
            'updated_at'=>'2018-03-19 07:30:09'
        ] );



        Upazila::create( [
            'upazila_id'=>212,
            'district_id'=>21,
            'name'=>'Gopalganj Sadar',
            'bn_name'=>'গোপালগঞ্জ সদর',
            'lang_key'=>'gopalganj_sadar',
            'latitude_longitude'=>'23.045067,89.855546',
            'is_active'=>1,
            'ref_upazila_id'=>32,
            'ref_district_id'=>35,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>213,
            'district_id'=>21,
            'name'=>'Kashiani',
            'bn_name'=>'কাশিয়ানি',
            'lang_key'=>'kashiani',
            'latitude_longitude'=>'23.203974,89.787536',
            'is_active'=>1,
            'ref_upazila_id'=>43,
            'ref_district_id'=>35,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>214,
            'district_id'=>21,
            'name'=>'Kotalipara',
            'bn_name'=>'কোটালিপাড়া',
            'lang_key'=>'kotalipara',
            'latitude_longitude'=>'23.023465,90.022969',
            'is_active'=>1,
            'ref_upazila_id'=>51,
            'ref_district_id'=>35,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>215,
            'district_id'=>21,
            'name'=>'Muksudpur',
            'bn_name'=>'মুকসুদপুর',
            'lang_key'=>'muksudpur',
            'latitude_longitude'=>'23.264225,89.915895',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>35,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>216,
            'district_id'=>21,
            'name'=>'Tungipara',
            'bn_name'=>'টুঙ্গিপাড়া',
            'lang_key'=>'tungipara',
            'latitude_longitude'=>'22.926860,89.897794',
            'is_active'=>1,
            'ref_upazila_id'=>91,
            'ref_district_id'=>35,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>217,
            'district_id'=>22,
            'name'=>'Austagram',
            'bn_name'=>'অষ্টগ্রাম',
            'lang_key'=>'austagram',
            'latitude_longitude'=>'24.313656,91.102870',
            'is_active'=>1,
            'ref_upazila_id'=>2,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>218,
            'district_id'=>22,
            'name'=>'Bajitpur',
            'bn_name'=>'বাজিতপুর',
            'lang_key'=>'bajitpur',
            'latitude_longitude'=>'24.215276,90.950304',
            'is_active'=>1,
            'ref_upazila_id'=>6,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>219,
            'district_id'=>22,
            'name'=>'Bhairab',
            'bn_name'=>'ভৈরব',
            'lang_key'=>'bhairab',
            'latitude_longitude'=>'24.105492,90.984175',
            'is_active'=>1,
            'ref_upazila_id'=>11,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>220,
            'district_id'=>22,
            'name'=>'Hossainpur',
            'bn_name'=>'হোসেনপুর ',
            'lang_key'=>'hossainpur',
            'latitude_longitude'=>'24.441092,90.669273',
            'is_active'=>1,
            'ref_upazila_id'=>27,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>221,
            'district_id'=>22,
            'name'=>'Itna',
            'bn_name'=>'ইটনা',
            'lang_key'=>'itna',
            'latitude_longitude'=>'24.530163,91.095170',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>222,
            'district_id'=>22,
            'name'=>'Karimganj',
            'bn_name'=>'করিমগঞ্জ',
            'lang_key'=>'karimganj',
            'latitude_longitude'=>'24.446486,90.895563',
            'is_active'=>1,
            'ref_upazila_id'=>42,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>223,
            'district_id'=>22,
            'name'=>'Katiadi',
            'bn_name'=>'কতিয়াদি',
            'lang_key'=>'katiadi',
            'latitude_longitude'=>'24.297834,90.808835',
            'is_active'=>1,
            'ref_upazila_id'=>45,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>224,
            'district_id'=>22,
            'name'=>'Kishoreganj Sadar',
            'bn_name'=>'কিশোরগঞ্জ সদর',
            'lang_key'=>'kishoreganj_sadar',
            'latitude_longitude'=>'24.413938,90.785874',
            'is_active'=>1,
            'ref_upazila_id'=>49,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>225,
            'district_id'=>22,
            'name'=>'Kuliar Char',
            'bn_name'=>'কুলিয়ার চার',
            'lang_key'=>'kuliar_char',
            'latitude_longitude'=>'24.155788,90.881006',
            'is_active'=>1,
            'ref_upazila_id'=>54,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:10',
            'updated_at'=>'2018-03-19 07:30:10'
        ] );



        Upazila::create( [
            'upazila_id'=>226,
            'district_id'=>22,
            'name'=>'Mithamain',
            'bn_name'=>'মিঠামাইন',
            'lang_key'=>'mithamain',
            'latitude_longitude'=>'24.423166,91.106848',
            'is_active'=>1,
            'ref_upazila_id'=>59,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:11',
            'updated_at'=>'2018-03-19 07:30:11'
        ] );



        Upazila::create( [
            'upazila_id'=>227,
            'district_id'=>22,
            'name'=>'Nikli',
            'bn_name'=>'নিকলি',
            'lang_key'=>'nikli',
            'latitude_longitude'=>'24.327502,90.964832',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:11',
            'updated_at'=>'2018-03-19 07:30:11'
        ] );



        Upazila::create( [
            'upazila_id'=>228,
            'district_id'=>22,
            'name'=>'Pakundia',
            'bn_name'=>'পাকুন্ডা',
            'lang_key'=>'pakundia',
            'latitude_longitude'=>'24.309795,90.695440',
            'is_active'=>1,
            'ref_upazila_id'=>79,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:11',
            'updated_at'=>'2018-03-19 07:30:11'
        ] );



        Upazila::create( [
            'upazila_id'=>229,
            'district_id'=>22,
            'name'=>'Tarail',
            'bn_name'=>'তাড়াইল',
            'lang_key'=>'tarail',
            'latitude_longitude'=>'24.545452,90.892432',
            'is_active'=>1,
            'ref_upazila_id'=>92,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:11',
            'updated_at'=>'2018-03-19 07:30:11'
        ] );



        Upazila::create( [
            'upazila_id'=>230,
            'district_id'=>23,
            'name'=>'Kalkini',
            'bn_name'=>'কালকিনি',
            'lang_key'=>'kalkini',
            'latitude_longitude'=>'23.090745,90.264175',
            'is_active'=>1,
            'ref_upazila_id'=>40,
            'ref_district_id'=>54,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:11',
            'updated_at'=>'2018-03-19 07:30:11'
        ] );



        Upazila::create( [
            'upazila_id'=>231,
            'district_id'=>23,
            'name'=>'Madaripur Sadar',
            'bn_name'=>'মাদারীপুর সদর',
            'lang_key'=>'madaripur_sadar',
            'latitude_longitude'=>'23.206385,90.180361',
            'is_active'=>1,
            'ref_upazila_id'=>54,
            'ref_district_id'=>54,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:11',
            'updated_at'=>'2018-03-19 07:30:11'
        ] );



        Upazila::create( [
            'upazila_id'=>232,
            'district_id'=>23,
            'name'=>'Rajoir',
            'bn_name'=>'রাজইর',
            'lang_key'=>'rajoir',
            'latitude_longitude'=>'23.204987,90.049748',
            'is_active'=>1,
            'ref_upazila_id'=>80,
            'ref_district_id'=>54,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:11',
            'updated_at'=>'2018-03-19 07:30:11'
        ] );



        Upazila::create( [
            'upazila_id'=>233,
            'district_id'=>23,
            'name'=>'Shib Char',
            'bn_name'=>'শিব চার',
            'lang_key'=>'shib_char',
            'latitude_longitude'=>'23.382211,90.166886',
            'is_active'=>1,
            'ref_upazila_id'=>87,
            'ref_district_id'=>54,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:11',
            'updated_at'=>'2018-03-19 07:30:11'
        ] );



        Upazila::create( [
            'upazila_id'=>234,
            'district_id'=>24,
            'name'=>'Daulatpur',
            'bn_name'=>'দৌলতপুর',
            'lang_key'=>'daulatpur',
            'latitude_longitude'=>'24.025555,88.841467',
            'is_active'=>1,
            'ref_upazila_id'=>10,
            'ref_district_id'=>56,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>235,
            'district_id'=>24,
            'name'=>'Ghior',
            'bn_name'=>'ঘিওর',
            'lang_key'=>'ghior',
            'latitude_longitude'=>'23.86848388657,89.94123429199',
            'is_active'=>1,
            'ref_upazila_id'=>22,
            'ref_district_id'=>56,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>236,
            'district_id'=>24,
            'name'=>'Harirampur',
            'bn_name'=>'হরিরামপুর',
            'lang_key'=>'harirampur',
            'latitude_longitude'=>'23.762443,89.935603',
            'is_active'=>1,
            'ref_upazila_id'=>28,
            'ref_district_id'=>56,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>237,
            'district_id'=>24,
            'name'=>'Manikganj Sadar',
            'bn_name'=>'মানিকগঞ্জ সদর',
            'lang_key'=>'manikganj_sadar',
            'latitude_longitude'=>'23.845287,90.044792',
            'is_active'=>1,
            'ref_upazila_id'=>46,
            'ref_district_id'=>56,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>238,
            'district_id'=>24,
            'name'=>'Saturia',
            'bn_name'=>'সাঠুরিয়া',
            'lang_key'=>'saturia',
            'latitude_longitude'=>'23.964619,90.001692',
            'is_active'=>1,
            'ref_upazila_id'=>70,
            'ref_district_id'=>56,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>239,
            'district_id'=>24,
            'name'=>'Shibalaya',
            'bn_name'=>'শিবালয়',
            'lang_key'=>'shibalaya',
            'latitude_longitude'=>'23.81824044411,89.86570328613',
            'is_active'=>1,
            'ref_upazila_id'=>78,
            'ref_district_id'=>56,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>240,
            'district_id'=>24,
            'name'=>'Singair',
            'bn_name'=>'সিঙ্গাইর',
            'lang_key'=>'singair',
            'latitude_longitude'=>'23.788328,90.154256',
            'is_active'=>1,
            'ref_upazila_id'=>82,
            'ref_district_id'=>56,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>241,
            'district_id'=>25,
            'name'=>'Gazaria',
            'bn_name'=>'গজারিয়া',
            'lang_key'=>'gazaria',
            'latitude_longitude'=>'23.551956,90.641324',
            'is_active'=>1,
            'ref_upazila_id'=>24,
            'ref_district_id'=>59,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>242,
            'district_id'=>25,
            'name'=>'Lohajang',
            'bn_name'=>'লোহাজং',
            'lang_key'=>'lohajang',
            'latitude_longitude'=>'23.473801,90.320686',
            'is_active'=>1,
            'ref_upazila_id'=>44,
            'ref_district_id'=>59,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>243,
            'district_id'=>25,
            'name'=>'Munshiganj Sadar',
            'bn_name'=>'মুন্সিগঞ্জ সদর',
            'lang_key'=>'munshiganj_sadar',
            'latitude_longitude'=>'23.511282,90.528405',
            'is_active'=>1,
            'ref_upazila_id'=>56,
            'ref_district_id'=>59,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>244,
            'district_id'=>25,
            'name'=>'Serajdikhan',
            'bn_name'=>'সিরাজদিখান',
            'lang_key'=>'serajdikhan',
            'latitude_longitude'=>'23.593561,90.363833',
            'is_active'=>1,
            'ref_upazila_id'=>74,
            'ref_district_id'=>59,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:12',
            'updated_at'=>'2018-03-19 07:30:12'
        ] );



        Upazila::create( [
            'upazila_id'=>245,
            'district_id'=>25,
            'name'=>'Sreenagar',
            'bn_name'=>'শ্রীনগর',
            'lang_key'=>'sreenagar',
            'latitude_longitude'=>'23.556035,90.272574',
            'is_active'=>1,
            'ref_upazila_id'=>84,
            'ref_district_id'=>59,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>246,
            'district_id'=>25,
            'name'=>'Tongibari',
            'bn_name'=>'টঙ্গিবাড়ি',
            'lang_key'=>'tongibari',
            'latitude_longitude'=>'23.484958, 90.452582',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>59,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>247,
            'district_id'=>26,
            'name'=>'Araihazar',
            'bn_name'=>'আড়াইহাজার',
            'lang_key'=>'araihazar',
            'latitude_longitude'=>'23.776950,90.657795',
            'is_active'=>1,
            'ref_upazila_id'=>2,
            'ref_district_id'=>67,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>248,
            'district_id'=>26,
            'name'=>'Sonargaon',
            'bn_name'=>'সোনারগাঁও',
            'lang_key'=>'sonargaon',
            'latitude_longitude'=>'23.714803,90.608978',
            'is_active'=>1,
            'ref_upazila_id'=>4,
            'ref_district_id'=>67,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>249,
            'district_id'=>26,
            'name'=>'Bandar',
            'bn_name'=>'বান্দার',
            'lang_key'=>'bandar',
            'latitude_longitude'=>'23.637376,90.540687',
            'is_active'=>1,
            'ref_upazila_id'=>6,
            'ref_district_id'=>67,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>250,
            'district_id'=>26,
            'name'=>'Narayanganj Sadar',
            'bn_name'=>'নারায়ণগঞ্জ সদর',
            'lang_key'=>'narayanganj_sadar',
            'latitude_longitude'=>'23.639608,90.490219',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>67,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>251,
            'district_id'=>26,
            'name'=>'Rupganj',
            'bn_name'=>'রূপগঞ্জ',
            'lang_key'=>'rupganj',
            'latitude_longitude'=>'23.823112,90.542781',
            'is_active'=>1,
            'ref_upazila_id'=>68,
            'ref_district_id'=>67,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>252,
            'district_id'=>27,
            'name'=>'Belabo',
            'bn_name'=>'বেলাবো',
            'lang_key'=>'belabo',
            'latitude_longitude'=>'24.088963,90.853476',
            'is_active'=>1,
            'ref_upazila_id'=>7,
            'ref_district_id'=>68,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>253,
            'district_id'=>27,
            'name'=>'Manohardi',
            'bn_name'=>'মনোহরদী',
            'lang_key'=>'manohardi',
            'latitude_longitude'=>'24.168623,90.729569',
            'is_active'=>1,
            'ref_upazila_id'=>52,
            'ref_district_id'=>68,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>254,
            'district_id'=>27,
            'name'=>'Narsingdi Sadar',
            'bn_name'=>'নরসিংদী সদর',
            'lang_key'=>'narsingdi_sadar',
            'latitude_longitude'=>'23.875921,90.684550',
            'is_active'=>1,
            'ref_upazila_id'=>60,
            'ref_district_id'=>68,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>255,
            'district_id'=>27,
            'name'=>'Palash',
            'bn_name'=>'পলাশ',
            'lang_key'=>'palash',
            'latitude_longitude'=>'23.961011,90.660454',
            'is_active'=>1,
            'ref_upazila_id'=>63,
            'ref_district_id'=>68,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:13',
            'updated_at'=>'2018-03-19 07:30:13'
        ] );



        Upazila::create( [
            'upazila_id'=>256,
            'district_id'=>27,
            'name'=>'Roypura',
            'bn_name'=>'রায়পুরা',
            'lang_key'=>'roypura',
            'latitude_longitude'=>'23.987332,90.864743',
            'is_active'=>1,
            'ref_upazila_id'=>64,
            'ref_district_id'=>68,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:14',
            'updated_at'=>'2018-03-19 07:30:14'
        ] );



        Upazila::create( [
            'upazila_id'=>257,
            'district_id'=>27,
            'name'=>'Shibpur',
            'bn_name'=>'শিবপুর',
            'lang_key'=>'shibpur',
            'latitude_longitude'=>'24.028648,90.762882',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>68,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:14',
            'updated_at'=>'2018-03-19 07:30:14'
        ] );



        Upazila::create( [
            'upazila_id'=>258,
            'district_id'=>28,
            'name'=>'Baliakandi',
            'bn_name'=>'বালিয়াকান্দি',
            'lang_key'=>'baliakandi',
            'latitude_longitude'=>'23.659769,89.547669',
            'is_active'=>1,
            'ref_upazila_id'=>7,
            'ref_district_id'=>82,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:14',
            'updated_at'=>'2018-03-19 07:30:14'
        ] );



        Upazila::create( [
            'upazila_id'=>259,
            'district_id'=>28,
            'name'=>'Goalanda',
            'bn_name'=>'গোয়ালন্দ ঘাট',
            'lang_key'=>'goalanda',
            'latitude_longitude'=>'23.726395,89.755107',
            'is_active'=>1,
            'ref_upazila_id'=>29,
            'ref_district_id'=>82,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:14',
            'updated_at'=>'2018-03-19 07:30:14'
        ] );



        Upazila::create( [
            'upazila_id'=>260,
            'district_id'=>28,
            'name'=>'Kalukhali',
            'bn_name'=>'কালুখালি',
            'lang_key'=>'kalukhali',
            'latitude_longitude'=>'23.765463889827,89.4894215478',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>82,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:14',
            'updated_at'=>'2018-03-19 07:30:14'
        ] );



        Upazila::create( [
            'upazila_id'=>261,
            'district_id'=>28,
            'name'=>'Pangsha',
            'bn_name'=>'পাংশা',
            'lang_key'=>'pangsha',
            'latitude_longitude'=>'23.7993941353,89.3768116845',
            'is_active'=>1,
            'ref_upazila_id'=>73,
            'ref_district_id'=>82,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:14',
            'updated_at'=>'2018-03-19 07:30:14'
        ] );



        Upazila::create( [
            'upazila_id'=>262,
            'district_id'=>28,
            'name'=>'Rajbari Sadar',
            'bn_name'=>'রাজবাড়ি সদর',
            'lang_key'=>'rajbari_sadar',
            'latitude_longitude'=>'23.710204,89.664218',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>82,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:15',
            'updated_at'=>'2018-03-19 07:30:15'
        ] );



        Upazila::create( [
            'upazila_id'=>263,
            'district_id'=>29,
            'name'=>'Bhedarganj',
            'bn_name'=>'ভেদারগঞ্জ',
            'lang_key'=>'bhedarganj',
            'latitude_longitude'=>'23.215935,90.515573',
            'is_active'=>1,
            'ref_upazila_id'=>14,
            'ref_district_id'=>86,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:15',
            'updated_at'=>'2018-03-19 07:30:15'
        ] );



        Upazila::create( [
            'upazila_id'=>264,
            'district_id'=>29,
            'name'=>'Damudya',
            'bn_name'=>'দামুদিয়া',
            'lang_key'=>'damudya',
            'latitude_longitude'=>'23.145488,90.415697',
            'is_active'=>1,
            'ref_upazila_id'=>25,
            'ref_district_id'=>86,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:15',
            'updated_at'=>'2018-03-19 07:30:15'
        ] );



        Upazila::create( [
            'upazila_id'=>265,
            'district_id'=>29,
            'name'=>'Gosairhat',
            'bn_name'=>'গোসাইর হাট ',
            'lang_key'=>'gosairhat',
            'latitude_longitude'=>'23.0660621433,90.46857804199',
            'is_active'=>1,
            'ref_upazila_id'=>36,
            'ref_district_id'=>86,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:15',
            'updated_at'=>'2018-03-19 07:30:15'
        ] );



        Upazila::create( [
            'upazila_id'=>266,
            'district_id'=>29,
            'name'=>'Naria',
            'bn_name'=>'নড়িয়া',
            'lang_key'=>'naria',
            'latitude_longitude'=>'23.2819470110,90.4287526025',
            'is_active'=>1,
            'ref_upazila_id'=>65,
            'ref_district_id'=>86,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:15',
            'updated_at'=>'2018-03-19 07:30:15'
        ] );



        Upazila::create( [
            'upazila_id'=>267,
            'district_id'=>29,
            'name'=>'Shariatpur Sadar',
            'bn_name'=>'শরীয়তপুর সদর ',
            'lang_key'=>'shariatpur_sadar',
            'latitude_longitude'=>'23.231079,90.324791',
            'is_active'=>1,
            'ref_upazila_id'=>69,
            'ref_district_id'=>86,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:15',
            'updated_at'=>'2018-03-19 07:30:15'
        ] );



        Upazila::create( [
            'upazila_id'=>268,
            'district_id'=>29,
            'name'=>'Zanjira',
            'bn_name'=>'জানজিরা',
            'lang_key'=>'zanjira',
            'latitude_longitude'=>'23.348153,90.300306',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>86,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:15',
            'updated_at'=>'2018-03-19 07:30:15'
        ] );



        Upazila::create( [
            'upazila_id'=>269,
            'district_id'=>30,
            'name'=>'Basail',
            'bn_name'=>'বসাইল',
            'lang_key'=>'basail',
            'latitude_longitude'=>'24.233594,90.051131',
            'is_active'=>1,
            'ref_upazila_id'=>9,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:16',
            'updated_at'=>'2018-03-19 07:30:16'
        ] );



        Upazila::create( [
            'upazila_id'=>270,
            'district_id'=>30,
            'name'=>'Bhuapur',
            'bn_name'=>'ভুয়াপুর',
            'lang_key'=>'bhuapur',
            'latitude_longitude'=>'24.470301,89.802426',
            'is_active'=>1,
            'ref_upazila_id'=>19,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:16',
            'updated_at'=>'2018-03-19 07:30:16'
        ] );



        Upazila::create( [
            'upazila_id'=>271,
            'district_id'=>30,
            'name'=>'Delduar',
            'bn_name'=>'দেলদুয়ার',
            'lang_key'=>'delduar',
            'latitude_longitude'=>'24.146092,89.938886',
            'is_active'=>1,
            'ref_upazila_id'=>23,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:16',
            'updated_at'=>'2018-03-19 07:30:16'
        ] );



        Upazila::create( [
            'upazila_id'=>272,
            'district_id'=>30,
            'name'=>'Dhanbari',
            'bn_name'=>'ধানবাড়ি',
            'lang_key'=>'dhanbari',
            'latitude_longitude'=>'24.68093874611,89.94123429199',
            'is_active'=>1,
            'ref_upazila_id'=>25,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:16',
            'updated_at'=>'2018-03-19 07:30:16'
        ] );



        Upazila::create( [
            'upazila_id'=>273,
            'district_id'=>30,
            'name'=>'Ghatail',
            'bn_name'=>'ঘাটাইল',
            'lang_key'=>'ghatail',
            'latitude_longitude'=>'24.473891,90.044899',
            'is_active'=>1,
            'ref_upazila_id'=>28,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:16',
            'updated_at'=>'2018-03-19 07:30:16'
        ] );



        Upazila::create( [
            'upazila_id'=>274,
            'district_id'=>30,
            'name'=>'Gopalpur',
            'bn_name'=>'গোপালপুর',
            'lang_key'=>'gopalpur',
            'latitude_longitude'=>'24.576417,89.903137',
            'is_active'=>1,
            'ref_upazila_id'=>38,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:16',
            'updated_at'=>'2018-03-19 07:30:16'
        ] );



        Upazila::create( [
            'upazila_id'=>275,
            'district_id'=>30,
            'name'=>'Kalihati',
            'bn_name'=>'কালিহাতি',
            'lang_key'=>'kalihati',
            'latitude_longitude'=>'24.347111,89.971449',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:16',
            'updated_at'=>'2018-03-19 07:30:16'
        ] );



        Upazila::create( [
            'upazila_id'=>276,
            'district_id'=>30,
            'name'=>'Madhupur',
            'bn_name'=>'মধুপুর',
            'lang_key'=>'madhupur',
            'latitude_longitude'=>'24.643240,90.051433',
            'is_active'=>1,
            'ref_upazila_id'=>57,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:16',
            'updated_at'=>'2018-03-19 07:30:16'
        ] );



        Upazila::create( [
            'upazila_id'=>277,
            'district_id'=>30,
            'name'=>'Mirzapur',
            'bn_name'=>'মির্জাপুর',
            'lang_key'=>'mirzapur',
            'latitude_longitude'=>'24.112009,90.121417',
            'is_active'=>1,
            'ref_upazila_id'=>66,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:16',
            'updated_at'=>'2018-03-19 07:30:16'
        ] );



        Upazila::create( [
            'upazila_id'=>278,
            'district_id'=>30,
            'name'=>'Nagarpur',
            'bn_name'=>'নগরপুর',
            'lang_key'=>'nagarpur',
            'latitude_longitude'=>'24.058624,89.866763',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>279,
            'district_id'=>30,
            'name'=>'Sakhipur',
            'bn_name'=>'সখিপুর',
            'lang_key'=>'sakhipur',
            'latitude_longitude'=>'24.317155,90.171907',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>280,
            'district_id'=>30,
            'name'=>'Tangail Sadar',
            'bn_name'=>'টাঙ্গাইল সদর',
            'lang_key'=>'tangail_sadar',
            'latitude_longitude'=>'24.259811,89.863238',
            'is_active'=>1,
            'ref_upazila_id'=>95,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>281,
            'district_id'=>31,
            'name'=>'Bagerhat Sadar',
            'bn_name'=>'বাগেরহাট সদর',
            'lang_key'=>'bagerhat_sadar',
            'latitude_longitude'=>'22.659529,89.774608',
            'is_active'=>1,
            'ref_upazila_id'=>8,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>282,
            'district_id'=>31,
            'name'=>'Chitalmari',
            'bn_name'=>'চিতলমাড়ি',
            'lang_key'=>'chitalmari',
            'latitude_longitude'=>'22.820094,89.877517',
            'is_active'=>1,
            'ref_upazila_id'=>14,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>283,
            'district_id'=>31,
            'name'=>'Fakirhat',
            'bn_name'=>'ফকিরহাট',
            'lang_key'=>'fakirhat',
            'latitude_longitude'=>'22.750296,89.687831',
            'is_active'=>1,
            'ref_upazila_id'=>34,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>284,
            'district_id'=>31,
            'name'=>'Kachua',
            'bn_name'=>'কচুয়া',
            'lang_key'=>'kachua',
            'latitude_longitude'=>'22.625116,89.869942',
            'is_active'=>1,
            'ref_upazila_id'=>38,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>285,
            'district_id'=>31,
            'name'=>'Mollahat',
            'bn_name'=>'মোল্লাহাট ',
            'lang_key'=>'mollahat',
            'latitude_longitude'=>'22.898031,89.784197',
            'is_active'=>1,
            'ref_upazila_id'=>56,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>286,
            'district_id'=>31,
            'name'=>'Mongla',
            'bn_name'=>'মংলা',
            'lang_key'=>'mongla',
            'latitude_longitude'=>'22.153476,89.629873',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>287,
            'district_id'=>31,
            'name'=>'Morrelganj',
            'bn_name'=>'মরেলগঞ্জ',
            'lang_key'=>'morrelganj',
            'latitude_longitude'=>'22.495439,89.836588',
            'is_active'=>1,
            'ref_upazila_id'=>60,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:17',
            'updated_at'=>'2018-03-19 07:30:17'
        ] );



        Upazila::create( [
            'upazila_id'=>288,
            'district_id'=>31,
            'name'=>'Rampal',
            'bn_name'=>'রামপাল',
            'lang_key'=>'rampal',
            'latitude_longitude'=>'22.605260,89.659432',
            'is_active'=>1,
            'ref_upazila_id'=>73,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:18',
            'updated_at'=>'2018-03-19 07:30:18'
        ] );



        Upazila::create( [
            'upazila_id'=>289,
            'district_id'=>31,
            'name'=>'Sarankhola',
            'bn_name'=>'স্মরণখোলা',
            'lang_key'=>'sarankhola',
            'latitude_longitude'=>'22.20948457602,89.797267301757',
            'is_active'=>1,
            'ref_upazila_id'=>77,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:18',
            'updated_at'=>'2018-03-19 07:30:18'
        ] );



        Upazila::create( [
            'upazila_id'=>290,
            'district_id'=>32,
            'name'=>'Alamdanga',
            'bn_name'=>'আলমডাঙ্গা',
            'lang_key'=>'alamdanga',
            'latitude_longitude'=>'23.744740,88.898673',
            'is_active'=>1,
            'ref_upazila_id'=>7,
            'ref_district_id'=>18,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:18',
            'updated_at'=>'2018-03-19 07:30:18'
        ] );



        Upazila::create( [
            'upazila_id'=>291,
            'district_id'=>32,
            'name'=>'Chuadanga Sadar',
            'bn_name'=>'চুয়াডাঙ্গা সদর',
            'lang_key'=>'chuadanga_sadar',
            'latitude_longitude'=>'23.579855,88.901978',
            'is_active'=>1,
            'ref_upazila_id'=>23,
            'ref_district_id'=>18,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:18',
            'updated_at'=>'2018-03-19 07:30:18'
        ] );



        Upazila::create( [
            'upazila_id'=>292,
            'district_id'=>32,
            'name'=>'Damurhuda',
            'bn_name'=>'দামুরহুদা',
            'lang_key'=>'damurhuda',
            'latitude_longitude'=>'23.610362,88.740273',
            'is_active'=>1,
            'ref_upazila_id'=>31,
            'ref_district_id'=>18,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:18',
            'updated_at'=>'2018-03-19 07:30:18'
        ] );



        Upazila::create( [
            'upazila_id'=>293,
            'district_id'=>32,
            'name'=>'Jiban Nagar',
            'bn_name'=>'জীবন নগর',
            'lang_key'=>'jiban_nagar',
            'latitude_longitude'=>'23.451872,88.859028',
            'is_active'=>1,
            'ref_upazila_id'=>55,
            'ref_district_id'=>18,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:18',
            'updated_at'=>'2018-03-19 07:30:18'
        ] );



        Upazila::create( [
            'upazila_id'=>294,
            'district_id'=>33,
            'name'=>'Abhaynagar',
            'bn_name'=>'অভয়নগর',
            'lang_key'=>'abhaynagar',
            'latitude_longitude'=>'23.039724,89.375450',
            'is_active'=>1,
            'ref_upazila_id'=>4,
            'ref_district_id'=>41,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:18',
            'updated_at'=>'2018-03-19 07:30:18'
        ] );



        Upazila::create( [
            'upazila_id'=>295,
            'district_id'=>33,
            'name'=>'Bagherpara',
            'bn_name'=>'বাঘের পাড়া ',
            'lang_key'=>'bagherpara',
            'latitude_longitude'=>'23.246260,89.355378',
            'is_active'=>1,
            'ref_upazila_id'=>9,
            'ref_district_id'=>41,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>296,
            'district_id'=>33,
            'name'=>'Chaugachha Paurashava',
            'bn_name'=>'চৌগাছা পৌরসভা',
            'lang_key'=>'chaugachha_paurashava',
            'latitude_longitude'=>'23.273577,89.025187',
            'is_active'=>1,
            'ref_upazila_id'=>11,
            'ref_district_id'=>41,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>297,
            'district_id'=>33,
            'name'=>'Jhikargachha',
            'bn_name'=>'ঝিকরগাছা',
            'lang_key'=>'jhikargachha',
            'latitude_longitude'=>'23.105729,89.051859',
            'is_active'=>1,
            'ref_upazila_id'=>23,
            'ref_district_id'=>41,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>298,
            'district_id'=>33,
            'name'=>'Keshabpur',
            'bn_name'=>'কেশবপুর',
            'lang_key'=>'keshabpur',
            'latitude_longitude'=>'22.884758,89.228207',
            'is_active'=>1,
            'ref_upazila_id'=>38,
            'ref_district_id'=>41,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>299,
            'district_id'=>33,
            'name'=>'Jessore Sadar',
            'bn_name'=>'যশোর সদর',
            'lang_key'=>'jessore_sadar',
            'latitude_longitude'=>'23.194117,89.214294',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>41,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>300,
            'district_id'=>33,
            'name'=>'Manirampur',
            'bn_name'=>'মনিরামপুর ',
            'lang_key'=>'manirampur',
            'latitude_longitude'=>'23.011478,89.206870',
            'is_active'=>1,
            'ref_upazila_id'=>61,
            'ref_district_id'=>41,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>301,
            'district_id'=>33,
            'name'=>'Sharsha',
            'bn_name'=>'সারশা',
            'lang_key'=>'sharsha',
            'latitude_longitude'=>'23.073473,88.940215',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>41,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>302,
            'district_id'=>34,
            'name'=>'Harinakundu',
            'bn_name'=>'হরিণাকুন্ডু',
            'lang_key'=>'harinakundu',
            'latitude_longitude'=>'23.654045,89.080119',
            'is_active'=>1,
            'ref_upazila_id'=>14,
            'ref_district_id'=>44,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>303,
            'district_id'=>34,
            'name'=>'Jhenaidah Sadar',
            'bn_name'=>'ঝিনাইদহ সদর',
            'lang_key'=>'jhenaidah_sadar',
            'latitude_longitude'=>'23.520088,89.141789',
            'is_active'=>1,
            'ref_upazila_id'=>19,
            'ref_district_id'=>44,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>304,
            'district_id'=>34,
            'name'=>'Kaliganj',
            'bn_name'=>'কালীগঞ্জ',
            'lang_key'=>'kaliganj',
            'latitude_longitude'=>'22.4661172530,89.103248756',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>44,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>305,
            'district_id'=>34,
            'name'=>'Kotchandpur',
            'bn_name'=>'কোট চাঁদপুর ',
            'lang_key'=>'kotchandpur',
            'latitude_longitude'=>'23.456174,89.001378',
            'is_active'=>1,
            'ref_upazila_id'=>42,
            'ref_district_id'=>44,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>306,
            'district_id'=>34,
            'name'=>'Maheshpur',
            'bn_name'=>'মহেশপুর',
            'lang_key'=>'maheshpur',
            'latitude_longitude'=>'23.325819,88.854728',
            'is_active'=>1,
            'ref_upazila_id'=>71,
            'ref_district_id'=>44,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:19',
            'updated_at'=>'2018-03-19 07:30:19'
        ] );



        Upazila::create( [
            'upazila_id'=>307,
            'district_id'=>34,
            'name'=>'Shailkupa',
            'bn_name'=>'শৈলকুপা',
            'lang_key'=>'shailkupa',
            'latitude_longitude'=>'23.662741,89.245193',
            'is_active'=>1,
            'ref_upazila_id'=>80,
            'ref_district_id'=>44,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:20',
            'updated_at'=>'2018-03-19 07:30:20'
        ] );



        Upazila::create( [
            'upazila_id'=>308,
            'district_id'=>35,
            'name'=>'Batiaghata',
            'bn_name'=>'বাটিয়াঘাটা ',
            'lang_key'=>'batiaghata',
            'latitude_longitude'=>'22.741299,89.530494',
            'is_active'=>1,
            'ref_upazila_id'=>12,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:20',
            'updated_at'=>'2018-03-19 07:30:20'
        ] );



        Upazila::create( [
            'upazila_id'=>309,
            'district_id'=>35,
            'name'=>'Dacope',
            'bn_name'=>'ডাকপে',
            'lang_key'=>'dacope',
            'latitude_longitude'=>'22.420244,89.528569',
            'is_active'=>1,
            'ref_upazila_id'=>17,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:20',
            'updated_at'=>'2018-03-19 07:30:20'
        ] );



        Upazila::create( [
            'upazila_id'=>310,
            'district_id'=>35,
            'name'=>'Daulatpur Thana',
            'bn_name'=>'দৌলতপুর থানা',
            'lang_key'=>'daulatpur_thana',
            'latitude_longitude'=>'22.8766912199,89.5078346982',
            'is_active'=>1,
            'ref_upazila_id'=>21,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:20',
            'updated_at'=>'2018-03-19 07:30:20'
        ] );



        Upazila::create( [
            'upazila_id'=>311,
            'district_id'=>35,
            'name'=>'Dumuria',
            'bn_name'=>'ডুমুরিয়া',
            'lang_key'=>'dumuria',
            'latitude_longitude'=>'22.790764,89.404323',
            'is_active'=>1,
            'ref_upazila_id'=>30,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:20',
            'updated_at'=>'2018-03-19 07:30:20'
        ] );



        Upazila::create( [
            'upazila_id'=>312,
            'district_id'=>35,
            'name'=>'Dighalia',
            'bn_name'=>'দিঘলিয়া',
            'lang_key'=>'dighalia',
            'latitude_longitude'=>'22.903820,89.537026',
            'is_active'=>1,
            'ref_upazila_id'=>40,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:20',
            'updated_at'=>'2018-03-19 07:30:20'
        ] );



        Upazila::create( [
            'upazila_id'=>313,
            'district_id'=>35,
            'name'=>'Khalishpur Thana',
            'bn_name'=>'খালিশপুর থানা',
            'lang_key'=>'khalishpur_thana',
            'latitude_longitude'=>'22.8494851279,89.5366738095',
            'is_active'=>1,
            'ref_upazila_id'=>45,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:21',
            'updated_at'=>'2018-03-19 07:30:21'
        ] );



        Upazila::create( [
            'upazila_id'=>314,
            'district_id'=>35,
            'name'=>'Khan Jahan Ali Thana',
            'bn_name'=>'খান জাহান আলী থানা',
            'lang_key'=>'khan_jahan_ali_thana',
            'latitude_longitude'=>'22.9184388042,89.4872353330',
            'is_active'=>1,
            'ref_upazila_id'=>48,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:21',
            'updated_at'=>'2018-03-19 07:30:21'
        ] );



        Upazila::create( [
            'upazila_id'=>315,
            'district_id'=>35,
            'name'=>'Khulna Sadar Thana',
            'bn_name'=>'খুলনা সদর থানা',
            'lang_key'=>'khulna_sadar_thana',
            'latitude_longitude'=>'22.8051844971,89.5696327939',
            'is_active'=>1,
            'ref_upazila_id'=>51,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:21',
            'updated_at'=>'2018-03-19 07:30:21'
        ] );



        Upazila::create( [
            'upazila_id'=>316,
            'district_id'=>35,
            'name'=>'Koyra',
            'bn_name'=>'কয়ড়া',
            'lang_key'=>'koyra',
            'latitude_longitude'=>'22.180766,89.397272',
            'is_active'=>1,
            'ref_upazila_id'=>53,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:21',
            'updated_at'=>'2018-03-19 07:30:21'
        ] );



        Upazila::create( [
            'upazila_id'=>317,
            'district_id'=>35,
            'name'=>'Paikgachha',
            'bn_name'=>'পাইকগাছা',
            'lang_key'=>'paikgachha',
            'latitude_longitude'=>'22.602164,89.346988',
            'is_active'=>1,
            'ref_upazila_id'=>64,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:21',
            'updated_at'=>'2018-03-19 07:30:21'
        ] );



        Upazila::create( [
            'upazila_id'=>318,
            'district_id'=>35,
            'name'=>'Phultala',
            'bn_name'=>'ফুলতলা',
            'lang_key'=>'phultala',
            'latitude_longitude'=>'22.954188,89.447355',
            'is_active'=>1,
            'ref_upazila_id'=>69,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:21',
            'updated_at'=>'2018-03-19 07:30:21'
        ] );



        Upazila::create( [
            'upazila_id'=>319,
            'district_id'=>35,
            'name'=>'Rupsa',
            'bn_name'=>'রূপসা',
            'lang_key'=>'rupsa',
            'latitude_longitude'=>'22.8001206501,89.6300575986',
            'is_active'=>1,
            'ref_upazila_id'=>75,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:21',
            'updated_at'=>'2018-03-19 07:30:21'
        ] );



        Upazila::create( [
            'upazila_id'=>320,
            'district_id'=>35,
            'name'=>'Sonadanga Thana',
            'bn_name'=>'সোনাডাঙ্গা থানা',
            'lang_key'=>'sonadanga_thana',
            'latitude_longitude'=>'22.8191091059,89.5449135556',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:21',
            'updated_at'=>'2018-03-19 07:30:21'
        ] );



        Upazila::create( [
            'upazila_id'=>321,
            'district_id'=>35,
            'name'=>'Terokhada',
            'bn_name'=>'তেরোখাদা',
            'lang_key'=>'terokhada',
            'latitude_longitude'=>'22.923499,89.642426',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:21',
            'updated_at'=>'2018-03-19 07:30:21'
        ] );



        Upazila::create( [
            'upazila_id'=>322,
            'district_id'=>36,
            'name'=>'Bheramara',
            'bn_name'=>'ভেরামারা',
            'lang_key'=>'bheramara',
            'latitude_longitude'=>'24.064974,88.965448',
            'is_active'=>1,
            'ref_upazila_id'=>15,
            'ref_district_id'=>50,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:22',
            'updated_at'=>'2018-03-19 07:30:22'
        ] );



        Upazila::create( [
            'upazila_id'=>323,
            'district_id'=>36,
            'name'=>'Daulatpur',
            'bn_name'=>'দৌলতপুর',
            'lang_key'=>'daulatpur',
            'latitude_longitude'=>'24.025555,88.841467',
            'is_active'=>1,
            'ref_upazila_id'=>39,
            'ref_district_id'=>50,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:22',
            'updated_at'=>'2018-03-19 07:30:22'
        ] );



        Upazila::create( [
            'upazila_id'=>324,
            'district_id'=>36,
            'name'=>'Khoksa',
            'bn_name'=>'খোকসা',
            'lang_key'=>'khoksa',
            'latitude_longitude'=>'23.792830,89.296207',
            'is_active'=>1,
            'ref_upazila_id'=>63,
            'ref_district_id'=>50,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:22',
            'updated_at'=>'2018-03-19 07:30:22'
        ] );



        Upazila::create( [
            'upazila_id'=>325,
            'district_id'=>36,
            'name'=>'Kumarkhali',
            'bn_name'=>'কুমারখালি',
            'lang_key'=>'kumarkhali',
            'latitude_longitude'=>'23.860554,89.238418',
            'is_active'=>1,
            'ref_upazila_id'=>71,
            'ref_district_id'=>50,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:22',
            'updated_at'=>'2018-03-19 07:30:22'
        ] );



        Upazila::create( [
            'upazila_id'=>326,
            'district_id'=>36,
            'name'=>'Kushtia Sadar',
            'bn_name'=>'কুষ্টিয়া সদর',
            'lang_key'=>'kushtia_sadar',
            'latitude_longitude'=>'23.825374,89.071225',
            'is_active'=>1,
            'ref_upazila_id'=>79,
            'ref_district_id'=>50,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:23',
            'updated_at'=>'2018-03-19 07:30:23'
        ] );



        Upazila::create( [
            'upazila_id'=>327,
            'district_id'=>36,
            'name'=>'Mirpur',
            'bn_name'=>'মিরপুর',
            'lang_key'=>'mirpur',
            'latitude_longitude'=>'23.899383,88.989621',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>50,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:23',
            'updated_at'=>'2018-03-19 07:30:23'
        ] );



        Upazila::create( [
            'upazila_id'=>328,
            'district_id'=>37,
            'name'=>'Magura Sadar',
            'bn_name'=>'মাগুরা সদর',
            'lang_key'=>'magura_sadar',
            'latitude_longitude'=>'23.455256,89.413314',
            'is_active'=>1,
            'ref_upazila_id'=>57,
            'ref_district_id'=>55,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:23',
            'updated_at'=>'2018-03-19 07:30:23'
        ] );



        Upazila::create( [
            'upazila_id'=>329,
            'district_id'=>37,
            'name'=>'Mohammadpur',
            'bn_name'=>'মোহাম্মাদপুর',
            'lang_key'=>'mohammadpur',
            'latitude_longitude'=>'23.403704,89.551646',
            'is_active'=>1,
            'ref_upazila_id'=>66,
            'ref_district_id'=>55,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:23',
            'updated_at'=>'2018-03-19 07:30:23'
        ] );



        Upazila::create( [
            'upazila_id'=>330,
            'district_id'=>37,
            'name'=>'Shalikha',
            'bn_name'=>'শালিখা',
            'lang_key'=>'shalikha',
            'latitude_longitude'=>'23.357918,89.322895',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>55,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:23',
            'updated_at'=>'2018-03-19 07:30:23'
        ] );



        Upazila::create( [
            'upazila_id'=>331,
            'district_id'=>37,
            'name'=>'Sreepur',
            'bn_name'=>'শ্রীপুর',
            'lang_key'=>'sreepur',
            'latitude_longitude'=>'23.57365495779,89.413890541',
            'is_active'=>1,
            'ref_upazila_id'=>95,
            'ref_district_id'=>55,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:23',
            'updated_at'=>'2018-03-19 07:30:23'
        ] );



        Upazila::create( [
            'upazila_id'=>332,
            'district_id'=>38,
            'name'=>'Gangni',
            'bn_name'=>'গাংনী',
            'lang_key'=>'gangni',
            'latitude_longitude'=>'23.875983,88.758394',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>57,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:24',
            'updated_at'=>'2018-03-19 07:30:24'
        ] );



        Upazila::create( [
            'upazila_id'=>333,
            'district_id'=>38,
            'name'=>'Mujib Nagar',
            'bn_name'=>'মুজিব নগর',
            'lang_key'=>'mujib_nagar',
            'latitude_longitude'=>'23.6616386026230,88.61076521582',
            'is_active'=>1,
            'ref_upazila_id'=>60,
            'ref_district_id'=>57,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:24',
            'updated_at'=>'2018-03-19 07:30:24'
        ] );



        Upazila::create( [
            'upazila_id'=>334,
            'district_id'=>38,
            'name'=>'Meherpur Sadar',
            'bn_name'=>'মেহেরপুর সদর',
            'lang_key'=>'meherpur_sadar',
            'latitude_longitude'=>'23.791364,88.659216',
            'is_active'=>1,
            'ref_upazila_id'=>87,
            'ref_district_id'=>57,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:24',
            'updated_at'=>'2018-03-19 07:30:24'
        ] );



        Upazila::create( [
            'upazila_id'=>335,
            'district_id'=>39,
            'name'=>'Kalia',
            'bn_name'=>'কালিয়াকৈর',
            'lang_key'=>'kalia',
            'latitude_longitude'=>'23.027868,89.644164',
            'is_active'=>1,
            'ref_upazila_id'=>28,
            'ref_district_id'=>65,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:26',
            'updated_at'=>'2018-03-19 07:30:26'
        ] );



        Upazila::create( [
            'upazila_id'=>336,
            'district_id'=>39,
            'name'=>'Lohagara',
            'bn_name'=>'লোহাগারা',
            'lang_key'=>'lohagara',
            'latitude_longitude'=>'23.208573,89.621003',
            'is_active'=>1,
            'ref_upazila_id'=>52,
            'ref_district_id'=>65,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:26',
            'updated_at'=>'2018-03-19 07:30:26'
        ] );



        Upazila::create( [
            'upazila_id'=>337,
            'district_id'=>39,
            'name'=>'Narail Sadar',
            'bn_name'=>'নড়াইল সদর',
            'lang_key'=>'narail_sadar',
            'latitude_longitude'=>'23.160717,89.490755',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>65,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:26',
            'updated_at'=>'2018-03-19 07:30:26'
        ] );



        Upazila::create( [
            'upazila_id'=>338,
            'district_id'=>40,
            'name'=>'Assasuni',
            'bn_name'=>'আসসাশুনি ',
            'lang_key'=>'assasuni',
            'latitude_longitude'=>'22.60184067258,89.20075241887',
            'is_active'=>1,
            'ref_upazila_id'=>4,
            'ref_district_id'=>87,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:26',
            'updated_at'=>'2018-03-19 07:30:26'
        ] );



        Upazila::create( [
            'upazila_id'=>339,
            'district_id'=>40,
            'name'=>'Debhata',
            'bn_name'=>'দেভাটা',
            'lang_key'=>'debhata',
            'latitude_longitude'=>'22.605575,88.999597',
            'is_active'=>1,
            'ref_upazila_id'=>25,
            'ref_district_id'=>87,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:26',
            'updated_at'=>'2018-03-19 07:30:26'
        ] );



        Upazila::create( [
            'upazila_id'=>340,
            'district_id'=>40,
            'name'=>'Kalaroa',
            'bn_name'=>'কলরোয়া',
            'lang_key'=>'kalaroa',
            'latitude_longitude'=>'22.892433,89.033028',
            'is_active'=>1,
            'ref_upazila_id'=>43,
            'ref_district_id'=>87,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:26',
            'updated_at'=>'2018-03-19 07:30:26'
        ] );



        Upazila::create( [
            'upazila_id'=>341,
            'district_id'=>40,
            'name'=>'Kaliganj',
            'bn_name'=>'কালীগঞ্জ',
            'lang_key'=>'kaliganj',
            'latitude_longitude'=>'22.4661172530,89.103248756',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>87,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:26',
            'updated_at'=>'2018-03-19 07:30:26'
        ] );



        Upazila::create( [
            'upazila_id'=>342,
            'district_id'=>40,
            'name'=>'Satkhira Sadar',
            'bn_name'=>'সাতক্ষীরা সদর',
            'lang_key'=>'satkhira_sadar',
            'latitude_longitude'=>'22.736490,89.023750',
            'is_active'=>1,
            'ref_upazila_id'=>82,
            'ref_district_id'=>87,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:26',
            'updated_at'=>'2018-03-19 07:30:26'
        ] );



        Upazila::create( [
            'upazila_id'=>343,
            'district_id'=>40,
            'name'=>'Shyamnagar',
            'bn_name'=>'শ্যামনগর',
            'lang_key'=>'shyamnagar',
            'latitude_longitude'=>'22.06206718857,89.19723816677',
            'is_active'=>1,
            'ref_upazila_id'=>86,
            'ref_district_id'=>87,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:26',
            'updated_at'=>'2018-03-19 07:30:26'
        ] );



        Upazila::create( [
            'upazila_id'=>344,
            'district_id'=>40,
            'name'=>'Tala',
            'bn_name'=>'তালা',
            'lang_key'=>'tala',
            'latitude_longitude'=>'22.741648,89.201033',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>87,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:30:27',
            'updated_at'=>'2018-03-19 07:30:27'
        ] );



        Upazila::create( [
            'upazila_id'=>345,
            'district_id'=>41,
            'name'=>'Adamdighi',
            'bn_name'=>'আদমদিঘী',
            'lang_key'=>'adamdighi',
            'latitude_longitude'=>'24.814351,89.055387',
            'is_active'=>1,
            'ref_upazila_id'=>6,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:27',
            'updated_at'=>'2018-03-19 07:30:27'
        ] );



        Upazila::create( [
            'upazila_id'=>346,
            'district_id'=>41,
            'name'=>'Bogra Sadar',
            'bn_name'=>'বগুড়া সদর',
            'lang_key'=>'bogra_sadar',
            'latitude_longitude'=>'24.910425,89.352104',
            'is_active'=>1,
            'ref_upazila_id'=>20,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:27',
            'updated_at'=>'2018-03-19 07:30:27'
        ] );



        Upazila::create( [
            'upazila_id'=>347,
            'district_id'=>41,
            'name'=>'Dhunat',
            'bn_name'=>'ধুনট',
            'lang_key'=>'dhunat',
            'latitude_longitude'=>'24.727448,89.532211',
            'is_active'=>1,
            'ref_upazila_id'=>27,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:27',
            'updated_at'=>'2018-03-19 07:30:27'
        ] );



        Upazila::create( [
            'upazila_id'=>348,
            'district_id'=>41,
            'name'=>'Dhupchanchia',
            'bn_name'=>'দুপচাচিয়া',
            'lang_key'=>'dhupchanchia',
            'latitude_longitude'=>'24.903050,89.129717',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:28',
            'updated_at'=>'2018-03-19 07:30:28'
        ] );



        Upazila::create( [
            'upazila_id'=>349,
            'district_id'=>41,
            'name'=>'Gabtali',
            'bn_name'=>'গাবতলি',
            'lang_key'=>'gabtali',
            'latitude_longitude'=>'24.901871,89.466722',
            'is_active'=>1,
            'ref_upazila_id'=>40,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:28',
            'updated_at'=>'2018-03-19 07:30:28'
        ] );



        Upazila::create( [
            'upazila_id'=>350,
            'district_id'=>41,
            'name'=>'Kahaloo',
            'bn_name'=>'কাহালু',
            'lang_key'=>'kahaloo',
            'latitude_longitude'=>'24.847342,89.254184',
            'is_active'=>1,
            'ref_upazila_id'=>54,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:28',
            'updated_at'=>'2018-03-19 07:30:28'
        ] );



        Upazila::create( [
            'upazila_id'=>351,
            'district_id'=>41,
            'name'=>'Nandigram',
            'bn_name'=>'নন্দিগ্রাম',
            'lang_key'=>'nandigram',
            'latitude_longitude'=>'24.705323,89.204252',
            'is_active'=>1,
            'ref_upazila_id'=>67,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:28',
            'updated_at'=>'2018-03-19 07:30:28'
        ] );



        Upazila::create( [
            'upazila_id'=>352,
            'district_id'=>41,
            'name'=>'Sariakandi',
            'bn_name'=>'সারিয়াকান্দি',
            'lang_key'=>'sariakandi',
            'latitude_longitude'=>'24.898149,89.599073',
            'is_active'=>1,
            'ref_upazila_id'=>81,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:28',
            'updated_at'=>'2018-03-19 07:30:28'
        ] );



        Upazila::create( [
            'upazila_id'=>353,
            'district_id'=>41,
            'name'=>'Shajahanpur',
            'bn_name'=>'শাজাহানপুর',
            'lang_key'=>'shajahanpur',
            'latitude_longitude'=>'24.760058010451,89.355451086914',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:29',
            'updated_at'=>'2018-03-19 07:30:29'
        ] );



        Upazila::create( [
            'upazila_id'=>354,
            'district_id'=>41,
            'name'=>'Sherpur',
            'bn_name'=>'শেরপুর',
            'lang_key'=>'sherpur',
            'latitude_longitude'=>'24.636750,89.423429',
            'is_active'=>1,
            'ref_upazila_id'=>88,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:29',
            'updated_at'=>'2018-03-19 07:30:29'
        ] );



        Upazila::create( [
            'upazila_id'=>355,
            'district_id'=>41,
            'name'=>'Shibganj',
            'bn_name'=>'শিবগঞ্জ',
            'lang_key'=>'shibganj',
            'latitude_longitude'=>'24.729685,88.177781',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:29',
            'updated_at'=>'2018-03-19 07:30:29'
        ] );



        Upazila::create( [
            'upazila_id'=>356,
            'district_id'=>41,
            'name'=>'Sonatola',
            'bn_name'=>'সোনাতলা',
            'lang_key'=>'sonatola',
            'latitude_longitude'=>'25.008270,89.504153',
            'is_active'=>1,
            'ref_upazila_id'=>95,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:29',
            'updated_at'=>'2018-03-19 07:30:29'
        ] );



        Upazila::create( [
            'upazila_id'=>357,
            'district_id'=>42,
            'name'=>'Akkelpur',
            'bn_name'=>'আক্কেলপুর',
            'lang_key'=>'akkelpur',
            'latitude_longitude'=>'24.941535,89.053242',
            'is_active'=>1,
            'ref_upazila_id'=>13,
            'ref_district_id'=>38,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:29',
            'updated_at'=>'2018-03-19 07:30:29'
        ] );



        Upazila::create( [
            'upazila_id'=>358,
            'district_id'=>42,
            'name'=>'Joypurhat Sadar',
            'bn_name'=>'জয়পুরহাট সদর',
            'lang_key'=>'joypurhat_sadar',
            'latitude_longitude'=>'25.102804,89.014060',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>38,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:29',
            'updated_at'=>'2018-03-19 07:30:29'
        ] );



        Upazila::create( [
            'upazila_id'=>359,
            'district_id'=>42,
            'name'=>'Kalai',
            'bn_name'=>'কালাই',
            'lang_key'=>'kalai',
            'latitude_longitude'=>'25.086581,89.212663',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>38,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:29',
            'updated_at'=>'2018-03-19 07:30:29'
        ] );



        Upazila::create( [
            'upazila_id'=>360,
            'district_id'=>42,
            'name'=>'Khetlal',
            'bn_name'=>'খেতলাল',
            'lang_key'=>'khetlal',
            'latitude_longitude'=>'25.029060,89.108774',
            'is_active'=>1,
            'ref_upazila_id'=>61,
            'ref_district_id'=>38,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:29',
            'updated_at'=>'2018-03-19 07:30:29'
        ] );



        Upazila::create( [
            'upazila_id'=>361,
            'district_id'=>42,
            'name'=>'Panchbibi',
            'bn_name'=>'পাঁচবিবি',
            'lang_key'=>'panchbibi',
            'latitude_longitude'=>'25.214962,89.057490',
            'is_active'=>1,
            'ref_upazila_id'=>74,
            'ref_district_id'=>38,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:30',
            'updated_at'=>'2018-03-19 07:30:30'
        ] );



        Upazila::create( [
            'upazila_id'=>362,
            'district_id'=>43,
            'name'=>'Atrai',
            'bn_name'=>'আত্রাই',
            'lang_key'=>'atrai',
            'latitude_longitude'=>'24.623372,88.998396',
            'is_active'=>1,
            'ref_upazila_id'=>3,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:30',
            'updated_at'=>'2018-03-19 07:30:30'
        ] );



        Upazila::create( [
            'upazila_id'=>363,
            'district_id'=>43,
            'name'=>'Badalgachhi',
            'bn_name'=>'বদলগাছি',
            'lang_key'=>'badalgachhi',
            'latitude_longitude'=>'24.966248,88.938486',
            'is_active'=>1,
            'ref_upazila_id'=>6,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:30',
            'updated_at'=>'2018-03-19 07:30:30'
        ] );



        Upazila::create( [
            'upazila_id'=>364,
            'district_id'=>43,
            'name'=>'Dhamoirhat',
            'bn_name'=>'ধামইরহাট ',
            'lang_key'=>'dhamoirhat',
            'latitude_longitude'=>'25.144065,88.833129',
            'is_active'=>1,
            'ref_upazila_id'=>28,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:30',
            'updated_at'=>'2018-03-19 07:30:30'
        ] );



        Upazila::create( [
            'upazila_id'=>365,
            'district_id'=>43,
            'name'=>'Manda',
            'bn_name'=>'মান্দা',
            'lang_key'=>'manda',
            'latitude_longitude'=>'24.746448,88.710339',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:30',
            'updated_at'=>'2018-03-19 07:30:30'
        ] );



        Upazila::create( [
            'upazila_id'=>366,
            'district_id'=>43,
            'name'=>'Mahadebpur',
            'bn_name'=>'মহাদেবপুর',
            'lang_key'=>'mahadebpur',
            'latitude_longitude'=>'24.934512,88.763114',
            'is_active'=>1,
            'ref_upazila_id'=>50,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:31',
            'updated_at'=>'2018-03-19 07:30:31'
        ] );



        Upazila::create( [
            'upazila_id'=>367,
            'district_id'=>43,
            'name'=>'Naogaon Sadar',
            'bn_name'=>'নওগাঁ সদর',
            'lang_key'=>'naogaon_sadar',
            'latitude_longitude'=>'24.803787,88.909075',
            'is_active'=>1,
            'ref_upazila_id'=>60,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:31',
            'updated_at'=>'2018-03-19 07:30:31'
        ] );



        Upazila::create( [
            'upazila_id'=>368,
            'district_id'=>43,
            'name'=>'Niamatpur',
            'bn_name'=>'নিয়ামতপুর',
            'lang_key'=>'niamatpur',
            'latitude_longitude'=>'24.830298,88.557410',
            'is_active'=>1,
            'ref_upazila_id'=>69,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:31',
            'updated_at'=>'2018-03-19 07:30:31'
        ] );



        Upazila::create( [
            'upazila_id'=>369,
            'district_id'=>43,
            'name'=>'Patnitala',
            'bn_name'=>'পত্নীতলা',
            'lang_key'=>'patnitala',
            'latitude_longitude'=>'25.081897,88.691607',
            'is_active'=>1,
            'ref_upazila_id'=>75,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:31',
            'updated_at'=>'2018-03-19 07:30:31'
        ] );



        Upazila::create( [
            'upazila_id'=>370,
            'district_id'=>43,
            'name'=>'Porsha',
            'bn_name'=>'পোরশা',
            'lang_key'=>'porsha',
            'latitude_longitude'=>'24.994287,88.493915',
            'is_active'=>1,
            'ref_upazila_id'=>79,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:31',
            'updated_at'=>'2018-03-19 07:30:31'
        ] );



        Upazila::create( [
            'upazila_id'=>371,
            'district_id'=>43,
            'name'=>'Raninagar',
            'bn_name'=>'রাণীনগর',
            'lang_key'=>'raninagar',
            'latitude_longitude'=>'24.711621,89.045508',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:31',
            'updated_at'=>'2018-03-19 07:30:31'
        ] );



        Upazila::create( [
            'upazila_id'=>372,
            'district_id'=>43,
            'name'=>'Sapahar',
            'bn_name'=>'সাপাহার',
            'lang_key'=>'sapahar',
            'latitude_longitude'=>'25.131962,88.532573',
            'is_active'=>1,
            'ref_upazila_id'=>86,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:31',
            'updated_at'=>'2018-03-19 07:30:31'
        ] );



        Upazila::create( [
            'upazila_id'=>373,
            'district_id'=>44,
            'name'=>'Bagatipara',
            'bn_name'=>'বাগাতিপাড়া',
            'lang_key'=>'bagatipara',
            'latitude_longitude'=>'24.301773,88.963509',
            'is_active'=>1,
            'ref_upazila_id'=>9,
            'ref_district_id'=>69,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:32',
            'updated_at'=>'2018-03-19 07:30:32'
        ] );



        Upazila::create( [
            'upazila_id'=>374,
            'district_id'=>44,
            'name'=>'Baraigram',
            'bn_name'=>'বড়াইগ্রাম',
            'lang_key'=>'baraigram',
            'latitude_longitude'=>'24.269012,89.135121',
            'is_active'=>1,
            'ref_upazila_id'=>15,
            'ref_district_id'=>69,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:32',
            'updated_at'=>'2018-03-19 07:30:32'
        ] );



        Upazila::create( [
            'upazila_id'=>375,
            'district_id'=>44,
            'name'=>'Gurudaspur',
            'bn_name'=>'গুরুদাসপুর',
            'lang_key'=>'gurudaspur',
            'latitude_longitude'=>'24.381342,89.217001',
            'is_active'=>1,
            'ref_upazila_id'=>41,
            'ref_district_id'=>69,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:32',
            'updated_at'=>'2018-03-19 07:30:32'
        ] );



        Upazila::create( [
            'upazila_id'=>376,
            'district_id'=>44,
            'name'=>'Lalpur',
            'bn_name'=>'লালপুর',
            'lang_key'=>'lalpur',
            'latitude_longitude'=>'24.200131,88.981578',
            'is_active'=>1,
            'ref_upazila_id'=>44,
            'ref_district_id'=>69,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:32',
            'updated_at'=>'2018-03-19 07:30:32'
        ] );



        Upazila::create( [
            'upazila_id'=>377,
            'district_id'=>44,
            'name'=>'Natore Sadar',
            'bn_name'=>'নাটোর সদর',
            'lang_key'=>'natore_sadar',
            'latitude_longitude'=>'24.408291,88.985500',
            'is_active'=>1,
            'ref_upazila_id'=>63,
            'ref_district_id'=>69,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:32',
            'updated_at'=>'2018-03-19 07:30:32'
        ] );



        Upazila::create( [
            'upazila_id'=>378,
            'district_id'=>44,
            'name'=>'Singra',
            'bn_name'=>'সিংড়া উপজেলা',
            'lang_key'=>'singra',
            'latitude_longitude'=>'24.501344,89.143946',
            'is_active'=>1,
            'ref_upazila_id'=>91,
            'ref_district_id'=>69,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:32',
            'updated_at'=>'2018-03-19 07:30:32'
        ] );



        Upazila::create( [
            'upazila_id'=>379,
            'district_id'=>45,
            'name'=>'Bholahat',
            'bn_name'=>'ভোলাহাট',
            'lang_key'=>'bholahat',
            'latitude_longitude'=>'24.937192,88.220611',
            'is_active'=>1,
            'ref_upazila_id'=>18,
            'ref_district_id'=>70,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:33',
            'updated_at'=>'2018-03-19 07:30:33'
        ] );



        Upazila::create( [
            'upazila_id'=>380,
            'district_id'=>45,
            'name'=>'Gomastapur',
            'bn_name'=>'গোমস্তাপুর',
            'lang_key'=>'gomastapur',
            'latitude_longitude'=>'24.870522,88.374451',
            'is_active'=>1,
            'ref_upazila_id'=>37,
            'ref_district_id'=>70,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:33',
            'updated_at'=>'2018-03-19 07:30:33'
        ] );



        Upazila::create( [
            'upazila_id'=>381,
            'district_id'=>45,
            'name'=>'Nachole',
            'bn_name'=>'নাচোল',
            'lang_key'=>'nachole',
            'latitude_longitude'=>'24.730626,88.407679',
            'is_active'=>1,
            'ref_upazila_id'=>56,
            'ref_district_id'=>70,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:33',
            'updated_at'=>'2018-03-19 07:30:33'
        ] );



        Upazila::create( [
            'upazila_id'=>382,
            'district_id'=>45,
            'name'=>'Chapai Nawabganj Sadar',
            'bn_name'=>'চাঁপাই নবাবগঞ্জ সদর',
            'lang_key'=>'chapai_nawabganj_sadar',
            'latitude_longitude'=>'24.586659,88.272786',
            'is_active'=>1,
            'ref_upazila_id'=>66,
            'ref_district_id'=>70,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:33',
            'updated_at'=>'2018-03-19 07:30:33'
        ] );



        Upazila::create( [
            'upazila_id'=>383,
            'district_id'=>45,
            'name'=>'Shibganj',
            'bn_name'=>'শিবগঞ্জ',
            'lang_key'=>'shibganj',
            'latitude_longitude'=>'24.729685,88.177781',
            'is_active'=>1,
            'ref_upazila_id'=>88,
            'ref_district_id'=>70,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:34',
            'updated_at'=>'2018-03-19 07:30:34'
        ] );



        Upazila::create( [
            'upazila_id'=>384,
            'district_id'=>46,
            'name'=>'Atgharia',
            'bn_name'=>'আটঘরিয়া',
            'lang_key'=>'atgharia',
            'latitude_longitude'=>'24.1127126,89.2169530',
            'is_active'=>1,
            'ref_upazila_id'=>5,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:34',
            'updated_at'=>'2018-03-19 07:30:34'
        ] );



        Upazila::create( [
            'upazila_id'=>385,
            'district_id'=>46,
            'name'=>'Bera',
            'bn_name'=>'বেড়া',
            'lang_key'=>'bera',
            'latitude_longitude'=>'23.90195814,89.661899343',
            'is_active'=>1,
            'ref_upazila_id'=>16,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:34',
            'updated_at'=>'2018-03-19 07:30:34'
        ] );



        Upazila::create( [
            'upazila_id'=>386,
            'district_id'=>46,
            'name'=>'Bhangura',
            'bn_name'=>'ভাঙ্গুরা',
            'lang_key'=>'bhangura',
            'latitude_longitude'=>'24.22046501,89.38724114',
            'is_active'=>1,
            'ref_upazila_id'=>19,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:34',
            'updated_at'=>'2018-03-19 07:30:34'
        ] );



        Upazila::create( [
            'upazila_id'=>387,
            'district_id'=>46,
            'name'=>'Chatmohar',
            'bn_name'=>'চাটমোহর',
            'lang_key'=>'chatmohar',
            'latitude_longitude'=>'24.17787612,89.288364186',
            'is_active'=>1,
            'ref_upazila_id'=>22,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:34',
            'updated_at'=>'2018-03-19 07:30:34'
        ] );



        Upazila::create( [
            'upazila_id'=>388,
            'district_id'=>46,
            'name'=>'Faridpur',
            'bn_name'=>'ফরিদপুর সদর',
            'lang_key'=>'faridpur',
            'latitude_longitude'=>'24.152817189,89.436679616',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:35',
            'updated_at'=>'2018-03-19 07:30:35'
        ] );



        Upazila::create( [
            'upazila_id'=>389,
            'district_id'=>46,
            'name'=>'Ishwardi',
            'bn_name'=>'ঈশ্বরদী',
            'lang_key'=>'ishwardi',
            'latitude_longitude'=>'24.0475160,89.09061028',
            'is_active'=>1,
            'ref_upazila_id'=>39,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:35',
            'updated_at'=>'2018-03-19 07:30:35'
        ] );



        Upazila::create( [
            'upazila_id'=>390,
            'district_id'=>46,
            'name'=>'Pabna Sadar',
            'bn_name'=>'পাবনা সদর',
            'lang_key'=>'pabna_sadar',
            'latitude_longitude'=>'24.0073785686,89.241672292',
            'is_active'=>1,
            'ref_upazila_id'=>55,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:35',
            'updated_at'=>'2018-03-19 07:30:35'
        ] );



        Upazila::create( [
            'upazila_id'=>391,
            'district_id'=>46,
            'name'=>'Santhia',
            'bn_name'=>'সাথিয়া',
            'lang_key'=>'santhia',
            'latitude_longitude'=>'24.024940255,89.488864675',
            'is_active'=>1,
            'ref_upazila_id'=>72,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:35',
            'updated_at'=>'2018-03-19 07:30:35'
        ] );



        Upazila::create( [
            'upazila_id'=>392,
            'district_id'=>46,
            'name'=>'Sujanagar',
            'bn_name'=>'সুজানগর',
            'lang_key'=>'sujanagar',
            'latitude_longitude'=>'23.894424817,89.5218236',
            'is_active'=>1,
            'ref_upazila_id'=>83,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:35',
            'updated_at'=>'2018-03-19 07:30:35'
        ] );



        Upazila::create( [
            'upazila_id'=>393,
            'district_id'=>47,
            'name'=>'Bagha',
            'bn_name'=>'বাঘা',
            'lang_key'=>'bagha',
            'latitude_longitude'=>'24.216612, 88.840137',
            'is_active'=>1,
            'ref_upazila_id'=>10,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:35',
            'updated_at'=>'2018-03-19 07:30:35'
        ] );



        Upazila::create( [
            'upazila_id'=>394,
            'district_id'=>47,
            'name'=>'Baghmara',
            'bn_name'=>'বাঘমারা',
            'lang_key'=>'baghmara',
            'latitude_longitude'=>'24.595381, 88.811156',
            'is_active'=>1,
            'ref_upazila_id'=>12,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:36',
            'updated_at'=>'2018-03-19 07:30:36'
        ] );



        Upazila::create( [
            'upazila_id'=>395,
            'district_id'=>47,
            'name'=>'Boalia Thana',
            'bn_name'=>'বোয়ালিয়া থানা',
            'lang_key'=>'boalia_thana',
            'latitude_longitude'=>'24.375669, 88.619091',
            'is_active'=>1,
            'ref_upazila_id'=>22,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:36',
            'updated_at'=>'2018-03-19 07:30:36'
        ] );



        Upazila::create( [
            'upazila_id'=>396,
            'district_id'=>47,
            'name'=>'Charghat',
            'bn_name'=>'চারঘাট',
            'lang_key'=>'charghat',
            'latitude_longitude'=>'24.295146, 88.794569',
            'is_active'=>1,
            'ref_upazila_id'=>25,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:36',
            'updated_at'=>'2018-03-19 07:30:36'
        ] );



        Upazila::create( [
            'upazila_id'=>397,
            'district_id'=>47,
            'name'=>'Durgapur',
            'bn_name'=>'দুর্গাপুর',
            'lang_key'=>'durgapur',
            'latitude_longitude'=>'24.465160, 88.762061',
            'is_active'=>1,
            'ref_upazila_id'=>31,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:36',
            'updated_at'=>'2018-03-19 07:30:36'
        ] );



        Upazila::create( [
            'upazila_id'=>398,
            'district_id'=>47,
            'name'=>'Godagari',
            'bn_name'=>'গোদাগারি',
            'lang_key'=>'godagari',
            'latitude_longitude'=>'24.498626, 88.436475',
            'is_active'=>1,
            'ref_upazila_id'=>34,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:36',
            'updated_at'=>'2018-03-19 07:30:36'
        ] );



        Upazila::create( [
            'upazila_id'=>399,
            'district_id'=>47,
            'name'=>'Matihar Thana',
            'bn_name'=>'মতিহার থানা',
            'lang_key'=>'matihar_thana',
            'latitude_longitude'=>'24.368140234525,88.64401230940',
            'is_active'=>1,
            'ref_upazila_id'=>40,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:36',
            'updated_at'=>'2018-03-19 07:30:36'
        ] );



        Upazila::create( [
            'upazila_id'=>400,
            'district_id'=>47,
            'name'=>'Mohanpur',
            'bn_name'=>'মোহনপুর',
            'lang_key'=>'mohanpur',
            'latitude_longitude'=>'24.553033, 88.648335',
            'is_active'=>1,
            'ref_upazila_id'=>53,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:36',
            'updated_at'=>'2018-03-19 07:30:36'
        ] );



        Upazila::create( [
            'upazila_id'=>401,
            'district_id'=>47,
            'name'=>'Paba',
            'bn_name'=>'পবা',
            'lang_key'=>'paba',
            'latitude_longitude'=>'24.432075, 88.627495',
            'is_active'=>1,
            'ref_upazila_id'=>72,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:37',
            'updated_at'=>'2018-03-19 07:30:37'
        ] );



        Upazila::create( [
            'upazila_id'=>402,
            'district_id'=>47,
            'name'=>'Puthia',
            'bn_name'=>'পুঠিয়া',
            'lang_key'=>'puthia',
            'latitude_longitude'=>'24.411753, 88.852784',
            'is_active'=>1,
            'ref_upazila_id'=>82,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:37',
            'updated_at'=>'2018-03-19 07:30:37'
        ] );



        Upazila::create( [
            'upazila_id'=>403,
            'district_id'=>47,
            'name'=>'Rajpara Thana',
            'bn_name'=>'রাজপাড়া থানা',
            'lang_key'=>'rajpara_thana',
            'latitude_longitude'=>'24.3747075460372,88.572944499346',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:37',
            'updated_at'=>'2018-03-19 07:30:37'
        ] );



        Upazila::create( [
            'upazila_id'=>404,
            'district_id'=>47,
            'name'=>'Shah Makhdum Thana',
            'bn_name'=>'শাহ মখদুম থানা',
            'lang_key'=>'shah_makhdum_thana',
            'latitude_longitude'=>'24.403474604278,88.610366679522',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:37',
            'updated_at'=>'2018-03-19 07:30:37'
        ] );



        Upazila::create( [
            'upazila_id'=>405,
            'district_id'=>47,
            'name'=>'Tanore',
            'bn_name'=>'তানোর',
            'lang_key'=>'tanore',
            'latitude_longitude'=>'24.615241, 88.538678',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:37',
            'updated_at'=>'2018-03-19 07:30:37'
        ] );



        Upazila::create( [
            'upazila_id'=>406,
            'district_id'=>48,
            'name'=>'Belkuchi',
            'bn_name'=>'বেলকুচি',
            'lang_key'=>'belkuchi',
            'latitude_longitude'=>'24.313817, 89.706156',
            'is_active'=>1,
            'ref_upazila_id'=>11,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:38',
            'updated_at'=>'2018-03-19 07:30:38'
        ] );



        Upazila::create( [
            'upazila_id'=>407,
            'district_id'=>48,
            'name'=>'Chauhali',
            'bn_name'=>'চৌহালি',
            'lang_key'=>'chauhali',
            'latitude_longitude'=>'24.114146, 89.791462',
            'is_active'=>1,
            'ref_upazila_id'=>27,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:38',
            'updated_at'=>'2018-03-19 07:30:38'
        ] );



        Upazila::create( [
            'upazila_id'=>408,
            'district_id'=>48,
            'name'=>'Kamarkhanda',
            'bn_name'=>'কামারখান্দা',
            'lang_key'=>'kamarkhanda',
            'latitude_longitude'=>'24.385760, 89.655998',
            'is_active'=>1,
            'ref_upazila_id'=>44,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:38',
            'updated_at'=>'2018-03-19 07:30:38'
        ] );



        Upazila::create( [
            'upazila_id'=>409,
            'district_id'=>48,
            'name'=>'Kazipur',
            'bn_name'=>'কাজীপুর',
            'lang_key'=>'kazipur',
            'latitude_longitude'=>'24.697568, 89.713185',
            'is_active'=>1,
            'ref_upazila_id'=>50,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:38',
            'updated_at'=>'2018-03-19 07:30:38'
        ] );



        Upazila::create( [
            'upazila_id'=>410,
            'district_id'=>48,
            'name'=>'Royganj',
            'bn_name'=>'রায়গঞ্জ',
            'lang_key'=>'royganj',
            'latitude_longitude'=>'24.495720, 89.535481',
            'is_active'=>1,
            'ref_upazila_id'=>61,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:38',
            'updated_at'=>'2018-03-19 07:30:38'
        ] );



        Upazila::create( [
            'upazila_id'=>411,
            'district_id'=>48,
            'name'=>'Shahjadpur',
            'bn_name'=>'শাহজাদপুর',
            'lang_key'=>'shahjadpur',
            'latitude_longitude'=>'24.172176, 89.647396',
            'is_active'=>1,
            'ref_upazila_id'=>67,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:39',
            'updated_at'=>'2018-03-19 07:30:39'
        ] );



        Upazila::create( [
            'upazila_id'=>412,
            'district_id'=>48,
            'name'=>'Sirajganj Sadar',
            'bn_name'=>'সিরাজগঞ্জ সদর',
            'lang_key'=>'sirajganj_sadar',
            'latitude_longitude'=>'24.457688, 89.700676',
            'is_active'=>1,
            'ref_upazila_id'=>78,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:39',
            'updated_at'=>'2018-03-19 07:30:39'
        ] );



        Upazila::create( [
            'upazila_id'=>413,
            'district_id'=>48,
            'name'=>'Tarash',
            'bn_name'=>'তারাশ',
            'lang_key'=>'tarash',
            'latitude_longitude'=>'24.439457, 89.367244',
            'is_active'=>1,
            'ref_upazila_id'=>89,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:39',
            'updated_at'=>'2018-03-19 07:30:39'
        ] );



        Upazila::create( [
            'upazila_id'=>414,
            'district_id'=>48,
            'name'=>'Ullah Para',
            'bn_name'=>'উল্লাপাড়া',
            'lang_key'=>'ullah_para',
            'latitude_longitude'=>'24.343927, 89.544571',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:30:39',
            'updated_at'=>'2018-03-19 07:30:39'
        ] );



        Upazila::create( [
            'upazila_id'=>415,
            'district_id'=>49,
            'name'=>'Ajmiriganj',
            'bn_name'=>'আজমিরিগঞ্জ',
            'lang_key'=>'ajmiriganj',
            'latitude_longitude'=>'24.549221, 91.283136',
            'is_active'=>1,
            'ref_upazila_id'=>2,
            'ref_district_id'=>36,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:40',
            'updated_at'=>'2018-03-19 07:30:40'
        ] );



        Upazila::create( [
            'upazila_id'=>416,
            'district_id'=>49,
            'name'=>'Bahubal',
            'bn_name'=>'বাহুবল',
            'lang_key'=>'bahubal',
            'latitude_longitude'=>'24.368605, 91.539447',
            'is_active'=>1,
            'ref_upazila_id'=>5,
            'ref_district_id'=>36,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:40',
            'updated_at'=>'2018-03-19 07:30:40'
        ] );



        Upazila::create( [
            'upazila_id'=>417,
            'district_id'=>49,
            'name'=>'Baniachong',
            'bn_name'=>'বানিয়াচং',
            'lang_key'=>'baniachong',
            'latitude_longitude'=>'24.481460, 91.386798',
            'is_active'=>1,
            'ref_upazila_id'=>11,
            'ref_district_id'=>36,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:40',
            'updated_at'=>'2018-03-19 07:30:40'
        ] );



        Upazila::create( [
            'upazila_id'=>418,
            'district_id'=>49,
            'name'=>'Chunarughat',
            'bn_name'=>'চুনারুঘাট',
            'lang_key'=>'chunarughat',
            'latitude_longitude'=>'24.195313, 91.512668',
            'is_active'=>1,
            'ref_upazila_id'=>26,
            'ref_district_id'=>36,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:40',
            'updated_at'=>'2018-03-19 07:30:40'
        ] );



        Upazila::create( [
            'upazila_id'=>419,
            'district_id'=>49,
            'name'=>'Habiganj Sadar',
            'bn_name'=>'হবিগঞ্জ সদর',
            'lang_key'=>'habiganj_sadar',
            'latitude_longitude'=>'24.329922, 91.411860',
            'is_active'=>1,
            'ref_upazila_id'=>44,
            'ref_district_id'=>36,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:40',
            'updated_at'=>'2018-03-19 07:30:40'
        ] );



        Upazila::create( [
            'upazila_id'=>420,
            'district_id'=>49,
            'name'=>'Lakhai',
            'bn_name'=>'লাক্ষাই',
            'lang_key'=>'lakhai',
            'latitude_longitude'=>'24.298684, 91.272909',
            'is_active'=>1,
            'ref_upazila_id'=>68,
            'ref_district_id'=>36,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:40',
            'updated_at'=>'2018-03-19 07:30:40'
        ] );



        Upazila::create( [
            'upazila_id'=>421,
            'district_id'=>49,
            'name'=>'Madhabpur',
            'bn_name'=>'মাধবপুর',
            'lang_key'=>'madhabpur',
            'latitude_longitude'=>'24.124909, 91.333497',
            'is_active'=>1,
            'ref_upazila_id'=>71,
            'ref_district_id'=>36,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:40',
            'updated_at'=>'2018-03-19 07:30:40'
        ] );



        Upazila::create( [
            'upazila_id'=>422,
            'district_id'=>49,
            'name'=>'Nabiganj',
            'bn_name'=>'নবীগঞ্জ',
            'lang_key'=>'nabiganj',
            'latitude_longitude'=>'24.567106, 91.514697',
            'is_active'=>1,
            'ref_upazila_id'=>77,
            'ref_district_id'=>36,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:40',
            'updated_at'=>'2018-03-19 07:30:40'
        ] );



        Upazila::create( [
            'upazila_id'=>423,
            'district_id'=>50,
            'name'=>'Barlekha',
            'bn_name'=>'বড়লেখা',
            'lang_key'=>'barlekha',
            'latitude_longitude'=>'24.712391, 92.202232',
            'is_active'=>1,
            'ref_upazila_id'=>14,
            'ref_district_id'=>58,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:41',
            'updated_at'=>'2018-03-19 07:30:41'
        ] );



        Upazila::create( [
            'upazila_id'=>424,
            'district_id'=>50,
            'name'=>'Juri',
            'bn_name'=>'জুড়ি',
            'lang_key'=>'juri',
            'latitude_longitude'=>'24.583569509,92.130260170',
            'is_active'=>1,
            'ref_upazila_id'=>35,
            'ref_district_id'=>58,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:41',
            'updated_at'=>'2018-03-19 07:30:41'
        ] );



        Upazila::create( [
            'upazila_id'=>425,
            'district_id'=>50,
            'name'=>'Kamalganj',
            'bn_name'=>'কামালগঞ্জ',
            'lang_key'=>'kamalganj',
            'latitude_longitude'=>'24.335015, 91.870529',
            'is_active'=>1,
            'ref_upazila_id'=>56,
            'ref_district_id'=>58,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:41',
            'updated_at'=>'2018-03-19 07:30:41'
        ] );



        Upazila::create( [
            'upazila_id'=>426,
            'district_id'=>50,
            'name'=>'Kulaura',
            'bn_name'=>'কুলাউরা',
            'lang_key'=>'kulaura',
            'latitude_longitude'=>'24.514537, 92.026944',
            'is_active'=>1,
            'ref_upazila_id'=>65,
            'ref_district_id'=>58,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:41',
            'updated_at'=>'2018-03-19 07:30:41'
        ] );



        Upazila::create( [
            'upazila_id'=>427,
            'district_id'=>50,
            'name'=>'Maulvibazar Sadar',
            'bn_name'=>'মৌলভীবাজার সদর\r\n',
            'lang_key'=>'maulvibazar_sadar',
            'latitude_longitude'=>'24.503998, 91.733065',
            'is_active'=>1,
            'ref_upazila_id'=>74,
            'ref_district_id'=>58,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:41',
            'updated_at'=>'2018-03-19 07:30:41'
        ] );



        Upazila::create( [
            'upazila_id'=>428,
            'district_id'=>50,
            'name'=>'Rajnagar',
            'bn_name'=>'রাজনগর',
            'lang_key'=>'rajnagar',
            'latitude_longitude'=>'24.567837, 91.861375',
            'is_active'=>1,
            'ref_upazila_id'=>80,
            'ref_district_id'=>58,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:41',
            'updated_at'=>'2018-03-19 07:30:41'
        ] );



        Upazila::create( [
            'upazila_id'=>429,
            'district_id'=>50,
            'name'=>'Sreemangal',
            'bn_name'=>'শ্রীমঙ্গল',
            'lang_key'=>'sreemangal',
            'latitude_longitude'=>'24.336768, 91.700949',
            'is_active'=>1,
            'ref_upazila_id'=>83,
            'ref_district_id'=>58,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:41',
            'updated_at'=>'2018-03-19 07:30:41'
        ] );



        Upazila::create( [
            'upazila_id'=>430,
            'district_id'=>51,
            'name'=>'Bishwambarpur',
            'bn_name'=>'বিশ্বম্বরপুর',
            'lang_key'=>'bishwambarpur',
            'latitude_longitude'=>'25.099609, 91.301172',
            'is_active'=>1,
            'ref_upazila_id'=>18,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:42',
            'updated_at'=>'2018-03-19 07:30:42'
        ] );



        Upazila::create( [
            'upazila_id'=>431,
            'district_id'=>51,
            'name'=>'Chhatak',
            'bn_name'=>'ছাতক',
            'lang_key'=>'chhatak',
            'latitude_longitude'=>'24.930983, 91.620643',
            'is_active'=>1,
            'ref_upazila_id'=>23,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:42',
            'updated_at'=>'2018-03-19 07:30:42'
        ] );



        Upazila::create( [
            'upazila_id'=>432,
            'district_id'=>51,
            'name'=>'Dakshin Sunamganj',
            'bn_name'=>'দক্ষিণ সুনামগঞ্জ',
            'lang_key'=>'dakshin_sunamganj',
            'latitude_longitude'=>'24.913359748,91.417791050',
            'is_active'=>1,
            'ref_upazila_id'=>27,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:42',
            'updated_at'=>'2018-03-19 07:30:42'
        ] );



        Upazila::create( [
            'upazila_id'=>433,
            'district_id'=>51,
            'name'=>'Derai',
            'bn_name'=>'দেড়াই',
            'lang_key'=>'derai',
            'latitude_longitude'=>'24.792929, 91.351061',
            'is_active'=>1,
            'ref_upazila_id'=>29,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:42',
            'updated_at'=>'2018-03-19 07:30:42'
        ] );



        Upazila::create( [
            'upazila_id'=>434,
            'district_id'=>51,
            'name'=>'Dharampasha',
            'bn_name'=>'ধরমপাশা',
            'lang_key'=>'dharampasha',
            'latitude_longitude'=>'25.041041, 91.006189',
            'is_active'=>1,
            'ref_upazila_id'=>32,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:42',
            'updated_at'=>'2018-03-19 07:30:42'
        ] );



        Upazila::create( [
            'upazila_id'=>435,
            'district_id'=>51,
            'name'=>'Dowarabazar',
            'bn_name'=>'দোয়ারাবাজার',
            'lang_key'=>'dowarabazar',
            'latitude_longitude'=>'25.091338, 91.592963',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:42',
            'updated_at'=>'2018-03-19 07:30:42'
        ] );



        Upazila::create( [
            'upazila_id'=>436,
            'district_id'=>51,
            'name'=>'Jagannathpur',
            'bn_name'=>'জগন্নাথপুর',
            'lang_key'=>'jagannathpur',
            'latitude_longitude'=>'24.758730, 91.559231',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:42',
            'updated_at'=>'2018-03-19 07:30:42'
        ] );



        Upazila::create( [
            'upazila_id'=>437,
            'district_id'=>51,
            'name'=>'Jamalganj',
            'bn_name'=>'জামালগঞ্জ',
            'lang_key'=>'jamalganj',
            'latitude_longitude'=>'24.961437, 91.207862',
            'is_active'=>1,
            'ref_upazila_id'=>50,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:42',
            'updated_at'=>'2018-03-19 07:30:42'
        ] );



        Upazila::create( [
            'upazila_id'=>438,
            'district_id'=>51,
            'name'=>'Sulla',
            'bn_name'=>'সুল্লা',
            'lang_key'=>'sulla',
            'latitude_longitude'=>'24.669481, 91.263985',
            'is_active'=>1,
            'ref_upazila_id'=>86,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:43',
            'updated_at'=>'2018-03-19 07:30:43'
        ] );



        Upazila::create( [
            'upazila_id'=>439,
            'district_id'=>51,
            'name'=>'Sunamganj Sadar',
            'bn_name'=>'সুনামগঞ্জ সদর',
            'lang_key'=>'sunamganj_sadar',
            'latitude_longitude'=>'25.041640, 91.404779',
            'is_active'=>1,
            'ref_upazila_id'=>89,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:43',
            'updated_at'=>'2018-03-19 07:30:43'
        ] );



        Upazila::create( [
            'upazila_id'=>440,
            'district_id'=>51,
            'name'=>'Tahirpur',
            'bn_name'=>'তাহিরপুর',
            'lang_key'=>'tahirpur',
            'latitude_longitude'=>'25.127323, 91.166007',
            'is_active'=>1,
            'ref_upazila_id'=>92,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:43',
            'updated_at'=>'2018-03-19 07:30:43'
        ] );



        Upazila::create( [
            'upazila_id'=>441,
            'district_id'=>52,
            'name'=>'Balaganj',
            'bn_name'=>'বালাগঞ্জ',
            'lang_key'=>'balaganj',
            'latitude_longitude'=>'24.700103, 91.782563',
            'is_active'=>1,
            'ref_upazila_id'=>8,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:43',
            'updated_at'=>'2018-03-19 07:30:43'
        ] );



        Upazila::create( [
            'upazila_id'=>442,
            'district_id'=>52,
            'name'=>'Beani Bazar',
            'bn_name'=>'বেণি বাজার',
            'lang_key'=>'beani_bazar',
            'latitude_longitude'=>'24.834991, 92.198241',
            'is_active'=>1,
            'ref_upazila_id'=>17,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:43',
            'updated_at'=>'2018-03-19 07:30:43'
        ] );



        Upazila::create( [
            'upazila_id'=>443,
            'district_id'=>52,
            'name'=>'Bishwanath',
            'bn_name'=>'বিশ্বনাথ',
            'lang_key'=>'bishwanath',
            'latitude_longitude'=>'24.842734, 91.740214',
            'is_active'=>1,
            'ref_upazila_id'=>20,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:44',
            'updated_at'=>'2018-03-19 07:30:44'
        ] );



        Upazila::create( [
            'upazila_id'=>444,
            'district_id'=>52,
            'name'=>'Companiganj',
            'bn_name'=>'কোম্পানিগঞ্জ',
            'lang_key'=>'companiganj',
            'latitude_longitude'=>'25.087550, 91.789215',
            'is_active'=>1,
            'ref_upazila_id'=>27,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:44',
            'updated_at'=>'2018-03-19 07:30:44'
        ] );



        Upazila::create( [
            'upazila_id'=>445,
            'district_id'=>52,
            'name'=>'Dakshin Surma',
            'bn_name'=>'দক্ষিণ সুরমা',
            'lang_key'=>'dakshin_surma',
            'latitude_longitude'=>'24.80690649967849,91.87620133300788',
            'is_active'=>1,
            'ref_upazila_id'=>31,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:44',
            'updated_at'=>'2018-03-19 07:30:44'
        ] );



        Upazila::create( [
            'upazila_id'=>446,
            'district_id'=>52,
            'name'=>'Fenchuganj',
            'bn_name'=>'ফেঞ্চুগঞ্জ',
            'lang_key'=>'fenchuganj',
            'latitude_longitude'=>'24.693454, 91.974274',
            'is_active'=>1,
            'ref_upazila_id'=>35,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:44',
            'updated_at'=>'2018-03-19 07:30:44'
        ] );



        Upazila::create( [
            'upazila_id'=>447,
            'district_id'=>52,
            'name'=>'Golapganj',
            'bn_name'=>'গোলাপগঞ্জ',
            'lang_key'=>'golapganj',
            'latitude_longitude'=>'24.825538, 92.022578',
            'is_active'=>1,
            'ref_upazila_id'=>38,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:44',
            'updated_at'=>'2018-03-19 07:30:44'
        ] );



        Upazila::create( [
            'upazila_id'=>448,
            'district_id'=>52,
            'name'=>'Gowainghat',
            'bn_name'=>'গোয়াইনঘাট',
            'lang_key'=>'gowainghat',
            'latitude_longitude'=>'25.094478, 91.979716',
            'is_active'=>1,
            'ref_upazila_id'=>41,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:44',
            'updated_at'=>'2018-03-19 07:30:44'
        ] );



        Upazila::create( [
            'upazila_id'=>449,
            'district_id'=>52,
            'name'=>'Jaintiapur',
            'bn_name'=>'জয়ন্তপুর',
            'lang_key'=>'jaintiapur',
            'latitude_longitude'=>'25.088979, 92.165303',
            'is_active'=>1,
            'ref_upazila_id'=>53,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:44',
            'updated_at'=>'2018-03-19 07:30:44'
        ] );



        Upazila::create( [
            'upazila_id'=>450,
            'district_id'=>52,
            'name'=>'Kanaighat',
            'bn_name'=>'কানাইঘাট',
            'lang_key'=>'kanaighat',
            'latitude_longitude'=>'25.025412, 92.268622',
            'is_active'=>1,
            'ref_upazila_id'=>59,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:44',
            'updated_at'=>'2018-03-19 07:30:44'
        ] );



        Upazila::create( [
            'upazila_id'=>451,
            'district_id'=>52,
            'name'=>'Sylhet Sadar',
            'bn_name'=>'সিলেট সদর',
            'lang_key'=>'sylhet_sadar',
            'latitude_longitude'=>'24.941925, 91.863930',
            'is_active'=>1,
            'ref_upazila_id'=>62,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:45',
            'updated_at'=>'2018-03-19 07:30:45'
        ] );



        Upazila::create( [
            'upazila_id'=>452,
            'district_id'=>52,
            'name'=>'Zakiganj',
            'bn_name'=>'জাকিগঞ্জ',
            'lang_key'=>'zakiganj',
            'latitude_longitude'=>'24.932959, 92.399812',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:30:45',
            'updated_at'=>'2018-03-19 07:30:45'
        ] );



        Upazila::create( [
            'upazila_id'=>453,
            'district_id'=>53,
            'name'=>'Birampur',
            'bn_name'=>'বিরামপুর',
            'lang_key'=>'birampur',
            'latitude_longitude'=>'25.365229, 88.972089',
            'is_active'=>1,
            'ref_upazila_id'=>10,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:45',
            'updated_at'=>'2018-03-19 07:30:45'
        ] );



        Upazila::create( [
            'upazila_id'=>454,
            'district_id'=>53,
            'name'=>'Birganj',
            'bn_name'=>'বীরগঞ্জ',
            'lang_key'=>'birganj',
            'latitude_longitude'=>'25.944173, 88.631160',
            'is_active'=>1,
            'ref_upazila_id'=>12,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:45',
            'updated_at'=>'2018-03-19 07:30:45'
        ] );



        Upazila::create( [
            'upazila_id'=>455,
            'district_id'=>53,
            'name'=>'Biral',
            'bn_name'=>'বিড়াল',
            'lang_key'=>'biral',
            'latitude_longitude'=>'25.644020, 88.548935',
            'is_active'=>1,
            'ref_upazila_id'=>17,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:46',
            'updated_at'=>'2018-03-19 07:30:46'
        ] );



        Upazila::create( [
            'upazila_id'=>456,
            'district_id'=>53,
            'name'=>'Bochaganj',
            'bn_name'=>'বোচাগঞ্জ',
            'lang_key'=>'bochaganj',
            'latitude_longitude'=>'25.793427, 88.461044',
            'is_active'=>1,
            'ref_upazila_id'=>21,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:46',
            'updated_at'=>'2018-03-19 07:30:46'
        ] );



        Upazila::create( [
            'upazila_id'=>457,
            'district_id'=>53,
            'name'=>'Chirirbandar',
            'bn_name'=>'চিরিরবন্দর',
            'lang_key'=>'chirirbandar',
            'latitude_longitude'=>'25.687168, 88.785141',
            'is_active'=>1,
            'ref_upazila_id'=>30,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:46',
            'updated_at'=>'2018-03-19 07:30:46'
        ] );



        Upazila::create( [
            'upazila_id'=>458,
            'district_id'=>53,
            'name'=>'Fulbari',
            'bn_name'=>'ফুলবাড়িয়া',
            'lang_key'=>'fulbari',
            'latitude_longitude'=>'25.453775, 88.908059',
            'is_active'=>1,
            'ref_upazila_id'=>38,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:46',
            'updated_at'=>'2018-03-19 07:30:46'
        ] );



        Upazila::create( [
            'upazila_id'=>459,
            'district_id'=>53,
            'name'=>'Ghoraghat',
            'bn_name'=>'ঘোড়াঘাট',
            'lang_key'=>'ghoraghat',
            'latitude_longitude'=>'25.293246, 89.214990',
            'is_active'=>1,
            'ref_upazila_id'=>43,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:46',
            'updated_at'=>'2018-03-19 07:30:46'
        ] );



        Upazila::create( [
            'upazila_id'=>460,
            'district_id'=>53,
            'name'=>'Hakimpur',
            'bn_name'=>'হাকিমপুর',
            'lang_key'=>'hakimpur',
            'latitude_longitude'=>'25.290077, 89.059808',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:46',
            'updated_at'=>'2018-03-19 07:30:46'
        ] );



        Upazila::create( [
            'upazila_id'=>461,
            'district_id'=>53,
            'name'=>'Kaharole',
            'bn_name'=>'কাহারোল',
            'lang_key'=>'kaharole',
            'latitude_longitude'=>'25.796915, 88.605248',
            'is_active'=>1,
            'ref_upazila_id'=>56,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:46',
            'updated_at'=>'2018-03-19 07:30:46'
        ] );



        Upazila::create( [
            'upazila_id'=>462,
            'district_id'=>53,
            'name'=>'Khansama',
            'bn_name'=>'খানসামা',
            'lang_key'=>'khansama',
            'latitude_longitude'=>'25.860794, 88.776901',
            'is_active'=>1,
            'ref_upazila_id'=>60,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:47',
            'updated_at'=>'2018-03-19 07:30:47'
        ] );



        Upazila::create( [
            'upazila_id'=>463,
            'district_id'=>53,
            'name'=>'Dinajpur Sadar',
            'bn_name'=>'দিনাজপুর সদর',
            'lang_key'=>'dinajpur_sadar',
            'latitude_longitude'=>'25.561471, 88.665321',
            'is_active'=>1,
            'ref_upazila_id'=>64,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:47',
            'updated_at'=>'2018-03-19 07:30:47'
        ] );



        Upazila::create( [
            'upazila_id'=>464,
            'district_id'=>53,
            'name'=>'Nawabganj',
            'bn_name'=>'নবাবগঞ্জ',
            'lang_key'=>'nawabganj',
            'latitude_longitude'=>'25.431047, 89.088295',
            'is_active'=>1,
            'ref_upazila_id'=>69,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:47',
            'updated_at'=>'2018-03-19 07:30:47'
        ] );



        Upazila::create( [
            'upazila_id'=>465,
            'district_id'=>53,
            'name'=>'Parbatipur',
            'bn_name'=>'পার্বতীপুর',
            'lang_key'=>'parbatipur',
            'latitude_longitude'=>'25.611814, 88.925731',
            'is_active'=>1,
            'ref_upazila_id'=>77,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:47',
            'updated_at'=>'2018-03-19 07:30:47'
        ] );



        Upazila::create( [
            'upazila_id'=>466,
            'district_id'=>54,
            'name'=>'Fulchhari',
            'bn_name'=>'ফুলছড়ি',
            'lang_key'=>'fulchhari',
            'latitude_longitude'=>'25.268761, 89.666794',
            'is_active'=>1,
            'ref_upazila_id'=>21,
            'ref_district_id'=>32,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:47',
            'updated_at'=>'2018-03-19 07:30:47'
        ] );



        Upazila::create( [
            'upazila_id'=>467,
            'district_id'=>54,
            'name'=>'Gaibandha Sadar',
            'bn_name'=>'গাইবান্ধা সদর',
            'lang_key'=>'gaibandha_sadar',
            'latitude_longitude'=>'25.360816, 89.566715',
            'is_active'=>1,
            'ref_upazila_id'=>24,
            'ref_district_id'=>32,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:47',
            'updated_at'=>'2018-03-19 07:30:47'
        ] );



        Upazila::create( [
            'upazila_id'=>468,
            'district_id'=>54,
            'name'=>'Gobindaganj',
            'bn_name'=>'গোবিন্দগঞ্জ',
            'lang_key'=>'gobindaganj',
            'latitude_longitude'=>'25.169410, 89.379261',
            'is_active'=>1,
            'ref_upazila_id'=>30,
            'ref_district_id'=>32,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:47',
            'updated_at'=>'2018-03-19 07:30:47'
        ] );



        Upazila::create( [
            'upazila_id'=>469,
            'district_id'=>54,
            'name'=>'Palashbari',
            'bn_name'=>'পলাশবাড়ী',
            'lang_key'=>'palashbari',
            'latitude_longitude'=>'25.271522, 89.412658',
            'is_active'=>1,
            'ref_upazila_id'=>67,
            'ref_district_id'=>32,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>470,
            'district_id'=>54,
            'name'=>'Sadullapur',
            'bn_name'=>'সাদুল্যাপুর',
            'lang_key'=>'sadullapur',
            'latitude_longitude'=>'25.394473, 89.424585',
            'is_active'=>1,
            'ref_upazila_id'=>82,
            'ref_district_id'=>32,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>471,
            'district_id'=>54,
            'name'=>'Saghata',
            'bn_name'=>'সাঘাটা',
            'lang_key'=>'saghata',
            'latitude_longitude'=>'25.131309, 89.564226',
            'is_active'=>1,
            'ref_upazila_id'=>88,
            'ref_district_id'=>32,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>472,
            'district_id'=>54,
            'name'=>'Sundarganj',
            'bn_name'=>'সুন্দরগঞ্জ',
            'lang_key'=>'sundarganj',
            'latitude_longitude'=>'25.513034, 89.572637',
            'is_active'=>1,
            'ref_upazila_id'=>91,
            'ref_district_id'=>32,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>473,
            'district_id'=>55,
            'name'=>'Bhurungamari',
            'bn_name'=>'ভুরুঙ্গামারি',
            'lang_key'=>'bhurungamari',
            'latitude_longitude'=>'26.108665, 89.702113',
            'is_active'=>1,
            'ref_upazila_id'=>6,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>474,
            'district_id'=>55,
            'name'=>'Char Rajibpur',
            'bn_name'=>'চর রাজিবপুর',
            'lang_key'=>'char_rajibpur',
            'latitude_longitude'=>'25.57319189,89.75897066',
            'is_active'=>1,
            'ref_upazila_id'=>8,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>475,
            'district_id'=>55,
            'name'=>'Chilmari',
            'bn_name'=>'চিলমারি',
            'lang_key'=>'chilmari',
            'latitude_longitude'=>'25.58310153,89.67931978',
            'is_active'=>1,
            'ref_upazila_id'=>9,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>476,
            'district_id'=>55,
            'name'=>'Phulbari Sadar',
            'bn_name'=>'ফুলবাড়ী সদর',
            'lang_key'=>'phulbari_sadar',
            'latitude_longitude'=>'25.923244936,89.591429158',
            'is_active'=>1,
            'ref_upazila_id'=>18,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>477,
            'district_id'=>55,
            'name'=>'Kurigram Sadar',
            'bn_name'=>'কুড়িগ্রাম সদর',
            'lang_key'=>'kurigram_sadar',
            'latitude_longitude'=>'25.833302, 89.692680',
            'is_active'=>1,
            'ref_upazila_id'=>52,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>478,
            'district_id'=>55,
            'name'=>'Nageshwari',
            'bn_name'=>'নাগেশ্বরী',
            'lang_key'=>'nageshwari',
            'latitude_longitude'=>'25.964931, 89.689400',
            'is_active'=>1,
            'ref_upazila_id'=>61,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:48',
            'updated_at'=>'2018-03-19 07:30:48'
        ] );



        Upazila::create( [
            'upazila_id'=>479,
            'district_id'=>55,
            'name'=>'Rajarhat',
            'bn_name'=>'রাজারহাট',
            'lang_key'=>'rajarhat',
            'latitude_longitude'=>'25.785708, 89.543292',
            'is_active'=>1,
            'ref_upazila_id'=>77,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:49',
            'updated_at'=>'2018-03-19 07:30:49'
        ] );



        Upazila::create( [
            'upazila_id'=>480,
            'district_id'=>55,
            'name'=>'Raumari',
            'bn_name'=>'রৌমারী',
            'lang_key'=>'raumari',
            'latitude_longitude'=>'25.554609115,89.83450166',
            'is_active'=>1,
            'ref_upazila_id'=>79,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:49',
            'updated_at'=>'2018-03-19 07:30:49'
        ] );



        Upazila::create( [
            'upazila_id'=>481,
            'district_id'=>55,
            'name'=>'Ulipur',
            'bn_name'=>'উলিপুর',
            'lang_key'=>'ulipur',
            'latitude_longitude'=>'25.708187, 89.688136',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:49',
            'updated_at'=>'2018-03-19 07:30:49'
        ] );



        Upazila::create( [
            'upazila_id'=>482,
            'district_id'=>56,
            'name'=>'Aditmari',
            'bn_name'=>'আদিতমারি',
            'lang_key'=>'aditmari',
            'latitude_longitude'=>'25.947593, 89.385805',
            'is_active'=>1,
            'ref_upazila_id'=>2,
            'ref_district_id'=>52,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:49',
            'updated_at'=>'2018-03-19 07:30:49'
        ] );



        Upazila::create( [
            'upazila_id'=>483,
            'district_id'=>56,
            'name'=>'Hatibandha',
            'bn_name'=>'হাতিবান্ধা',
            'lang_key'=>'hatibandha',
            'latitude_longitude'=>'26.102817, 89.141252',
            'is_active'=>1,
            'ref_upazila_id'=>33,
            'ref_district_id'=>52,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:49',
            'updated_at'=>'2018-03-19 07:30:49'
        ] );



        Upazila::create( [
            'upazila_id'=>484,
            'district_id'=>56,
            'name'=>'Kaligang',
            'bn_name'=>'কালিগাং',
            'lang_key'=>'kaligang',
            'latitude_longitude'=>'25.985544, 89.249247',
            'is_active'=>1,
            'ref_upazila_id'=>39,
            'ref_district_id'=>52,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:49',
            'updated_at'=>'2018-03-19 07:30:49'
        ] );



        Upazila::create( [
            'upazila_id'=>485,
            'district_id'=>56,
            'name'=>'Lalmonirhat Sadar',
            'bn_name'=>'লালমনিরহাট সদর',
            'lang_key'=>'lalmonirhat_sadar',
            'latitude_longitude'=>'25.870580, 89.465413',
            'is_active'=>1,
            'ref_upazila_id'=>55,
            'ref_district_id'=>52,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:49',
            'updated_at'=>'2018-03-19 07:30:49'
        ] );



        Upazila::create( [
            'upazila_id'=>486,
            'district_id'=>56,
            'name'=>'Patgram',
            'bn_name'=>'পাটগ্রাম',
            'lang_key'=>'patgram',
            'latitude_longitude'=>'26.348021, 89.047284',
            'is_active'=>1,
            'ref_upazila_id'=>70,
            'ref_district_id'=>52,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:49',
            'updated_at'=>'2018-03-19 07:30:49'
        ] );



        Upazila::create( [
            'upazila_id'=>487,
            'district_id'=>57,
            'name'=>'Dimla',
            'bn_name'=>'ডিমলা',
            'lang_key'=>'dimla',
            'latitude_longitude'=>'26.179335, 88.982251',
            'is_active'=>1,
            'ref_upazila_id'=>12,
            'ref_district_id'=>73,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:49',
            'updated_at'=>'2018-03-19 07:30:49'
        ] );



        Upazila::create( [
            'upazila_id'=>488,
            'district_id'=>57,
            'name'=>'Domar',
            'bn_name'=>'ডোমার',
            'lang_key'=>'domar',
            'latitude_longitude'=>'26.163149, 88.839515',
            'is_active'=>1,
            'ref_upazila_id'=>15,
            'ref_district_id'=>73,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>489,
            'district_id'=>57,
            'name'=>'Jaldhaka',
            'bn_name'=>'জলঢাকা',
            'lang_key'=>'jaldhaka',
            'latitude_longitude'=>'26.026777, 89.009468',
            'is_active'=>1,
            'ref_upazila_id'=>36,
            'ref_district_id'=>73,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>490,
            'district_id'=>57,
            'name'=>'Kishoreganj',
            'bn_name'=>'কিশোরগঞ্জ',
            'lang_key'=>'kishoreganj',
            'latitude_longitude'=>'25.910721, 89.060623',
            'is_active'=>1,
            'ref_upazila_id'=>45,
            'ref_district_id'=>73,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>491,
            'district_id'=>57,
            'name'=>'Nilphamari Sadar',
            'bn_name'=>'নীলফামারী সদর',
            'lang_key'=>'nilphamari_sadar',
            'latitude_longitude'=>'25.949155, 88.853119',
            'is_active'=>1,
            'ref_upazila_id'=>64,
            'ref_district_id'=>73,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>492,
            'district_id'=>57,
            'name'=>'Saidpur',
            'bn_name'=>'সৈয়দপুর',
            'lang_key'=>'saidpur',
            'latitude_longitude'=>'25.810559, 88.914410',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>73,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>493,
            'district_id'=>58,
            'name'=>'Atwari',
            'bn_name'=>'আটোয়ারি',
            'lang_key'=>'atwari',
            'latitude_longitude'=>'26.264444, 88.427656',
            'is_active'=>1,
            'ref_upazila_id'=>4,
            'ref_district_id'=>77,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>494,
            'district_id'=>58,
            'name'=>'Boda',
            'bn_name'=>'বোদা',
            'lang_key'=>'boda',
            'latitude_longitude'=>'26.260325, 88.625839',
            'is_active'=>1,
            'ref_upazila_id'=>25,
            'ref_district_id'=>77,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>495,
            'district_id'=>58,
            'name'=>'Debiganj',
            'bn_name'=>'দেবীগঞ্জ',
            'lang_key'=>'debiganj',
            'latitude_longitude'=>'26.121223, 88.725918',
            'is_active'=>1,
            'ref_upazila_id'=>34,
            'ref_district_id'=>77,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>496,
            'district_id'=>58,
            'name'=>'Panchagarh Sadar',
            'bn_name'=>'পঞ্চগড় সদর',
            'lang_key'=>'panchagarh_sadar',
            'latitude_longitude'=>'26.385667, 88.602244',
            'is_active'=>1,
            'ref_upazila_id'=>73,
            'ref_district_id'=>77,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>497,
            'district_id'=>58,
            'name'=>'Tentulia',
            'bn_name'=>'তেঁতুলিয়া',
            'lang_key'=>'tentulia',
            'latitude_longitude'=>'26.50152388363,88.4388539208',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>77,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>498,
            'district_id'=>59,
            'name'=>'Badarganj',
            'bn_name'=>'বদরগঞ্জ',
            'lang_key'=>'badarganj',
            'latitude_longitude'=>'25.656225, 89.068639',
            'is_active'=>1,
            'ref_upazila_id'=>3,
            'ref_district_id'=>85,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:50',
            'updated_at'=>'2018-03-19 07:30:50'
        ] );



        Upazila::create( [
            'upazila_id'=>499,
            'district_id'=>59,
            'name'=>'Gangachara',
            'bn_name'=>'গঙ্গাচরা',
            'lang_key'=>'gangachara',
            'latitude_longitude'=>'25.863626, 89.222714',
            'is_active'=>1,
            'ref_upazila_id'=>27,
            'ref_district_id'=>85,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:51',
            'updated_at'=>'2018-03-19 07:30:51'
        ] );



        Upazila::create( [
            'upazila_id'=>500,
            'district_id'=>59,
            'name'=>'Kaunia',
            'bn_name'=>'কাউনিয়া',
            'lang_key'=>'kaunia',
            'latitude_longitude'=>'25.773229, 89.402444',
            'is_active'=>1,
            'ref_upazila_id'=>42,
            'ref_district_id'=>85,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:51',
            'updated_at'=>'2018-03-19 07:30:51'
        ] );



        Upazila::create( [
            'upazila_id'=>501,
            'district_id'=>59,
            'name'=>'Rangpur Sadar',
            'bn_name'=>'রংপুর সদর',
            'lang_key'=>'rangpur_sadar',
            'latitude_longitude'=>'25.756093, 89.216578',
            'is_active'=>1,
            'ref_upazila_id'=>49,
            'ref_district_id'=>85,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:51',
            'updated_at'=>'2018-03-19 07:30:51'
        ] );



        Upazila::create( [
            'upazila_id'=>502,
            'district_id'=>59,
            'name'=>'Mithapukur',
            'bn_name'=>'মিঠাপুকুর',
            'lang_key'=>'mithapukur',
            'latitude_longitude'=>'25.596008, 89.267810',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>85,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:51',
            'updated_at'=>'2018-03-19 07:30:51'
        ] );



        Upazila::create( [
            'upazila_id'=>503,
            'district_id'=>59,
            'name'=>'Pirgachha',
            'bn_name'=>'পীরগাছা',
            'lang_key'=>'pirgachha',
            'latitude_longitude'=>'25.669038, 89.448612',
            'is_active'=>1,
            'ref_upazila_id'=>73,
            'ref_district_id'=>85,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:51',
            'updated_at'=>'2018-03-19 07:30:51'
        ] );



        Upazila::create( [
            'upazila_id'=>504,
            'district_id'=>59,
            'name'=>'Pirganj',
            'bn_name'=>'পীরগঞ্জ',
            'lang_key'=>'pirganj',
            'latitude_longitude'=>'25.861523, 88.358476',
            'is_active'=>1,
            'ref_upazila_id'=>76,
            'ref_district_id'=>85,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:51',
            'updated_at'=>'2018-03-19 07:30:51'
        ] );



        Upazila::create( [
            'upazila_id'=>505,
            'district_id'=>59,
            'name'=>'Taraganj',
            'bn_name'=>'তারাগঞ্জ',
            'lang_key'=>'taraganj',
            'latitude_longitude'=>'25.789699, 89.039938',
            'is_active'=>1,
            'ref_upazila_id'=>92,
            'ref_district_id'=>85,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:51',
            'updated_at'=>'2018-03-19 07:30:51'
        ] );



        Upazila::create( [
            'upazila_id'=>506,
            'district_id'=>60,
            'name'=>'Baliadangi',
            'bn_name'=>'বালিয়াডাঙ্গি',
            'lang_key'=>'baliadangi',
            'latitude_longitude'=>'26.114635, 88.278740',
            'is_active'=>1,
            'ref_upazila_id'=>8,
            'ref_district_id'=>94,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:51',
            'updated_at'=>'2018-03-19 07:30:51'
        ] );



        Upazila::create( [
            'upazila_id'=>507,
            'district_id'=>60,
            'name'=>'Haripur',
            'bn_name'=>'হরিপুর',
            'lang_key'=>'haripur',
            'latitude_longitude'=>'25.892158, 88.149994',
            'is_active'=>1,
            'ref_upazila_id'=>51,
            'ref_district_id'=>94,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:52',
            'updated_at'=>'2018-03-19 07:30:52'
        ] );



        Upazila::create( [
            'upazila_id'=>508,
            'district_id'=>60,
            'name'=>'Pirganj',
            'bn_name'=>'পীরগঞ্জ',
            'lang_key'=>'pirganj',
            'latitude_longitude'=>'25.861523, 88.358476',
            'is_active'=>1,
            'ref_upazila_id'=>82,
            'ref_district_id'=>94,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:52',
            'updated_at'=>'2018-03-19 07:30:52'
        ] );



        Upazila::create( [
            'upazila_id'=>509,
            'district_id'=>60,
            'name'=>'Ranisankail',
            'bn_name'=>'রাণীসংকইল',
            'lang_key'=>'ranisankail',
            'latitude_longitude'=>'25.941088, 88.253677',
            'is_active'=>1,
            'ref_upazila_id'=>86,
            'ref_district_id'=>94,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:52',
            'updated_at'=>'2018-03-19 07:30:52'
        ] );



        Upazila::create( [
            'upazila_id'=>510,
            'district_id'=>60,
            'name'=>'Thakurgaon Sadar',
            'bn_name'=>'ঠাকুরগাঁও সদর',
            'lang_key'=>'thakurgaon_sadar',
            'latitude_longitude'=>'26.092415, 88.474090',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>94,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:30:52',
            'updated_at'=>'2018-03-19 07:30:52'
        ] );



        Upazila::create( [
            'upazila_id'=>511,
            'district_id'=>61,
            'name'=>'Bakshiganj',
            'bn_name'=>'বকশীগঞ্জ',
            'lang_key'=>'bakshiganj',
            'latitude_longitude'=>'25.227156,89.857166',
            'is_active'=>1,
            'ref_upazila_id'=>7,
            'ref_district_id'=>39,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:52',
            'updated_at'=>'2018-03-19 07:30:52'
        ] );



        Upazila::create( [
            'upazila_id'=>512,
            'district_id'=>61,
            'name'=>'Dewanganj',
            'bn_name'=>'দেওয়ানগঞ্জ',
            'lang_key'=>'dewanganj',
            'latitude_longitude'=>'25.317826,89.769705',
            'is_active'=>1,
            'ref_upazila_id'=>15,
            'ref_district_id'=>39,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:52',
            'updated_at'=>'2018-03-19 07:30:52'
        ] );



        Upazila::create( [
            'upazila_id'=>513,
            'district_id'=>61,
            'name'=>'Islampur',
            'bn_name'=>'ইসলামপুর',
            'lang_key'=>'islampur',
            'latitude_longitude'=>'25.085684,89.750745',
            'is_active'=>1,
            'ref_upazila_id'=>29,
            'ref_district_id'=>39,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:52',
            'updated_at'=>'2018-03-19 07:30:52'
        ] );



        Upazila::create( [
            'upazila_id'=>514,
            'district_id'=>61,
            'name'=>'Jamalpur Sadar',
            'bn_name'=>'জামালপুর সদর',
            'lang_key'=>'jamalpur_sadar',
            'latitude_longitude'=>'24.859963,90.005117',
            'is_active'=>1,
            'ref_upazila_id'=>36,
            'ref_district_id'=>39,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:52',
            'updated_at'=>'2018-03-19 07:30:52'
        ] );



        Upazila::create( [
            'upazila_id'=>515,
            'district_id'=>61,
            'name'=>'Madarganj',
            'bn_name'=>'মাদারগঞ্জ',
            'lang_key'=>'madarganj',
            'latitude_longitude'=>'24.892863,89.734514',
            'is_active'=>1,
            'ref_upazila_id'=>58,
            'ref_district_id'=>39,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:52',
            'updated_at'=>'2018-03-19 07:30:52'
        ] );



        Upazila::create( [
            'upazila_id'=>516,
            'district_id'=>61,
            'name'=>'Melandaha',
            'bn_name'=>'মেলানদাহা',
            'lang_key'=>'melandaha',
            'latitude_longitude'=>'24.935946,89.830999',
            'is_active'=>1,
            'ref_upazila_id'=>61,
            'ref_district_id'=>39,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:53',
            'updated_at'=>'2018-03-19 07:30:53'
        ] );



        Upazila::create( [
            'upazila_id'=>517,
            'district_id'=>61,
            'name'=>'Sarishabari',
            'bn_name'=>'সরিষাবাড়ি ',
            'lang_key'=>'sarishabari',
            'latitude_longitude'=>'24.728277,89.836867',
            'is_active'=>1,
            'ref_upazila_id'=>85,
            'ref_district_id'=>39,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:53',
            'updated_at'=>'2018-03-19 07:30:53'
        ] );



        Upazila::create( [
            'upazila_id'=>518,
            'district_id'=>62,
            'name'=>'Bhaluka',
            'bn_name'=>'ভালুকা',
            'lang_key'=>'bhaluka',
            'latitude_longitude'=>'24.412875,90.323741',
            'is_active'=>1,
            'ref_upazila_id'=>13,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:53',
            'updated_at'=>'2018-03-19 07:30:53'
        ] );



        Upazila::create( [
            'upazila_id'=>519,
            'district_id'=>62,
            'name'=>'Dhobaura',
            'bn_name'=>'ধবারুয়া',
            'lang_key'=>'dhobaura',
            'latitude_longitude'=>'25.116888,90.514858',
            'is_active'=>1,
            'ref_upazila_id'=>16,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:53',
            'updated_at'=>'2018-03-19 07:30:53'
        ] );



        Upazila::create( [
            'upazila_id'=>520,
            'district_id'=>62,
            'name'=>'Fulbaria',
            'bn_name'=>'ফুলবাড়িয়া',
            'lang_key'=>'fulbaria',
            'latitude_longitude'=>'24.611705,90.246108',
            'is_active'=>1,
            'ref_upazila_id'=>20,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:53',
            'updated_at'=>'2018-03-19 07:30:53'
        ] );



        Upazila::create( [
            'upazila_id'=>521,
            'district_id'=>62,
            'name'=>'Gaffargaon',
            'bn_name'=>'গফরগাঁও',
            'lang_key'=>'gaffargaon',
            'latitude_longitude'=>'24.423223,90.511754',
            'is_active'=>1,
            'ref_upazila_id'=>22,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>522,
            'district_id'=>62,
            'name'=>'Gauripur',
            'bn_name'=>'গৌরিপুর',
            'lang_key'=>'gauripur',
            'latitude_longitude'=>'24.745809372166,90.58118790527',
            'is_active'=>1,
            'ref_upazila_id'=>23,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>523,
            'district_id'=>62,
            'name'=>'Haluaghat',
            'bn_name'=>'হালুয়াঘাট',
            'lang_key'=>'haluaghat',
            'latitude_longitude'=>'25.089357,90.351095',
            'is_active'=>1,
            'ref_upazila_id'=>24,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>524,
            'district_id'=>62,
            'name'=>'Ishwarganj',
            'bn_name'=>'ঈশ্বরগঞ্জ',
            'lang_key'=>'ishwarganj',
            'latitude_longitude'=>'24.651625,90.598722',
            'is_active'=>1,
            'ref_upazila_id'=>31,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>525,
            'district_id'=>62,
            'name'=>'Mymensingh Sadar',
            'bn_name'=>'ময়মনসিং সদর',
            'lang_key'=>'mymensingh_sadar',
            'latitude_longitude'=>'24.778072,90.391677',
            'is_active'=>1,
            'ref_upazila_id'=>52,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>526,
            'district_id'=>62,
            'name'=>'Muktagachha',
            'bn_name'=>'মুক্তাগাছা',
            'lang_key'=>'muktagachha',
            'latitude_longitude'=>'24.767369,90.254509',
            'is_active'=>1,
            'ref_upazila_id'=>65,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>527,
            'district_id'=>62,
            'name'=>'Nandail',
            'bn_name'=>'নন্দাইল',
            'lang_key'=>'nandail',
            'latitude_longitude'=>'24.5348564669,90.6731984033',
            'is_active'=>1,
            'ref_upazila_id'=>72,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>528,
            'district_id'=>62,
            'name'=>'Phulpur',
            'bn_name'=>'ফুলপুর',
            'lang_key'=>'phulpur',
            'latitude_longitude'=>'24.953320,90.330091',
            'is_active'=>1,
            'ref_upazila_id'=>81,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>529,
            'district_id'=>62,
            'name'=>'Trishal',
            'bn_name'=>'ত্রিশাল',
            'lang_key'=>'trishal',
            'latitude_longitude'=>'24.575431,90.434528',
            'is_active'=>1,
            'ref_upazila_id'=>94,
            'ref_district_id'=>61,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>530,
            'district_id'=>63,
            'name'=>'Atpara',
            'bn_name'=>'আটপাড়া',
            'lang_key'=>'atpara',
            'latitude_longitude'=>'24.796477,90.855772',
            'is_active'=>1,
            'ref_upazila_id'=>4,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>531,
            'district_id'=>63,
            'name'=>'Barhatta',
            'bn_name'=>'বরহাট্টা',
            'lang_key'=>'barhatta',
            'latitude_longitude'=>'24.926990,90.897378',
            'is_active'=>1,
            'ref_upazila_id'=>9,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:54',
            'updated_at'=>'2018-03-19 07:30:54'
        ] );



        Upazila::create( [
            'upazila_id'=>532,
            'district_id'=>63,
            'name'=>'Durgapur',
            'bn_name'=>'দুর্গাপুর',
            'lang_key'=>'durgapur',
            'latitude_longitude'=>'24.465160, 88.762061',
            'is_active'=>1,
            'ref_upazila_id'=>18,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>533,
            'district_id'=>63,
            'name'=>'Khaliajuri',
            'bn_name'=>'খালিয়াজুরি',
            'lang_key'=>'khaliajuri',
            'latitude_longitude'=>'24.711431,91.118265',
            'is_active'=>1,
            'ref_upazila_id'=>38,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>534,
            'district_id'=>63,
            'name'=>'Kalmakanda',
            'bn_name'=>'কলমাকান্দা',
            'lang_key'=>'kalmakanda',
            'latitude_longitude'=>'25.094067,90.878380',
            'is_active'=>1,
            'ref_upazila_id'=>40,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>535,
            'district_id'=>63,
            'name'=>'Kendua',
            'bn_name'=>'কেন্দুয়া',
            'lang_key'=>'kendua',
            'latitude_longitude'=>'24.693617,90.787099',
            'is_active'=>1,
            'ref_upazila_id'=>47,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>536,
            'district_id'=>63,
            'name'=>'Madan',
            'bn_name'=>'মদন',
            'lang_key'=>'madan',
            'latitude_longitude'=>'24.673196,90.968317',
            'is_active'=>1,
            'ref_upazila_id'=>56,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>537,
            'district_id'=>63,
            'name'=>'Mohanganj',
            'bn_name'=>'মোহনগঞ্জ',
            'lang_key'=>'mohanganj',
            'latitude_longitude'=>'24.827736,91.020642',
            'is_active'=>1,
            'ref_upazila_id'=>63,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>538,
            'district_id'=>63,
            'name'=>'Netrokona Sadar',
            'bn_name'=>'নেত্রকোনা সদর',
            'lang_key'=>'netrokona_sadar',
            'latitude_longitude'=>'24.893514,90.737252',
            'is_active'=>1,
            'ref_upazila_id'=>74,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>539,
            'district_id'=>63,
            'name'=>'Purbadhala',
            'bn_name'=>'পূর্বধলা',
            'lang_key'=>'purbadhala',
            'latitude_longitude'=>'24.955957,90.593078',
            'is_active'=>1,
            'ref_upazila_id'=>83,
            'ref_district_id'=>72,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>540,
            'district_id'=>64,
            'name'=>'Jhenaigati',
            'bn_name'=>'ঝিনাইগাতি',
            'lang_key'=>'jhenaigati',
            'latitude_longitude'=>'25.185961,90.057709',
            'is_active'=>1,
            'ref_upazila_id'=>37,
            'ref_district_id'=>89,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>541,
            'district_id'=>64,
            'name'=>'Nakla',
            'bn_name'=>'নাকলা',
            'lang_key'=>'nakla',
            'latitude_longitude'=>'24.968667,90.190069',
            'is_active'=>1,
            'ref_upazila_id'=>67,
            'ref_district_id'=>89,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:55',
            'updated_at'=>'2018-03-19 07:30:55'
        ] );



        Upazila::create( [
            'upazila_id'=>542,
            'district_id'=>64,
            'name'=>'Nalitabari',
            'bn_name'=>'নালিতাবাড়ি',
            'lang_key'=>'nalitabari',
            'latitude_longitude'=>'25.126605,90.169289',
            'is_active'=>1,
            'ref_upazila_id'=>70,
            'ref_district_id'=>89,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:56',
            'updated_at'=>'2018-03-19 07:30:56'
        ] );



        Upazila::create( [
            'upazila_id'=>543,
            'district_id'=>64,
            'name'=>'Sherpur Sadar',
            'bn_name'=>'শেরপুর সদর',
            'lang_key'=>'sherpur_sadar',
            'latitude_longitude'=>'25.014791,90.030467',
            'is_active'=>1,
            'ref_upazila_id'=>88,
            'ref_district_id'=>89,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:56',
            'updated_at'=>'2018-03-19 07:30:56'
        ] );



        Upazila::create( [
            'upazila_id'=>544,
            'district_id'=>64,
            'name'=>'Sreebardi',
            'bn_name'=>'শ্রীবরদি',
            'lang_key'=>'sreebardi',
            'latitude_longitude'=>'25.211724,89.932955',
            'is_active'=>1,
            'ref_upazila_id'=>90,
            'ref_district_id'=>89,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:30:56',
            'updated_at'=>'2018-03-19 07:30:56'
        ] );
    }
}
