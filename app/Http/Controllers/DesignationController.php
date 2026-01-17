<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Designation::select();

        if($q =$request->q){
            $query =$query
                ->where('name','like','%' . $q. '%');
        }

        $rows = $query->paginate(10);

        return view('settings.designation.index',compact('rows'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('settings.designation.create');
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
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = new Designation;
        $tab->name = $request->name;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/designation')->with('success','New Designation Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Designation::find($id);

        return view('settings.designation.view',compact('row'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Designation::find($id);

        return view('settings.designation.edit',compact('row'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = Designation::find($id);;
        $tab->name = $request->name;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/designation')->with('success','New Designation Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = Designation::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function changeDesignationStatus(Request $request)
    {
        $designation = Designation::find($request->designation_id);

        if($designation->is_active==1){
            $designation->is_active = 0;
        }else{
            $designation->is_active = 1;
        }

        $result = $designation->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }

}
