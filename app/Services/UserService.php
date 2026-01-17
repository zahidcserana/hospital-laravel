<?php

namespace App\Services;

use App\Models\User;
use Shanto\Acl\Models\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserService
{
    public function createUserValidator($request){
        $validator = Validator::make($request->all(), [
            'user_name' => ['required', 'string', 'max:255', 'unique:users'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'mobile_number_one' => ['required'],
            'mobile_number_two' => ['required'],
            'age' => ['required'],
            'date_of_birth' => ['required'],
            'gender' => ['required'],
            'branch_id' => ['required'],
            'role_id' => ['required'],
            'department_id' => ['required'],
            'designation_id' => ['required'],
            'division_id' => ['required'],
            'district_id' => ['required'],
            'upazila_id' => ['required'],
            'address_line_one' => ['required'],
            'address_line_two' => ['required'],
            'password' => ['required', 'min:6', 'confirmed'],
            'profile_image' => ['nullable','mimes:jpeg,jpg,png']
        ],
        [
            'mobile_number_one.required'=>"The mobile number one field is required.",
            'mobile_number_two.required'=>"The mobile number two field is required.",
            'branch_id.required'=>"The branch field is required.",
            'role_id.required'=>"The role field is required.",
            'department_id.required'=>"The department field is required.",
            'designation_id.required'=>"The designation field is required.",
            'division_id.required'=>"The division field is required.",
            'district_id.required'=>"The district field is required.",
            'upazila_id.required'=>"The upazila field is required.",
            'address_line_one.required'=>"The address line one field is required.",
            'address_line_two.required'=>"The address line two field is required.",
        ]);

        return $validator;
    }

    public function updateUserValidator($request,$id=''){
        $validator = Validator::make($request->all(), [
            'user_name' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($id)],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'mobile_number_one' => ['required'],
            'mobile_number_two' => ['required'],
            'age' => ['required'],
            'date_of_birth' => ['required'],
            'gender' => ['required'],
            'branch_id' => ['required'],
            'role_id' => ['required'],
            'department_id' => ['required'],
            'designation_id' => ['required'],
            'division_id' => ['required'],
            'district_id' => ['required'],
            'upazila_id' => ['required'],
            'address_line_one' => ['required'],
            'address_line_two' => ['required'],
            'profile_image' => ['nullable','mimes:jpeg,jpg,png']
        ],
        [
            'mobile_number_one.required'=>"The mobile number one field is required.",
            'mobile_number_two.required'=>"The mobile number two field is required.",
            'branch_id.required'=>"The branch field is required.",
            'role_id.required'=>"The role field is required.",
            'department_id.required'=>"The department field is required.",
            'designation_id.required'=>"The designation field is required.",
            'division_id.required'=>"The division field is required.",
            'district_id.required'=>"The district field is required.",
            'upazila_id.required'=>"The upazila field is required.",
            'address_line_one.required'=>"The address line one field is required.",
            'address_line_two.required'=>"The address line two field is required.",
        ]);

        return $validator;
    }

    public function createUser($request){

        if($request->profile_image){
            $fileName = $this->_uploadProfileImage($request);
        }else{
            $fileName ='';
        }

        $user = new User;
        $user->user_name = $request->user_name;
        $user->full_name = $request->full_name;
        $user->email = $request->email;
        $user->mobile_number_one = $request->mobile_number_one;
        $user->mobile_number_two = $request->mobile_number_two;
        $user->age = $request->age;
        $user->date_of_birth = $request->date_of_birth;
        $user->gender = $request->gender;
        $user->branch_id = $request->branch_id;
        $user->role_id = $request->role_id;
        $user->department_id = $request->department_id;
        $user->designation_id = $request->designation_id;
        $user->division_id = $request->division_id;
        $user->district_id = $request->district_id;
        $user->upazila_id = $request->upazila_id;
        $user->address_line_one = $request->address_line_one;
        $user->address_line_two = $request->address_line_two;
        $user->profile_image = $fileName;
        $user->password = Hash::make($request->password);
        $result = $user->save();

        if($result){
            UserRole::create([
                'user_id'=>$user->id,
                'role_id'=>$request->role_id ?? 3,
            ]);
            return true;

        }else{
            return back()->withInput()->with('error_msg','Something is went wrong!!');
        }
    }

    public function editUser($id, $request){

        $user = User::find($id);
        $user->user_name = $request->user_name;
        $user->full_name = $request->full_name;
        $user->email = $request->email;
        $user->mobile_number_one = $request->mobile_number_one;
        $user->mobile_number_two = $request->mobile_number_two;
        $user->age = $request->age;
        $user->date_of_birth = $request->date_of_birth;
        $user->gender = $request->gender;
        $user->branch_id = $request->branch_id;
        $user->role_id = $request->role_id;
        $user->department_id = $request->department_id;
        $user->designation_id = $request->designation_id;
        $user->division_id = $request->division_id;
        $user->district_id = $request->district_id;
        $user->upazila_id = $request->upazila_id;
        $user->address_line_one = $request->address_line_one;
        $user->address_line_two = $request->address_line_two;

        if($request->profile_image){
            if(file_exists(public_path('/').$user->profile_image) AND !empty($request->profile_image)){
                $path = public_path('/').$user->profile_image;
                unlink($path);
            }

            $fileName = $this->_uploadProfileImage($request);
            $user->profile_image = $fileName;
        }

        $result = $user->save();
        if($result){
            $userRole = UserRole::where('user_id',$id)->first();
            if($userRole){
                UserRole::where('user_id',$id)->update(['role_id' => $request->role_id]);
            }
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

    public function exportUsers($rows){

        Excel::create('User List', function($excel) use($rows) {
            $excel->sheet('User List', function($sheet) use($rows) {
                $a = '<table>
                        <tr>
                            <th>'.trans('user.ID') .'</th>
                            <th>'.trans('user.Name') .'</th>
                            <th>'.trans('user.Email') .'</th>
                            <th>'.trans('user.Mobile') .'</th>
                            <th>'.trans('user.Role') .'</th>
                            <th>'.trans('user.Created At') .'</th>
                            <th>'.trans('user.Updated At') .'</th>

                        </tr>';

                $index = 1;
                foreach ($rows as $r) {
                    $a .= ' <tr>
                            <td>' . $index++ . '</td>
                            <td>' . $r->name . '</td>
                            <td>' . $r->email . '</td>
                            <td>' . $r->mobile_number . '</td>
                            <td>' . $r->getRole->name . '</td>
                            <td>' . $r->created_at . '</td>
                            <td>' . $r->updated_at . '</td>
                            </tr>';
                }
                $a .= '</table>';
                $sheet->loadView('excel', compact('a'));
            });
        })->export('xlsx');
    }
}
