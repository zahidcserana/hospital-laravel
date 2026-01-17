<?php

namespace App\Http\Controllers;

use App\Models\DoctorSpeciality;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DoctorSpecialityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = DoctorSpeciality::select();

        if($q =$request->q){
            $query =$query
                ->where('name','like','%' . $q. '%')
                ->orWhere('description','like', $q . '%');
        }

        $rows = $query->paginate(10);

        return view('opd.doctor-speciality.index',compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('opd.doctor-speciality.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = new DoctorSpeciality;
        $tab->name = $request->name;
        $tab->description = $request->description;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/doctor-speciality')->with('success','New Doctor Speciality Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\DoctorSpeciality  $doctorSpeciality
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = DoctorSpeciality::find($id);

        return view('opd.doctor-speciality.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\DoctorSpeciality  $doctorSpeciality
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = DoctorSpeciality::find($id);

        return view('opd.doctor-speciality.edit',compact('row'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DoctorSpeciality  $doctorSpeciality
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = DoctorSpeciality::find($id);
        $tab->name = $request->name;
        $tab->description = $request->description;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/doctor-speciality')->with('success','Doctor Speciality Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\DoctorSpeciality  $doctorSpeciality
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = DoctorSpeciality::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }


    public function changeDoctorSpecialityStatus(Request $request)
    {
        $doctor_speciality = DoctorSpeciality::find($request->speciality_id);

        if($doctor_speciality->is_active==1){
            $doctor_speciality->is_active = 0;
        }else{
            $doctor_speciality->is_active = 1;
        }

        $result = $doctor_speciality->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }
}
