<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Supplier;
use App\Models\SupplierContact;
use App\Services\SupplierService;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Supplier::select();

        if($q =$request->q){
            $query =$query
                ->where('code','like','%' . $q. '%')
                ->orWhere('name','like','%' . $q. '%')
                ->orWhere('email','like','%' . $q. '%')
                ->orWhere('mobile','like','%' . $q. '%');
        }

        $rows = $query->paginate(10);

        return view('inventory.supplier.index',compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $division_data = Division::orderBy('name','ASC')->get();
        return view('inventory.supplier.create')->with(['divisions' => $division_data]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, SupplierService $service)
    {
        $validator = $service->createSupplierValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isValidMobile = invalidMobileNumber($request->mobile);
        if(!$isValidMobile){;
            return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        }

        $result = $service->createSupplier($request);

        if($result){
            return Redirect('/supplier')->with('success','New Supplier Added Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Supplier::find($id);

        return view('inventory.supplier.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Supplier::find($id);
        $divisions = Division::orderBy('name','ASC')->get();
        return view('inventory.supplier.edit',compact('row', 'divisions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id, SupplierService $service)
    {
        $validator = $service->updateSupplierValidator($request,$id);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isValidMobile = invalidMobileNumber($request->mobile);
        if(!$isValidMobile){;
            return back()->withInput()->with('invalidMobileNumber','Please input valid mobile number!');
        }

        $result = $service->editSupplier($id, $request);

        if($result){
            return Redirect('/supplier')->with('success','Supplier Information Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = Supplier::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function changeSupplierStatus(Request $request)
    {
        $supplier = Supplier::find($request->supplier_id);

        if($supplier->is_active==1){
            $supplier->is_active = 0;
        }else{
            $supplier->is_active = 1;
        }

        $result = $supplier->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }

    public function getSuppliers($id)
    {
        $suppliers = Supplier::where('id', $id)->where('is_active', 1)->first();

        return response()->json(array('data'=>$suppliers));
    }

    public function getSupplierContact($supplier_id)
    {
        $supplier_contacts = SupplierContact::where('supplier_id', $supplier_id)->get();

        return response()->json(array('data'=>$supplier_contacts));
    }
}
