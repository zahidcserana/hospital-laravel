<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Store;
use App\Models\StoreType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class StoreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Store::select();

        if($q =$request->q){
            $query =$query
                ->where('name','like','%' . $q. '%')
                ->orWhere('email','like', $q . '%')
                ->orWhere('mobile','like', $q . '%');
        }

        $rows = $query->paginate(10);

        return view('inventory.store.index',compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $branches = Branch::where('is_active', 1)->get();
        $storetypes = StoreType::where('is_active', 1)->get();
        return view('inventory.store.create',compact('branches', 'storetypes'));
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
            'branch_id' => ['required'],
            'store_type_id' => ['required'],
            'email' => ['required', 'email', 'max:255'],
            'mobile' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isValidMobile = invalidMobileNumber($request->mobile);
        if(!$isValidMobile){;
            return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        }

        $tab = new Store;
        $tab->name = $request->name;
        $tab->branch_id = $request->branch_id;
        $tab->store_type_id = $request->store_type_id;
        $tab->email = $request->email;
        $tab->mobile = $request->mobile;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/store')->with('success','New Store Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Store  $store
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Store::find($id);

        return view('inventory.store.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Store  $store
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Store::find($id);
        $branches = Branch::where('is_active', 1)->get();
        $storetypes = StoreType::where('is_active', 1)->get();
        return view('inventory.store.edit',compact('row','branches', 'storetypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Store  $store
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'branch_id' => ['required'],
            'store_type_id' => ['required'],
            'email' => ['required', 'email', 'max:255'],
            'mobile' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isValidMobile = invalidMobileNumber($request->mobile);
        if(!$isValidMobile){;
            return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        }

        $tab = Store::find($id);
        $tab->name = $request->name;
        $tab->branch_id = $request->branch_id;
        $tab->store_type_id = $request->store_type_id;
        $tab->email = $request->email;
        $tab->mobile = $request->mobile;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/store')->with('success','Store Type Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Store  $store
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = Store::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function changeStoreStatus(Request $request)
    {
        $store = Store::find($request->store_id);

        if($store->is_active==1){
            $store->is_active = 0;
        }else{
            $store->is_active = 1;
        }

        $result = $store->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }
}
