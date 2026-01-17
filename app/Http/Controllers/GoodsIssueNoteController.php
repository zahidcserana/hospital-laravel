<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\GinSerial;
use App\Models\GoodsIssueNote;
use App\Models\GoodsIssueNoteItems;
use App\Models\InterDepartmentRequisition;
use App\Models\Inventory;
use App\Services\GoodsIssueService;
use App\Models\Store;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GoodsIssueNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = GoodsIssueNote::select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getBranch', 'getStore'])
                    ->orWhere('issue_date','like','%' . $q. '%')
                    ->orWhere('issue_number','like','%' . $q. '%')
                    ->orWhere('requisition_number','like','%' . $q. '%')
                    ->orWhereHas('getDepartment', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    })
                    ->orWhereHas('getBranch', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    })
                    ->orWhereHas('getStore', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    });
            });
        }

        $rows = $query->paginate(10);
        $auth_user = Auth::user();

        return view('inventory.goods-issue-note.index',compact('rows', 'auth_user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $branches = Branch::where('is_active', 1)->get();
        $stores = Store::where('is_active', 1)->get();
        $departments = Department::where('is_active', 1)->get();
        $auth_user = Auth::user();

        $last_gin_serial = GinSerial::select('serial')->latest('created_at')->first();
        $new_gin_serial = ($last_gin_serial->serial??0-0)+1;

        $row = InterDepartmentRequisition::with('getInterDepartmentRequisitionItems')->where('id', $id)->first();

        return view('inventory.goods-issue-note.create',compact('branches','stores', 'departments', 'auth_user', 'row', 'new_gin_serial'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, GoodsIssueService $service)
    {
        $validator = $service->createGoodsIssueValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $result = $service->createGoodsIssueNote($request);

        if($result){
            return Redirect('/goods-issue-note')->with('success','New Goods Issue Note Added Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\GoodsIssueNote  $goodsIssueNote
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = GoodsIssueNote::find($id);

        return view('inventory.goods-issue-note.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\GoodsIssueNote  $goodsIssueNote
     * @return \Illuminate\Http\Response
     */
    public function edit(GoodsIssueNote $goodsIssueNote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\GoodsIssueNote  $goodsIssueNote
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GoodsIssueNote $goodsIssueNote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\GoodsIssueNote  $goodsIssueNote
     * @return \Illuminate\Http\Response
     */
    public function destroy(GoodsIssueNote $goodsIssueNote)
    {
        //
    }

    public function updateGoodsIssueNoteStatus(Request $request){
        try {
            DB::beginTransaction();
            $tabs = GoodsIssueNote::find($request->id);
            $tabs->status = $request->status;
            $tabs->updated_by = Auth::user()->id;
            $success = $tabs->save();
            if ($success){
                DB::commit();
                return response()->json(array('msg'=>'Goods Issue Note Status Successfully Updated', 'data'=>1));
            } else {
                DB::rollBack();
                return response()->json(array('msg'=>'Sorry Failed To Update', 'data'=>0));
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(array('msg'=>$e->getMessage(), 'data'=>0));
        }
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\GoodsIssueNote  $goodsIssueNote
     * @return \Illuminate\Http\Response
     */
    public function saveUnusedIdrItems(Request $request)
    {
        try {
            DB::beginTransaction();
            if(count($request->unused_quantity)>0){
                $branch_central_store = Store::where('store_type_id',1)->where('branch_id',$request->branch_id)->first();
                foreach ($request->unused_quantity as $key=>$value){
                    $tabs = GoodsIssueNoteItems::find($request->issue_item_id[$key]);
                    $tabs->unused_quantity = $request->unused_quantity[$key];
                    $tabs->updated_by = Auth::user()->id;
                    $success = $tabs->save();
                    \Log::info($tabs);
                    if($success){
                        $inventory = Inventory::where('branch_id', '=', $request->branch_id)->where('store_id', '=', $branch_central_store->id)->where('product_id', '=', $request->product_id[$key])->first();
                        $new_inventory_unit_price = $inventory->unit_price;
                        $new_inventory_quantity = $inventory->quantity;
                        $new_inventory_quantity = ($new_inventory_quantity-0)+$request->unused_quantity[$key];
                        $new_inventory_total_price = ($new_inventory_unit_price-0)*$new_inventory_quantity;

                        $tab3 = Inventory::find($inventory->id);
                        $tab3->quantity = $new_inventory_quantity;
                        $tab3->total_price = $new_inventory_total_price;
                        $success3 = $tab3->save();
                        \Log::info($tab3);
                    }
                }

                if ($success3){
                    DB::commit();
                    return Redirect('/goods-issue-note')->with('success','Goods Issue Note Item Restored Successfully');
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }
}
