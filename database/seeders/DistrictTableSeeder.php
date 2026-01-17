<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\District;

class DistrictTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        District::create( [
            'district_id'=>1,
            'division_id'=>1,
            'name'=>'Barguna',
            'bn_name'=>'বরগুনা',
            'lang_key'=>'barguna',
            'latitude_longitude'=>'22.18258204033918,90.12594958563534',
            'is_active'=>1,
            'ref_district_id'=>4,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:27:55',
            'updated_at'=>'2018-03-19 07:27:55'
        ] );

        District::create( [
            'district_id'=>2,
            'division_id'=>1,
            'name'=>'Barisal',
            'bn_name'=>'বরিশাল',
            'lang_key'=>'barisal',
            'latitude_longitude'=>'22.885839286856708,90.25025897790056',
            'is_active'=>1,
            'ref_district_id'=>6,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:27:55',
            'updated_at'=>'2018-03-19 07:27:55'
        ] );

        District::create( [
            'district_id'=>3,
            'division_id'=>1,
            'name'=>'Bhola',
            'bn_name'=>'ভোলা',
            'lang_key'=>'bhola',
            'latitude_longitude'=>'22.319207010324888,90.76303522099442',
            'is_active'=>1,
            'ref_district_id'=>9,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:27:55',
            'updated_at'=>'2018-03-19 07:27:55'
        ] );

        District::create( [
            'district_id'=>4,
            'division_id'=>1,
            'name'=>'Jhalokati',
            'bn_name'=>'ঝালকাঠি',
            'lang_key'=>'jhalokati',
            'latitude_longitude'=>'22.613573222238458,90.17256560773478',
            'is_active'=>1,
            'ref_district_id'=>42,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:27:55',
            'updated_at'=>'2018-03-19 07:27:55'
        ] );

        District::create( [
            'district_id'=>5,
            'division_id'=>1,
            'name'=>'Patuakhali',
            'bn_name'=>'পটুয়াখালী',
            'lang_key'=>'patuakhali',
            'latitude_longitude'=>'22.36232400932606,90.43672306629833',
            'is_active'=>1,
            'ref_district_id'=>78,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:27:55',
            'updated_at'=>'2018-03-19 07:27:55'
        ] );

        District::create( [
            'district_id'=>6,
            'division_id'=>1,
            'name'=>'Pirojpur',
            'bn_name'=>'পিরোজপুর',
            'lang_key'=>'pirojpur',
            'latitude_longitude'=>'22.692442839425198,89.99387085635362',
            'is_active'=>1,
            'ref_district_id'=>79,
            'ref_division_id'=>10,
            'created_at'=>'2018-03-19 07:27:55',
            'updated_at'=>'2018-03-19 07:27:55'
        ] );

        District::create( [
            'district_id'=>7,
            'division_id'=>2,
            'name'=>'Bandarban',
            'bn_name'=>'বান্দরবান',
            'lang_key'=>'bandarban',
            'latitude_longitude'=>'21.7863414794451,92.3479799723757',
            'is_active'=>1,
            'ref_district_id'=>3,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:56',
            'updated_at'=>'2018-03-19 07:27:56'
        ] );

        District::create( [
            'district_id'=>8,
            'division_id'=>2,
            'name'=>'Brahmanbaria',
            'bn_name'=>'ব্রাহ্মণবাড়িয়া',
            'lang_key'=>'brahmanbaria',
            'latitude_longitude'=>'23.9676173,91.1100925',
            'is_active'=>1,
            'ref_district_id'=>12,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:56',
            'updated_at'=>'2018-03-19 07:27:56'
        ] );

        District::create( [
            'district_id'=>9,
            'division_id'=>2,
            'name'=>'Chandpur',
            'bn_name'=>'চাঁদপুর',
            'lang_key'=>'chandpur',
            'latitude_longitude'=>'23.293214851677508,90.79411256906076',
            'is_active'=>1,
            'ref_district_id'=>13,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:56',
            'updated_at'=>'2018-03-19 07:27:56'
        ] );

        District::create( [
            'district_id'=>10,
            'division_id'=>2,
            'name'=>'Chittagong',
            'bn_name'=>'চট্টগ্রাম',
            'lang_key'=>'chittagong',
            'latitude_longitude'=>'22.699610556648427,91.67981698895028',
            'is_active'=>1,
            'ref_district_id'=>15,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:56',
            'updated_at'=>'2018-03-19 07:27:56'
        ] );

        District::create( [
            'district_id'=>11,
            'division_id'=>2,
            'name'=>'Comilla',
            'bn_name'=>'কুমিল্লা',
            'lang_key'=>'comilla',
            'latitude_longitude'=>'23.507124756142414,91.03496201657458',
            'is_active'=>1,
            'ref_district_id'=>19,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:56',
            'updated_at'=>'2018-03-19 07:27:56'
        ] );

        District::create( [
            'district_id'=>12,
            'division_id'=>2,
            'name'=>'Cox\'s Bazar',
            'bn_name'=>'কক্স বাজার',
            'lang_key'=>'cox-s_bazar',
            'latitude_longitude'=>'21.428752, 92.003245',
            'is_active'=>1,
            'ref_district_id'=>22,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:56',
            'updated_at'=>'2018-03-19 07:27:56'
        ] );

        District::create( [
            'district_id'=>13,
            'division_id'=>2,
            'name'=>'Feni',
            'bn_name'=>'ফেনী',
            'lang_key'=>'feni',
            'latitude_longitude'=>'22.993162973695462,91.3845821823204',
            'is_active'=>1,
            'ref_district_id'=>30,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:56',
            'updated_at'=>'2018-03-19 07:27:56'
        ] );

        District::create( [
            'district_id'=>14,
            'division_id'=>2,
            'name'=>'Khagrachhari',
            'bn_name'=>'খাগড়াছড়ি',
            'lang_key'=>'khagrachhari',
            'latitude_longitude'=>'23.186130604466783,91.92843577348071',
            'is_active'=>1,
            'ref_district_id'=>46,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>15,
            'division_id'=>2,
            'name'=>'Lakshmipur',
            'bn_name'=>'লক্ষ্মীপুর',
            'lang_key'=>'lakshmipur',
            'latitude_longitude'=>'22.94308917507606,90.82518991712709',
            'is_active'=>1,
            'ref_district_id'=>51,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>16,
            'division_id'=>2,
            'name'=>'Noakhali',
            'bn_name'=>'নোয়াখালী',
            'lang_key'=>'noakhali',
            'latitude_longitude'=>'22.828565241179202,91.10488604972375',
            'is_active'=>1,
            'ref_district_id'=>75,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>17,
            'division_id'=>2,
            'name'=>'Rangamati',
            'bn_name'=>'রাঙ্গামাটি',
            'lang_key'=>'rangamati',
            'latitude_longitude'=>'22.749774070240218,92.20036256906076',
            'is_active'=>1,
            'ref_district_id'=>84,
            'ref_division_id'=>20,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>18,
            'division_id'=>3,
            'name'=>'Dhaka',
            'bn_name'=>'ঢাকা',
            'lang_key'=>'dhaka',
            'latitude_longitude'=>'23.777787435638693,90.34829535419772',
            'is_active'=>1,
            'ref_district_id'=>26,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>19,
            'division_id'=>3,
            'name'=>'Faridpur',
            'bn_name'=>'ফরিদপুর',
            'lang_key'=>'faridpur',
            'latitude_longitude'=>'23.52137311231963,89.8617921270718',
            'is_active'=>1,
            'ref_district_id'=>29,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>20,
            'division_id'=>3,
            'name'=>'Gazipur',
            'bn_name'=>'গাজীপুর',
            'lang_key'=>'gazipur',
            'latitude_longitude'=>'24.07584917599382,90.4211843922651',
            'is_active'=>1,
            'ref_district_id'=>33,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>21,
            'division_id'=>3,
            'name'=>'Gopalganj',
            'bn_name'=>'গোপালগঞ্জ',
            'lang_key'=>'gopalganj',
            'latitude_longitude'=>'23.04321820944091,89.88510013812152',
            'is_active'=>1,
            'ref_district_id'=>35,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>22,
            'division_id'=>3,
            'name'=>'Kishoregonj',
            'bn_name'=>'কিশোরগঞ্জ',
            'lang_key'=>'kishoregonj',
            'latitude_longitude'=>'24.4336488,90.7757376',
            'is_active'=>1,
            'ref_district_id'=>48,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>23,
            'division_id'=>3,
            'name'=>'Madaripur',
            'bn_name'=>'মাদারীপুর',
            'lang_key'=>'madaripur',
            'latitude_longitude'=>'23.228974615311728,90.10264157458562',
            'is_active'=>1,
            'ref_district_id'=>54,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>24,
            'division_id'=>3,
            'name'=>'Manikganj',
            'bn_name'=>'মানিকগঞ্জ',
            'lang_key'=>'manikganj',
            'latitude_longitude'=>'23.862869402871613,89.95502417127068',
            'is_active'=>1,
            'ref_district_id'=>56,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:57',
            'updated_at'=>'2018-03-19 07:27:57'
        ] );

        District::create( [
            'district_id'=>25,
            'division_id'=>3,
            'name'=>'Munshiganj',
            'bn_name'=>'মুন্সিগঞ্জ',
            'lang_key'=>'munshiganj',
            'latitude_longitude'=>'23.542742754977322,90.32795234806633',
            'is_active'=>1,
            'ref_district_id'=>59,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>26,
            'division_id'=>3,
            'name'=>'Narayanganj',
            'bn_name'=>'নারায়াণগঞ্জ',
            'lang_key'=>'narayanganj',
            'latitude_longitude'=>'23.75624782133389,90.56880179558016',
            'is_active'=>1,
            'ref_district_id'=>67,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>27,
            'division_id'=>3,
            'name'=>'Narsingdi',
            'bn_name'=>'নরসিংদী',
            'lang_key'=>'narsingdi',
            'latitude_longitude'=>'24.004895041256667,90.77080455801104',
            'is_active'=>1,
            'ref_district_id'=>68,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>28,
            'division_id'=>3,
            'name'=>'Rajbari',
            'bn_name'=>'রাজবাড়ি',
            'lang_key'=>'rajbari',
            'latitude_longitude'=>'23.727800626275748,89.51994129834247',
            'is_active'=>1,
            'ref_district_id'=>82,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>29,
            'division_id'=>3,
            'name'=>'Shariatpur',
            'bn_name'=>'শরীয়তপুর',
            'lang_key'=>'shariatpur',
            'latitude_longitude'=>'23.278941919808567,90.39010704419888',
            'is_active'=>1,
            'ref_district_id'=>86,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>30,
            'division_id'=>3,
            'name'=>'Tangail',
            'bn_name'=>'টাঙ্গাইল',
            'lang_key'=>'tangail',
            'latitude_longitude'=>'24.366349944806554,89.9705628453039',
            'is_active'=>1,
            'ref_district_id'=>93,
            'ref_division_id'=>30,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>31,
            'division_id'=>4,
            'name'=>'Bagerhat',
            'bn_name'=>'বাগেরহাট',
            'lang_key'=>'bagerhat',
            'latitude_longitude'=>'22.599228426852783,89.73748273480669',
            'is_active'=>1,
            'ref_district_id'=>1,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>32,
            'division_id'=>4,
            'name'=>'Chuadanga',
            'bn_name'=>'চুয়াডাঙ্গা',
            'lang_key'=>'chuadanga',
            'latitude_longitude'=>'23.606830840901118,88.82847030386733',
            'is_active'=>1,
            'ref_district_id'=>18,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>33,
            'division_id'=>4,
            'name'=>'Jessore',
            'bn_name'=>'যশোর',
            'lang_key'=>'jessore',
            'latitude_longitude'=>'23.100401422941736,89.14701312154693',
            'is_active'=>1,
            'ref_district_id'=>41,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>34,
            'division_id'=>4,
            'name'=>'Jhenaidah',
            'bn_name'=>'ঝিনাইদহ',
            'lang_key'=>'jhenaidah',
            'latitude_longitude'=>'23.528496712175855,89.1081664364641',
            'is_active'=>1,
            'ref_district_id'=>44,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>35,
            'division_id'=>4,
            'name'=>'Khulna',
            'bn_name'=>'খুলনা',
            'lang_key'=>'khulna',
            'latitude_longitude'=>'22.75358080870271,89.46557111371294',
            'is_active'=>1,
            'ref_district_id'=>47,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:58',
            'updated_at'=>'2018-03-19 07:27:58'
        ] );

        District::create( [
            'district_id'=>36,
            'division_id'=>4,
            'name'=>'Kushtia',
            'bn_name'=>'কুষ্টিয়া',
            'lang_key'=>'kushtia',
            'latitude_longitude'=>'23.90549349664138,89.03047306629833',
            'is_active'=>1,
            'ref_district_id'=>50,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>37,
            'division_id'=>4,
            'name'=>'Magura',
            'bn_name'=>'মাগুরা',
            'lang_key'=>'magura',
            'latitude_longitude'=>'23.442988089367468,89.41117058011048',
            'is_active'=>1,
            'ref_district_id'=>55,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>38,
            'division_id'=>4,
            'name'=>'Meherpur',
            'bn_name'=>'মেহেরপুর',
            'lang_key'=>'meherpur',
            'latitude_longitude'=>'23.806015454038903,88.68085290055251',
            'is_active'=>1,
            'ref_district_id'=>57,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>39,
            'division_id'=>4,
            'name'=>'Narail',
            'bn_name'=>'নড়াইল',
            'lang_key'=>'narail',
            'latitude_longitude'=>'23.136128577783527,89.5432493093922',
            'is_active'=>1,
            'ref_district_id'=>65,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>40,
            'division_id'=>4,
            'name'=>'Satkhira',
            'bn_name'=>'সাতক্ষীরা',
            'lang_key'=>'satkhira',
            'latitude_longitude'=>'22.613573222238458,89.092627762431',
            'is_active'=>1,
            'ref_district_id'=>87,
            'ref_division_id'=>40,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>41,
            'division_id'=>5,
            'name'=>'Bogra',
            'bn_name'=>'বগুড়া',
            'lang_key'=>'bogra',
            'latitude_longitude'=>'24.84668592579591,89.36455455801104',
            'is_active'=>1,
            'ref_district_id'=>10,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>42,
            'division_id'=>5,
            'name'=>'Joypurhat',
            'bn_name'=>'জয়পুরহাট',
            'lang_key'=>'joypurhat',
            'latitude_longitude'=>'25.142437789296427,89.06155041436466',
            'is_active'=>1,
            'ref_district_id'=>38,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>43,
            'division_id'=>5,
            'name'=>'Naogaon',
            'bn_name'=>'নওগাঁ',
            'lang_key'=>'naogaon',
            'latitude_longitude'=>'24.924213489696946,88.71193024861873',
            'is_active'=>1,
            'ref_district_id'=>64,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>44,
            'division_id'=>5,
            'name'=>'Natore',
            'bn_name'=>'নাটোর',
            'lang_key'=>'natore',
            'latitude_longitude'=>'24.380503736892805,89.06931975138127',
            'is_active'=>1,
            'ref_district_id'=>69,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>45,
            'division_id'=>5,
            'name'=>'Chapai Nawabganj',
            'bn_name'=>'চোপাই নবাবগঞ্জ',
            'lang_key'=>'chapai_nawabganj',
            'latitude_longitude'=>'24.587088,88.2540748',
            'is_active'=>1,
            'ref_district_id'=>70,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>46,
            'division_id'=>5,
            'name'=>'Pabna',
            'bn_name'=>'পাবনা',
            'lang_key'=>'pabna',
            'latitude_longitude'=>'24.08294243274265,89.3257078729282',
            'is_active'=>1,
            'ref_district_id'=>76,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>47,
            'division_id'=>5,
            'name'=>'Rajshahi',
            'bn_name'=>'রাজশাহী',
            'lang_key'=>'rajshahi',
            'latitude_longitude'=>'24.48660662642268,88.62646754143645',
            'is_active'=>1,
            'ref_district_id'=>81,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:27:59',
            'updated_at'=>'2018-03-19 07:27:59'
        ] );

        District::create( [
            'district_id'=>48,
            'division_id'=>5,
            'name'=>'Sirajganj',
            'bn_name'=>'সিরাজগঞ্জ',
            'lang_key'=>'sirajganj',
            'latitude_longitude'=>'24.380503736892805,89.57432665745864',
            'is_active'=>1,
            'ref_district_id'=>88,
            'ref_division_id'=>50,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>49,
            'division_id'=>6,
            'name'=>'Habiganj',
            'bn_name'=>'হবিগঞ্জ',
            'lang_key'=>'habiganj',
            'latitude_longitude'=>'24.430029527288074,91.40012085635362',
            'is_active'=>1,
            'ref_district_id'=>36,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>50,
            'division_id'=>6,
            'name'=>'Maulvibazar',
            'bn_name'=>'মৌলভীবাজার',
            'lang_key'=>'maulvibazar',
            'latitude_longitude'=>'24.458321253254333,91.81189571823211',
            'is_active'=>1,
            'ref_district_id'=>58,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>51,
            'division_id'=>6,
            'name'=>'Sunamganj',
            'bn_name'=>'সুনামগঞ্জ',
            'lang_key'=>'sunamganj',
            'latitude_longitude'=>'24.917167540803675,91.34573549723757',
            'is_active'=>1,
            'ref_district_id'=>90,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>52,
            'division_id'=>6,
            'name'=>'Sylhet',
            'bn_name'=>'সিলেট',
            'lang_key'=>'sylhet',
            'latitude_longitude'=>'24.888979720634623,91.92843577348071',
            'is_active'=>1,
            'ref_district_id'=>91,
            'ref_division_id'=>60,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>53,
            'division_id'=>7,
            'name'=>'Dinajpur',
            'bn_name'=>'দিনাজপুর',
            'lang_key'=>'dinajpur',
            'latitude_longitude'=>'25.766780481543677,88.64200621546956',
            'is_active'=>1,
            'ref_district_id'=>27,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>54,
            'division_id'=>7,
            'name'=>'Gaibandha',
            'bn_name'=>'গাইবান্ধা',
            'lang_key'=>'gaibandha',
            'latitude_longitude'=>'25.304094647929556,89.48886395027625',
            'is_active'=>1,
            'ref_district_id'=>32,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>55,
            'division_id'=>7,
            'name'=>'Kurigram',
            'bn_name'=>'কুড়িগ্রাম',
            'lang_key'=>'kurigram',
            'latitude_longitude'=>'25.822741991137548,89.67532803867402',
            'is_active'=>1,
            'ref_district_id'=>49,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>56,
            'division_id'=>7,
            'name'=>'Lalmonirhat',
            'bn_name'=>'লালমনিরহাট',
            'lang_key'=>'lalmonirhat',
            'latitude_longitude'=>'26.018398814870153,89.22470649171271',
            'is_active'=>1,
            'ref_district_id'=>52,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>57,
            'division_id'=>7,
            'name'=>'Nilphamari',
            'bn_name'=>'নীলফামারী',
            'lang_key'=>'nilphamari',
            'latitude_longitude'=>'26.018398814870153,88.91393301104972',
            'is_active'=>1,
            'ref_district_id'=>73,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>58,
            'division_id'=>7,
            'name'=>'Panchagarh',
            'bn_name'=>'পঞ্চগড়',
            'lang_key'=>'panchagarh',
            'latitude_longitude'=>'26.283411958979674,88.54100483425418',
            'is_active'=>1,
            'ref_district_id'=>77,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:28:00',
            'updated_at'=>'2018-03-19 07:28:00'
        ] );

        District::create( [
            'district_id'=>59,
            'division_id'=>7,
            'name'=>'Rangpur',
            'bn_name'=>'রংপুর',
            'lang_key'=>'rangpur',
            'latitude_longitude'=>'25.66878434853669,89.2169371546961',
            'is_active'=>1,
            'ref_district_id'=>85,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:28:01',
            'updated_at'=>'2018-03-19 07:28:01'
        ] );

        District::create( [
            'district_id'=>60,
            'division_id'=>7,
            'name'=>'Thakurgaon',
            'bn_name'=>'ঠাকুরগাঁও',
            'lang_key'=>'thakurgaon',
            'latitude_longitude'=>'26.004434104755298,88.33900207182319',
            'is_active'=>1,
            'ref_district_id'=>94,
            'ref_division_id'=>55,
            'created_at'=>'2018-03-19 07:28:01',
            'updated_at'=>'2018-03-19 07:28:01'
        ] );

        District::create( [
            'district_id'=>61,
            'division_id'=>8,
            'name'=>'Jamalpur',
            'bn_name'=>'জামালপুর',
            'lang_key'=>'jamalpur',
            'latitude_longitude'=>'24.93125903596349,89.79963743093924',
            'is_active'=>1,
            'ref_district_id'=>39,
            'ref_division_id'=>35,
            'created_at'=>'2018-03-19 07:28:01',
            'updated_at'=>'2018-03-19 07:28:01'
        ] );

        District::create( [
            'district_id'=>62,
            'division_id'=>8,
            'name'=>'Mymensingh',
            'bn_name'=>'ময়মনসিংহ',
            'lang_key'=>'mymensingh',
            'latitude_longitude'=>'24.684425902096454,90.37456837016578',
            'is_active'=>1,
            'ref_district_id'=>61,
            'ref_division_id'=>35,
            'created_at'=>'2018-03-19 07:28:01',
            'updated_at'=>'2018-03-19 07:28:01'
        ] );

        District::create( [
            'district_id'=>63,
            'division_id'=>8,
            'name'=>'Netrakona',
            'bn_name'=>'নেত্রকোনা',
            'lang_key'=>'netrakona',
            'latitude_longitude'=>'24.860785465127073,90.81742058011048',
            'is_active'=>1,
            'ref_district_id'=>72,
            'ref_division_id'=>35,
            'created_at'=>'2018-03-19 07:28:01',
            'updated_at'=>'2018-03-19 07:28:01'
        ] );

        District::create( [
            'district_id'=>64,
            'division_id'=>8,
            'name'=>'Sherpur',
            'bn_name'=>'শেরপুর',
            'lang_key'=>'sherpur',
            'latitude_longitude'=>'25.093195283377703,90.03271754143645',
            'is_active'=>1,
            'ref_district_id'=>89,
            'ref_division_id'=>35,
            'created_at'=>'2018-03-19 07:28:01',
            'updated_at'=>'2018-03-19 07:28:01'
        ] );
    }
}
