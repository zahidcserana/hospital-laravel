<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Services;
use App\Models\ServiceSerials;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Services::select();

        if($q =$request->q){
            $query =$query
                ->where('service_code','like','%' . $q. '%')
                ->orWhere('name','like', $q . '%')
                ->orWhere('description','like', $q . '%')
                ->orWhere('unit','like', $q . '%')
                ->orWhere('charge','like', $q . '%')
                ->orWhere('service_status','like', $q . '%')
                ->orWhere('package_type','like', $q . '%')
                ->orWhere('package_details','like', $q . '%')
                ->orWhere('product_type','like','%' . $q. '%');
        }

        $rows = $query->paginate(10);

        return view('opd.service.index',compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $last_service_serial = ServiceSerials::select('serial')->latest('created_at')->first();
        $new_service_serial = ($last_service_serial->serial??0-0)+1;

        $departments = Department::where('is_active', 1)->get();

        return view('opd.service.create', compact('new_service_serial', 'departments'));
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
            'service_code' => ['required', 'string', 'max:255'],
            'name' => ['required'],
            'description' => ['required'],
            'unit' => ['required'],
            'charge' => ['required'],
            'service_status' => ['required'],
            'package_type' => ['required'],
            'package_details' => ['required'],
            'product_type' => ['required'],
            'department_id' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $tab = new Services;
            $tab->service_code = $request->service_code;
            $tab->name = $request->name;
            $tab->description = $request->description;
            $tab->unit = $request->unit;
            $tab->charge = $request->charge;
            $tab->service_status = $request->service_status;
            $tab->package_type = $request->package_type;
            $tab->package_details = $request->package_details;
            $tab->product_type = $request->product_type;
            $tab->department_id = $request->department_id;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            if($success){
                $tabs= new ServiceSerials;
                $tabs->serial = $request->new_service_serial;
                $result = $tabs->save();

                if ($result){
                    DB::commit();
                    return Redirect('/service')->with('success','New Service Added Successfully');
                } else {
                    DB::rollBack();
                    return back()->withInput()->with('error_msg','Something is went wrong!!');
                }
            }else{
                DB::rollBack();
                return back()->withInput()->with('error_msg','Something is went wrong!!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Services  $services
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Services::find($id);

        return view('opd.service.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Services  $services
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Services::find($id);
        $departments = Department::where('is_active', 1)->get();
        return view('opd.service.edit',compact('row', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Services  $services
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'description' => ['required'],
            'unit' => ['required'],
            'charge' => ['required'],
            'service_status' => ['required'],
            'package_type' => ['required'],
            'package_details' => ['required'],
            'product_type' => ['required'],
            'department_id' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $tab = Services::find($id);
            $tab->name = $request->name;
            $tab->description = $request->description;
            $tab->unit = $request->unit;
            $tab->charge = $request->charge;
            $tab->service_status = $request->service_status;
            $tab->package_type = $request->package_type;
            $tab->package_details = $request->package_details;
            $tab->product_type = $request->product_type;
            $tab->department_id = $request->department_id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            if($success){
                DB::commit();
                return Redirect('/service')->with('success','Service Updated Successfully');
            }else{
                DB::rollBack();
                return back()->withInput()->with('error_msg','Something is went wrong!!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Services  $services
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = Services::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }
}
