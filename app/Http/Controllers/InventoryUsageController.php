<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\InventoryUsage;
use App\Models\Patients;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InventoryUsageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = InventoryUsage::select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getPatient', 'getDepartment', 'getProduct'])
                    ->orWhere('usage_date','like','%' . $q. '%')
                    ->orWhere('usage_type','like','%' . $q. '%')
                    ->orWhereHas('getPatient', function ($query) use ($q) {
                        $query->where('full_name', 'like', '%' . $q. '%');
                    })
                    ->orWhereHas('getDepartment', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    })
                    ->orWhereHas('getProduct', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    });
            });
        }

        $rows = $query->paginate(10);
        $auth_user = Auth::user();

        return view('inventory.inventory-usage.index',compact('rows', 'auth_user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $auth_user = Auth::user();
        $patients = Patients::where('is_active', 1)->get();
        $departments = Department::where('is_active', 1)->get();
        $products = Product::where('is_active', 1)->get();

        return view('inventory.inventory-usage.create',compact('products', 'departments', 'patients', 'auth_user'));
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
            'usage_date' => ['required'],
            'patient_id' => ['required'],
            'department_id' => ['required'],
            'product_id' => ['required'],
            'usage_type' => ['required'],
            'product_quantity' => ['required']
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $tab = new InventoryUsage;
            $tab->usage_date = $request->usage_date;
            $tab->patient_id = $request->patient_id;
            $tab->department_id = $request->department_id;
            $tab->product_id = $request->product_id;
            $tab->usage_type = $request->usage_type;
            $tab->product_quantity = $request->product_quantity;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            if($success){
                DB::commit();
                return Redirect('/inventory-usage')->with('success','New Inventory Usage Added Successfully');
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
     * @param  \App\InventoryUsage  $inventoryUsage
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = InventoryUsage::find($id);

        return view('inventory.inventory-usage.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\InventoryUsage  $inventoryUsage
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = InventoryUsage::find($id);

        $auth_user = Auth::user();
        $patients = Patients::where('is_active', 1)->get();
        $departments = Department::where('is_active', 1)->get();
        $products = Product::where('is_active', 1)->get();
        return view('inventory.inventory-usage.edit',compact('row','products', 'departments', 'patients', 'auth_user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\InventoryUsage  $inventoryUsage
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'usage_date' => ['required'],
            'patient_id' => ['required'],
            'department_id' => ['required'],
            'product_id' => ['required'],
            'usage_type' => ['required'],
            'product_quantity' => ['required']
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $tab = InventoryUsage::find($id);
            $tab->usage_date = $request->usage_date;
            $tab->patient_id = $request->patient_id;
            $tab->department_id = $request->department_id;
            $tab->product_id = $request->product_id;
            $tab->usage_type = $request->usage_type;
            $tab->product_quantity = $request->product_quantity;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            if($success){
                DB::commit();
                return Redirect('/inventory-usage')->with('success','Inventory Usage Updated Successfully');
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
     * @param  \App\InventoryUsage  $inventoryUsage
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = InventoryUsage::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }
}
