<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Product::select();

        if($q =$request->q){
            $query =$query
                ->where('name','like','%' . $q. '%')
                ->orWhere('code','like', $q . '%')
                ->orWhere('description','like', $q . '%');
        }

        if($request->supplier_id) {
            $query = $query->with(['getSupplier'])
                ->where('supplier_id', $request->supplier_id);
        }

        $rows = $query->paginate(10);
        $suppliers = Supplier::where('is_active', 1)->get();
        return view('inventory.product.index',compact('rows', 'suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $brands = Brand::where('is_active', 1)->get();
        $units = Unit::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        $suppliers = Supplier::where('is_active', 1)->get();

        return view('inventory.product.create',compact('brands', 'units', 'categories', 'suppliers'));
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
            'code' => ['required'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:500'],
            'supplier_id' => ['required'],
            'unit_id' => ['required'],
            'brand_id' => ['required'],
            'category_id' => ['required'],
            'expiry_date' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = new Product;
        $tab->code = $request->code;
        $tab->name = $request->name;
        $tab->description = $request->description;
        $tab->supplier_id = $request->supplier_id;
        $tab->unit_id = $request->unit_id;
        $tab->brand_id = $request->brand_id;
        $tab->category_id = $request->category_id;
        $tab->expiry_date = $request->expiry_date;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/product')->with('success','New Product Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Product::find($id);

        return view('inventory.product.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Product::find($id);
        $brands = Brand::where('is_active', 1)->get();
        $units = Unit::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        $suppliers = Supplier::where('is_active', 1)->get();

        return view('inventory.product.edit',compact('row','brands', 'units', 'categories', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'code' => ['required'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:500'],
            'supplier_id' => ['required'],
            'unit_id' => ['required'],
            'brand_id' => ['required'],
            'category_id' => ['required'],
            'expiry_date' => ['required'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = Product::find($id);
        $tab->code = $request->code;
        $tab->name = $request->name;
        $tab->description = $request->description;
        $tab->supplier_id = $request->supplier_id;
        $tab->unit_id = $request->unit_id;
        $tab->brand_id = $request->brand_id;
        $tab->category_id = $request->category_id;
        $tab->expiry_date = $request->expiry_date;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/product')->with('success','Product Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = Product::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function changeProductStatus(Request $request)
    {
        $product = Product::find($request->product_id);

        if($product->is_active==1){
            $product->is_active = 0;
        }else{
            $product->is_active = 1;
        }

        $result = $product->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }

    public function getProducts(Request $request)
    {
        $products = Product::select('id','name')
            ->where('category_id', $request->category_id)
            ->where('brand_id', $request->brand_id)
            ->where('is_active', 1)->get();

        return response()->json(array('data'=>$products));
    }

    public function getProductDetail(Request $request)
    {
        $products = Product::where('id', $request->product_id)->where('is_active', 1)->first();

        $product_detail = [];
        $product_detail['id'] = $products->id;
        $product_detail['code'] = $products->code;
        $product_detail['name'] = $products->name;
        $product_detail['category'] = $products->getCategory->name;
        $product_detail['brand'] = $products->getBrand->name;
        $product_detail['quantity'] = $request->quantity;
        $product_detail['unit'] = $products->getUnit->name;
        $product_detail['description'] = $products->description;

        return response()->json(array('data'=>$product_detail));
    }


}
