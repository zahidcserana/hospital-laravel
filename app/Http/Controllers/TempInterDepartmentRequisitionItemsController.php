<?php

namespace App\Http\Controllers;

use App\Models\InterDepartmentRequisition;
use App\Models\Product;
use App\Models\TempInterDepartmentRequisitionItems;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TempInterDepartmentRequisitionItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\TempInterDepartmentRequisitionItems  $tempInterDepartmentRequisitionItems
     * @return \Illuminate\Http\Response
     */
    public function show(TempInterDepartmentRequisitionItems $tempInterDepartmentRequisitionItems)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\TempInterDepartmentRequisitionItems  $tempInterDepartmentRequisitionItems
     * @return \Illuminate\Http\Response
     */
    public function edit(TempInterDepartmentRequisitionItems $tempInterDepartmentRequisitionItems)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\TempInterDepartmentRequisitionItems  $tempInterDepartmentRequisitionItems
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TempInterDepartmentRequisitionItems $tempInterDepartmentRequisitionItems)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\TempInterDepartmentRequisitionItems  $tempInterDepartmentRequisitionItems
     * @return \Illuminate\Http\Response
     */
    public function destroy(TempInterDepartmentRequisitionItems $tempInterDepartmentRequisitionItems)
    {
        //
    }

    public function storeTempInterDepartmentRequisitionItems(Request $request)
    {
        $products = Product::where('id', $request->product_id)->where('is_active', 1)->first();

        $temp_exists = TempInterDepartmentRequisitionItems::where('product_id', $request->product_id)->where('requisition_number', $request->requisition_number)->first();

        if($temp_exists){
            $tab = TempInterDepartmentRequisitionItems::find($temp_exists->id);
            $tab->quantity = ($temp_exists->quantity - 0) + $request->quantity;
            $tab->updated_by = Auth::user()->id;
            $result = $tab->save();
        } else {
            $tab = new TempInterDepartmentRequisitionItems;
            if($request->requisition_id){
                $tab->requisition_id = $request->requisition_id;
            }
            $tab->requisition_number = $request->requisition_number;
            $tab->category_id = $products->getCategory->id;
            $tab->brand_id = $products->getBrand->id;
            $tab->product_id = $request->product_id;
            $tab->unit_id = $products->getUnit->id;
            $tab->quantity = $request->quantity;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $result = $tab->save();
        }

        $temp_requistions = TempInterDepartmentRequisitionItems::where('requisition_number', $request->requisition_number)->orderBy('id', 'ASC')->get();

        $temp_requistions_detail = [];
        foreach($temp_requistions as $tr){
            $requisition_product = Product::where('id', $tr->product_id)->where('is_active', 1)->first();

            $product_detail = [];
            $product_detail['id'] = $tr->id;
            $product_detail['code'] = $requisition_product->code;
            $product_detail['name'] = $requisition_product->name;
            $product_detail['category'] = $requisition_product->getCategory->name;
            $product_detail['brand'] = $requisition_product->getBrand->name;
            $product_detail['unit'] = $requisition_product->getUnit->name;
            $product_detail['description'] = $requisition_product->description;
            $product_detail['quantity'] = $tr->quantity;
            $product_detail['temp_id'] = $tr->id;
            $temp_requistions_detail[] = $product_detail;
        }

        return response()->json(array('data'=>$temp_requistions_detail, 'msg'=>'Inter department requisition item updated successfully!'));
    }

    public function destroyTempInterDepartmentRequisitionItem($id)
    {
        $del = DB::table('temp_inter_department_requisition_items')->where('id', $id)->delete();
        if($del){
            return response()->json(array('data'=>1));
        } else {
            return response()->json(array('data'=>0));
        }
    }
}
