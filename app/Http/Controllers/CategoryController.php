<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Category::select();

        if($q =$request->q){
            $query =$query
                ->where('name','like','%' . $q. '%')
                ->orWhere('description','like', $q . '%');
        }

        $rows = $query->paginate(10);

        return view('inventory.category.index',compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('inventory.category.create');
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

        $tab = new Category;
        $tab->name = $request->name;
        $tab->description = $request->description;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/category')->with('success','New Category Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Category::find($id);

        return view('inventory.category.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Category::find($id);

        return view('inventory.category.edit',compact('row'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Category  $category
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

        $tab = Category::find($id);
        $tab->name = $request->name;
        $tab->description = $request->description;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/category')->with('success','New Category Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = Category::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function changeCategoryStatus(Request $request)
    {
        $category = Category::find($request->category_id);

        if($category->is_active==1){
            $category->is_active = 0;
        }else{
            $category->is_active = 1;
        }

        $result = $category->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }
}
