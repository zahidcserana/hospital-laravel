<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\DoctorSerial;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Shanto\Acl\Models\UserRole;

class DoctorService
{
    public function createDoctorValidator($request){
        $validator = Validator::make($request->all(), [
            'speciality_id' => ['required'],
            'doctor_number' => ['required', 'string', 'max:255', 'unique:doctors'],
            'full_name' => ['required', 'string', 'max:255'],
            'mobile_number' => ['required'],
            'email' => ['required', 'email', 'max:255'],
            // 'father_name' => ['required', 'string', 'max:255'],
            // 'mother_name' => ['required', 'string', 'max:255'],
            // 'date_of_birth' => ['required'],
            // 'age' => ['required'],
            // 'blood_group' => ['required'],
            // 'gender' => ['required'],
            // 'marital_status' => ['required'],
            // 'birth_country' => ['required'],
            // 'country' => ['required'],
            // 'nationality' => ['required'],
            // 'division_id' => ['required'],
            // 'district_id' => ['required'],
            // 'upazila_id' => ['required'],
            // 'postal_code' => ['required'],
            // 'address' => ['required'],
            // 'nid' => ['required'],
            // 'religion' => ['required'],
            // 'profile_image' => ['nullable','mimes:jpeg,jpg,png']
        ]);

        return $validator;
    }

    public function updateDoctorValidator($request,$id=''){
        $validator = Validator::make($request->all(), [
            'speciality_id' => ['required'],
            'doctor_number' => ['required', 'string', 'max:255', Rule::unique('doctors')->ignore($id)],
            'full_name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'mother_name' => ['required', 'string', 'max:255'],
            'mobile_number' => ['required'],
            'email' => ['required', 'email', 'max:255'],
            'date_of_birth' => ['required'],
            'age' => ['required'],
            'blood_group' => ['required'],
            'gender' => ['required'],
            'marital_status' => ['required'],
            'birth_country' => ['required'],
            'country' => ['required'],
            'nationality' => ['required'],
            'division_id' => ['required'],
            'district_id' => ['required'],
            'upazila_id' => ['required'],
            'postal_code' => ['required'],
            'address' => ['required'],
            'nid' => ['required'],
            'religion' => ['required'],
            'profile_image' => ['nullable','mimes:jpeg,jpg,png']
        ]);

        return $validator;
    }

    public function createDoctor($request){
        // try {
            DB::beginTransaction();
            if($request->profile_image){
                $fileName = $this->_uploadProfileImage($request);
            }else{
                $fileName ='';
            }

            $doctor = new Doctor;
            $doctor->speciality_id = $request->speciality_id;
            $doctor->doctor_number = $request->doctor_number;
            $doctor->full_name = $request->full_name;
            // $doctor->father_name = $request->father_name;
            // $doctor->mother_name = $request->mother_name;
            $doctor->mobile_number = $request->mobile_number;
            $doctor->email = $request->email;
            $doctor->bmdc_no = $request->bmdc_no;
            $doctor->is_outside_doctor = $request->is_outside_doctor;
            $doctor->institute = $request->institute;
            $doctor->chamber_address = $request->chamber_address;
            // $doctor->date_of_birth = $request->date_of_birth;
            // $doctor->age = $request->age;
            // $doctor->gender = $request->gender;
            // $doctor->blood_group = $request->blood_group;
            // $doctor->marital_status = $request->marital_status;
            // $doctor->birth_country = $request->birth_country;
            // $doctor->country = $request->country;
            // $doctor->nationality = $request->nationality;
            // $doctor->division_id = $request->division_id;
            // $doctor->district_id = $request->district_id;
            // $doctor->upazila_id = $request->upazila_id;
            // $doctor->postal_code = $request->postal_code;
            // $doctor->address = $request->address;
            // $doctor->nid = $request->nid;
            // $doctor->religion = $request->religion;
            $doctor->profile_image = $fileName;
            $doctor->created_by = Auth::user()->id;
            $doctor->updated_by = Auth::user()->id;
            $success = $doctor->save();

            if($success){
                $tabs= new DoctorSerial;
                $tabs->serial = $request->new_doctor_serial;
                $result = $tabs->save();

                if ($result){
                    if($request->profile_image){
                        $fileName = $this->_uploadProfileImage($request);
                    }else{
                        $fileName ='';
                    }

                    $user = new User;
                    $user->user_name = $request->doctor_number;
                    $user->full_name = $request->full_name;
                    $user->email = $request->email;
                    $user->mobile_number_one = $request->mobile_number;
                    // $user->age = $request->age;
                    // $user->date_of_birth = $request->date_of_birth;
                    $user->gender = $request->gender ?? 'male';
                    // $user->branch_id = Auth::user()->branch_id;
                    $user->role_id = 9;
                    // $user->department_id = $request->department_id;
                    $user->designation_id = $request->designation_id;
                    // $user->division_id = $request->division_id;
                    // $user->district_id = $request->district_id;
                    // $user->upazila_id = $request->upazila_id;
                    // $user->address_line_one = $request->address;
                    $user->profile_image = $fileName;
                    $user->password = Hash::make($request->password ?? '123456');
                    $result2 = $user->save();

                    if($result2){
                        UserRole::create([
                            'user_id'=>$user->id,
                            'role_id'=>9,
                        ]);

                        DB::commit();
                        return true;
                    }
                }
            }
        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     echo 'Caught exception: ', $e->getMessage(), "\n";
        // }
    }

    public function editDoctor($id, $request){

        $doctor = Doctor::find($id);
        $doctor->speciality_id = $request->speciality_id;
        $doctor->full_name = $request->full_name;
        $doctor->father_name = $request->father_name;
        $doctor->mother_name = $request->mother_name;
        $doctor->mobile_number = $request->mobile_number;
        $doctor->email = $request->email;
        $doctor->date_of_birth = $request->date_of_birth;
        $doctor->age = $request->age;
        $doctor->gender = $request->gender;
        $doctor->blood_group = $request->blood_group;
        $doctor->marital_status = $request->marital_status;
        $doctor->birth_country = $request->birth_country;
        $doctor->country = $request->country;
        $doctor->nationality = $request->nationality;
        $doctor->division_id = $request->division_id;
        $doctor->district_id = $request->district_id;
        $doctor->upazila_id = $request->upazila_id;
        $doctor->postal_code = $request->postal_code;
        $doctor->address = $request->address;
        $doctor->nid = $request->nid;
        $doctor->religion = $request->religion;

        if($request->profile_image){
            if(file_exists(public_path('/').$doctor->profile_image) AND !empty($request->profile_image)){
                $path = public_path('/').$doctor->profile_image;
                unlink($path);
            }

            $fileName = $this->_uploadProfileImage($request);
            $doctor->profile_image = $fileName;
        }

        $result = $doctor->save();
        if($result){
            return true;
        }else{
            return back()->withInput()->with('error_msg','Something is went wrong!!');
        }
    }

    private function _uploadProfileImage($request){
        $fileName = '';
        if($request->profile_image){
            if ($request->file('profile_image')->isValid()) {
                $destinationPath = public_path('uploads/files/profile');
                $extension = $request->file('profile_image')->getClientOriginalExtension();
                $fileName = 'uploads/files/profile/'. time() .'.'.$extension;

                $request->file('profile_image')->move($destinationPath, $fileName);
            }
        }

        return $fileName;
    }
}
