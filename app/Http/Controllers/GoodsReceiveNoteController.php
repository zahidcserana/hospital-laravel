<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Branch;
use App\Models\Category;
use App\Models\GoodsReceiveNote;
use App\Models\GoodsReceiveNoteItems;
use App\Models\GrnSerial;
use App\Models\Inventory;
use App\Models\ProcurementIssueNote;
use App\Models\Product;
use App\Services\GoodsRecieveService;
use App\Models\Store;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GoodsReceiveNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = GoodsReceiveNote::select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getBranch', 'getStore'])
                    ->orWhere('issue_number','like','%' . $q. '%')
                    ->orWhere('goods_recieve_number','like','%' . $q. '%')
                    ->orWhere('requisition_number','like','%' . $q. '%')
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

        return view('inventory.goods-recieve-note.index',compact('rows', 'auth_user'));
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
        $suppliers = Supplier::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        $brands = Brand::where('is_active', 1)->get();
        $products = Product::where('is_active', 1)->get();
        $auth_user = Auth::user();

        $last_grn_serial = GrnSerial::select('serial')->latest('created_at')->first();
        $new_grn_serial = ($last_grn_serial->serial??0-0)+1;

        $row = ProcurementIssueNote::with('getIssueItems')->where('id', $id)->first();

        return view('inventory.goods-recieve-note.create',compact('branches', 'stores', 'suppliers', 'categories', 'brands', 'products', 'auth_user', 'new_grn_serial', 'row'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, GoodsRecieveService $service)
    {
        $validator = $service->createGoodsRecieveValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $result = $service->createGoodsRecieveNote($request);

        if($result){
            return Redirect('/goods-recieve-note')->with('success','New Goods Recieve Note Added Successfully');
        }else{
            return Redirect('/goods-recieve-note/create/'. $request->requisition_id)->with('error','Something is went wrong');
            // return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\GoodsReceiveNote  $goodsReceiveNote
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = GoodsReceiveNote::find($id);

        return view('inventory.goods-recieve-note.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\GoodsReceiveNote  $goodsReceiveNote
     * @return \Illuminate\Http\Response
     */
    public function edit(GoodsReceiveNote $goodsReceiveNote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\GoodsReceiveNote  $goodsReceiveNote
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GoodsReceiveNote $goodsReceiveNote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\GoodsReceiveNote  $goodsReceiveNote
     * @return \Illuminate\Http\Response
     */
    public function destroy(GoodsReceiveNote $goodsReceiveNote)
    {
        //
    }
}
