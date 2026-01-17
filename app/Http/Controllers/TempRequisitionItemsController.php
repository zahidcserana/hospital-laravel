<?php

namespace App\Http\Controllers;

use App\Models\ProcurementRequisition;
use App\Models\Product;
use App\Models\TempRequisitionItems;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TempRequisitionItemsController extends Controller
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
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\TempRequisitionItems  $tempRequisitionItems
     * @return \Illuminate\Http\Response
     */
    public function show(TempRequisitionItems $tempRequisitionItems)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\TempRequisitionItems  $tempRequisitionItems
     * @return \Illuminate\Http\Response
     */
    public function edit(TempRequisitionItems $tempRequisitionItems)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\TempRequisitionItems  $tempRequisitionItems
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TempRequisitionItems $tempRequisitionItems)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\TempRequisitionItems  $tempRequisitionItems
     * @return \Illuminate\Http\Response
     */
    public function destroy(TempRequisitionItems $tempRequisitionItems)
    {
        //
    }

    public function storeTempProcurementRequisitionItems(Request $request)
    {
        $requisition_id = $request->requisition_id;

        $requisition = ProcurementRequisition::find($requisition_id);

        if($requisition){
            if($requisition->store_manager_approval == true ||
                $requisition->facility_director_approval == true ||
                $requisition->procurement_executive_ho_approval == true ||
                $requisition->procurement_manager_ho_approval == true) {

                return response()->json(array('data' => [], 'msg' => 'This requisition is already in approval process. You can not update it'));
            }else{
                $products = Product::where('id', $request->product_id)->where('is_active', 1)->first();

                $temp_exists = TempRequisitionItems::where('product_id', $request->product_id)->where('requisition_number', $request->requisition_number)->first();

                if($temp_exists){
                    $tab = TempRequisitionItems::find($temp_exists->id);
                    $tab->quantity = ($temp_exists->quantity - 0) + $request->quantity;
                    $tab->updated_by = Auth::user()->id;
                    $result = $tab->save();
                } else {
                    $tab = new TempRequisitionItems;
                    if($requisition_id){
                        $tab->requisition_id = $requisition_id;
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

                $temp_requistions = TempRequisitionItems::where('requisition_number', $request->requisition_number)->orderBy('id', 'ASC')->get();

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

                return response()->json(array('data'=>$temp_requistions_detail, 'msg'=>'Procurement requisition item updated successfully!'));
            }

        } else {
            $products = Product::where('id', $request->product_id)->where('is_active', 1)->first();

            $temp_exists = TempRequisitionItems::where('product_id', $request->product_id)->where('requisition_number', $request->requisition_number)->first();

            if($temp_exists){
                $tab = TempRequisitionItems::find($temp_exists->id);
                $tab->quantity = ($temp_exists->quantity - 0) + $request->quantity;
                $tab->updated_by = Auth::user()->id;
                $result = $tab->save();
            } else {
                $tab = new TempRequisitionItems;
                if($requisition_id){
                    $tab->requisition_id = $requisition_id;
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

            $temp_requistions = TempRequisitionItems::where('requisition_number', $request->requisition_number)->orderBy('id', 'ASC')->get();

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

            return response()->json(array('data'=>$temp_requistions_detail, 'msg'=>'Procurement requisition item updated successfully!'));
        }
    }

    public function destroyTempRequisitionItem($id)
    {
        $del = DB::table('temp_requisition_items')->where('id', $id)->delete();
        if($del){
            return response()->json(array('data'=>1));
        } else {
            return response()->json(array('data'=>0));
        }
    }
}
