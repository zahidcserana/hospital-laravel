<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Store;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Inventory::select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getSupplier', 'getProduct'])
                    ->orWhere('batch','like','%' . $q. '%')
                    ->orWhereHas('getSupplier', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                        $query->orWhere('code','like', $q . '%');
                    })
                    ->orWhereHas('getProduct', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                        $query->orWhere('code','like', $q . '%');
                    });
            });
        }

        if($request->supplier_id) {
            $query = $query->with(['getSupplier'])
                ->where('supplier_id', $request->supplier_id);
        }

        $rows = $query->paginate(10);
        $suppliers = Supplier::where('is_active', 1)->get();

        return view('inventory.inventory.index',compact('rows', 'suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $branches = Branch::where('is_active', 1)->get();
        $stores = Store::where('is_active', 1)->get();
        $suppliers = Supplier::where('is_active', 1)->get();
        $products = Product::where('is_active', 1)->get();
        return view('inventory.inventory.create',compact('branches', 'stores', 'suppliers', 'products'));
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
            'branch_id' => ['required'],
            'store_id' => ['required'],
            'supplier_id' => ['required'],
            'product_id' => ['required'],
            'batch' => ['required'],
            'quantity' => ['required'],
            'unit_price' => ['required'],
            'total_price' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = new Inventory;
        $tab->branch_id = $request->branch_id;
        $tab->store_id = $request->store_id;
        $tab->supplier_id = $request->supplier_id;
        $tab->product_id = $request->product_id;
        $tab->batch = $request->batch;
        $tab->quantity = $request->quantity;
        $tab->unit_price = $request->unit_price;
        $tab->total_price = $request->total_price;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/inventory')->with('success','New Inventory Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Inventory::find($id);

        return view('inventory.inventory.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Inventory::find($id);
        $branches = Branch::where('is_active', 1)->get();
        $stores = Store::where('is_active', 1)->get();
        $suppliers = Supplier::where('is_active', 1)->get();
        $products = Product::where('is_active', 1)->get();
        return view('inventory.inventory.edit',compact('row', 'branches', 'stores', 'suppliers', 'products'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Inventory  $inventory
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => ['required'],
            'store_id' => ['required'],
            'supplier_id' => ['required'],
            'product_id' => ['required'],
            'batch' => ['required'],
            'quantity' => ['required'],
            'unit_price' => ['required'],
            'total_price' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = Inventory::find($id);
        $tab->branch_id = $request->branch_id;
        $tab->store_id = $request->store_id;
        $tab->supplier_id = $request->supplier_id;
        $tab->product_id = $request->product_id;
        $tab->batch = $request->batch;
        $tab->quantity = $request->quantity;
        $tab->unit_price = $request->unit_price;
        $tab->total_price = $request->total_price;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/inventory')->with('success','Inventory Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = Inventory::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function changeInventoryStatus(Request $request)
    {
        $inventory = Inventory::find($request->inventory_id);

        if($inventory->is_active==1){
            $inventory->is_active = 0;
        }else{
            $inventory->is_active = 1;
        }

        $result = $inventory->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }
}
