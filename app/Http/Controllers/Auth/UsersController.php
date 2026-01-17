<?php

namespace App\Http\Controllers\Auth;

use App\Models\Role;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, UserService $service) {

        $query = User::where('role_id','<>',1)->with('getRole');

        if($q =$request->q){
            $query =$query
                ->with(['getRole'])
                ->where('user_name','like','%' . $q. '%')
                ->orWhere('full_name','like','%' . $q. '%')
                ->orWhere('email','like','%' . $q. '%')
                ->orWhere('mobile_number_one','like','%' . $q. '%')
                ->orWhereHas('getRole', function ($query) use ($q) {
                    $query->where('name', 'like', '%' . $q. '%');
                });
        }else{
            $query =$query->with('getRole');
        }
        if($request->export_type){
            $rows = $query->get();
            $service->exportUsers($rows);
        }

        $users = $query->paginate(30);
        return view('users.index')->with('users', $users);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        $branches = Branch::where('is_active',1)->get();
        $role_data = Role::where('role_id','<>',1)->get();
        $division_data = Division::orderBy('name','ASC')->get();
        $departments = Department::where('is_active', 1)->get();
        $designations = Designation::where('is_active', 1)->get();

        return view('users.create')->with([
            'branches' => $branches,
            'roles' => $role_data,
            'departments' => $departments,
            'designations' => $designations,
            'divisions' => $division_data,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, UserService $service) {

        $validator = $service->createUserValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isValidMobile = invalidMobileNumber($request->mobile_number_one);
        if($isValidMobile){;
            return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        }

        $isValidMobile2 = invalidMobileNumber($request->mobile_number_two);
        if($isValidMobile2){;
            return back()->withInput()->with('invalidMobileNumber2','Please input valid mobile number!');
        }

        $result = $service->createUser($request);

        if($result){
            return Redirect('/users')->with('success','New User Added Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        $user = User::with(['getRole', 'getDepartment', 'getDesignation'])->find($id);

        return view('users.view')->with([
            'user' => $user
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
        $user = User::with(['getRole'])->find($id);
        $branches = Branch::where('is_active',1)->get();
        $role_data = Role::where('role_id','<>',1)->get();
        $division_data = Division::orderBy('name','ASC')->get();
        $departments = Department::where('is_active', 1)->paginate(10);
        $designations = Designation::where('is_active', 1)->paginate(10);

        return view('users.edit')->with([
            'user' => $user,
            'branches' => $branches,
            'roles' => $role_data,
            'departments' => $departments,
            'designations' => $designations,
            'divisions' => $division_data
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request, UserService $service) {

        $validator = $service->updateUserValidator($request,$id);


        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isValidMobile = invalidMobileNumber($request->mobile_number_one);
        if($isValidMobile){;
            return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        }

        $isValidMobile2 = invalidMobileNumber($request->mobile_number_two);
        if($isValidMobile2){;
            return back()->withInput()->with('invalidMobileNumber2','Please input valid mobile number!');
        }

        $result = $service->editUser($id, $request);

        if($result){
            return Redirect('/users')->with('success','User Information Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        $del = User::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function showUserProfile(){
        $user_id = Auth::id();
        $user = User::with(['getRole', 'getDepartment', 'getDesignation'])->find($user_id);

        return view('auth.view-user')->with([
            'user' => $user
        ]);
    }

    public function showChangePassword(){
        return view('auth.passwords.change-password');
    }

    public function changePassword(Request $request){

        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'password' => 'required|confirmed|min:6',
            'old_password' => 'required',
        ]);

        $validator->after(function ($validator) use($request, $user) {
            if (!Hash::check($request->old_password, $user->password)) {
                $validator->errors()->add('old_password', 'Your Old Password Did Not Match!!');
            }
        });

        if ($validator->fails()) {
            return back()
                ->withErrors($validator);
        }
        $user->password = Hash::make($request->password);

        $user->setRememberToken(Str::random(60));

        $user->save();

        if($user){
            return back()->with('success','Password Changed Successfully!!');
        }else{
            return back()->with('error','Something is went wrong!!');
        }
    }

    public function changeUserStatus(Request $request)
    {
        $user = User::find($request->user_id);

        if($user->is_active==1){
            $user->is_active = 0;
        }else{
            $user->is_active = 1;
        }

        $result = $user->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }

}
