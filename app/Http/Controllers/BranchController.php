<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Branch::select();

        if($q =$request->q){
            $query =$query
                ->where('name','like','%' . $q. '%')
                ->orWhere('email','like', $q . '%')
                ->orWhere('mobile','like', $q . '%');
        }

        $rows = $query->paginate(10);

        return view('settings.branch.index',compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $division_data = Division::orderBy('name','ASC')->get();
        return view('settings.branch.create')->with(['divisions' => $division_data]);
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
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'mobile' => ['required'],
            'division_id' => ['required'],
            'district_id' => ['required'],
            'upazila_id' => ['required'],
            'postal_code' => ['required'],
            'address' => ['required'],
            'inventory_limit' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isValidMobile = invalidMobileNumber($request->mobile);
        if(!$isValidMobile){;
            return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        }

        $tab = new Branch;
        $tab->name = $request->name;
        $tab->email = $request->email;
        $tab->mobile = $request->mobile;
        $tab->division_id = $request->division_id;
        $tab->district_id = $request->district_id;
        $tab->upazila_id = $request->upazila_id;
        $tab->postal_code = $request->postal_code;
        $tab->address = $request->address;
        $tab->inventory_limit = $request->inventory_limit;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/branch')->with('success','New Branch Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Branch::find($id);

        return view('settings.branch.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Branch::find($id);
        $divisions = Division::orderBy('name','ASC')->get();
        return view('settings.branch.edit',compact('row', 'divisions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'mobile' => ['required'],
            'division_id' => ['required'],
            'district_id' => ['required'],
            'upazila_id' => ['required'],
            'postal_code' => ['required'],
            'address' => ['required'],
            'inventory_limit' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isValidMobile = invalidMobileNumber($request->mobile);
        if(!$isValidMobile){;
            return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        }

        $tab = Branch::find($id);;
        $tab->name = $request->name;
        $tab->email = $request->email;
        $tab->mobile = $request->mobile;
        $tab->division_id = $request->division_id;
        $tab->district_id = $request->district_id;
        $tab->upazila_id = $request->upazila_id;
        $tab->postal_code = $request->postal_code;
        $tab->address = $request->address;
        $tab->inventory_limit = $request->inventory_limit;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/branch')->with('success','New Branch Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = Branch::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function changeBranchStatus(Request $request)
    {
        $branch = Branch::find($request->brand_id);

        if($branch->is_active==1){
            $branch->is_active = 0;
        }else{
            $branch->is_active = 1;
        }

        $result = $branch->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }
}
