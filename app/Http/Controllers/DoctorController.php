<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Division;
use App\Models\Doctor;
use App\Models\DoctorSerial;
use App\Models\DoctorSpeciality;
use App\Services\DoctorService;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Doctor::select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query ->with(['getSpeciality'])
                    ->orWhere('doctor_number','like','%' . $q. '%')
                    ->orWhere('full_name','like','%' . $q. '%')
                    ->orWhere('father_name','like','%' . $q. '%')
                    ->orWhere('mother_name','like','%' . $q. '%')
                    ->orWhere('mobile_number','like','%' . $q. '%')
                    ->orWhere('email','like','%' . $q. '%')
                    ->orWhere('date_of_birth','like','%' . $q. '%')
                    ->orWhere('age','like','%' . $q. '%')
                    ->orWhere('blood_group','like','%' . $q. '%')
                    ->orWhere('gender','like','%' . $q. '%')
                    ->orWhere('marital_status','like','%' . $q. '%')
                    ->orWhere('birth_country','like','%' . $q. '%')
                    ->orWhere('country','like','%' . $q. '%')
                    ->orWhere('nationality','like','%' . $q. '%')
                    ->orWhere('nid','like','%' . $q. '%')
                    ->orWhere('religion','like','%' . $q. '%')
                    ->orWhereHas('getSpeciality', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                     });
            });
        }

        $rows = $query->paginate(10);

        return view('opd.doctor.index',compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $speciality_data = DoctorSpeciality::where('is_active', 1)->get();
        $division_data = Division::orderBy('name','ASC')->get();

        $last_doctor_serial = DoctorSerial::select('serial')->latest('created_at')->first();
        $new_doctor_serial = ($last_doctor_serial->serial??0-0)+1;

        $departments = Department::where('is_active', 1)->get();
        $designations = Designation::where('is_active', 1)->get();

        return view('opd.doctor.create')->with(['specialities'=>$speciality_data, 'divisions' => $division_data, 'new_doctor_serial' => $new_doctor_serial, 'departments' => $departments, 'designations' => $designations]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, DoctorService $service)
    {
        $validator = $service->createDoctorValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // $isValidMobile = invalidMobileNumber($request->mobile_number);
        // if($isValidMobile){;
        //     return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        // }

        $result = $service->createDoctor($request);

        if($result){
            return Redirect('/doctor')->with('success','New Doctor Added Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Doctor  $doctor
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Doctor::find($id);

        return view('opd.doctor.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Doctor  $doctor
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Doctor::find($id);
        $specialities = DoctorSpeciality::where('is_active', 1)->get();
        $divisions = Division::orderBy('name','ASC')->get();
        return view('opd.doctor.edit',compact('row', 'divisions', 'specialities'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Doctor  $doctor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id, DoctorService $service)
    {
        $validator = $service->updateDoctorValidator($request,$id);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // $isValidMobile = invalidMobileNumber($request->mobile_number);
        // if($isValidMobile){;
        //     return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        // }

        $result = $service->editDoctor($id, $request);

        if($result){
            return Redirect('/doctor')->with('success','Doctor Information Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Doctor  $doctor
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = Doctor::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }
}
