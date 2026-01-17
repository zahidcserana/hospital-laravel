<?php

namespace App\Http\Controllers;

use App\Models\StoreType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class StoreTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = StoreType::select();

        if($q =$request->q){
            $query =$query
                ->where('name','like','%' . $q. '%')
                ->orWhere('description','like', $q . '%');
        }

        $rows = $query->paginate(10);

        return view('inventory.storetype.index',compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('inventory.storetype.create');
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

        $tab = new StoreType;
        $tab->name = $request->name;
        $tab->description = $request->description;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/storetype')->with('success','New Store Type Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\StoreType  $storeType
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = StoreType::find($id);

        return view('inventory.storetype.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\StoreType  $storeType
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = StoreType::find($id);

        return view('inventory.storetype.edit',compact('row'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\StoreType  $storeType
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

        $tab = StoreType::find($id);
        $tab->name = $request->name;
        $tab->description = $request->description;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/storetype')->with('success','Store Type Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\StoreType  $storeType
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = StoreType::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function changeStoreTypeStatus(Request $request)
    {
        $storetype = StoreType::find($request->storetype_id);

        if($storetype->is_active==1){
            $storetype->is_active = 0;
        }else{
            $storetype->is_active = 1;
        }

        $result = $storetype->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }
}
