<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\IdrSerial;
use App\Models\InterDepartmentRequisition;
use App\Models\TempInterDepartmentRequisitionItems;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\Services\InterDepartmentRequisitionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InterDepartmentRequisitionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = InterDepartmentRequisition::select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getBranch', 'getStore'])
                    ->orWhere('requisition_number','like','%' . $q. '%')
                    ->orWhere('requisition_date','like','%' . $q. '%')
                    ->orWhereHas('getDepartment', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    })
                    ->orWhereHas('getRequestedBy', function ($query) use ($q) {
                        $query->where('full_name', 'like', '%' . $q. '%');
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

        return view('inventory.inter-department-requisition.index',compact('rows', 'auth_user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $auth_user = Auth::user();

        $branches = Branch::where('is_active', 1)->get();
        $stores = Store::where('is_active', 1)->where('branch_id',$auth_user->branch_id)->get();
        $departments = Department::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        $brands = Brand::where('is_active', 1)->get();

        $last_idr_serial = IdrSerial::select('serial')->latest('created_at')->first();
        $new_idr_serial = ($last_idr_serial->serial??0-0)+1;

        return view('inventory.inter-department-requisition.create',compact('branches', 'stores', 'departments', 'categories', 'brands', 'auth_user', 'new_idr_serial'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, InterDepartmentRequisitionService $service)
    {
        $validator = $service->createInterDepartmentRequisitionValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $result = $service->createInterDepartmentRequisition($request);

        if($result){
            return Redirect('/inter-department-requisition')->with('success','New Procurement Requisition Added Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\InterDepartmentRequisition  $interDepartmentRequisition
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = InterDepartmentRequisition::find($id);

        return view('inventory.inter-department-requisition.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\InterDepartmentRequisition  $interDepartmentRequisition
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = InterDepartmentRequisition::find($id);
        $branches = Branch::where('is_active', 1)->get();
        $stores = Store::where('is_active', 1)->get();
        $departments = Department::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        $brands = Brand::where('is_active', 1)->get();

        return view('inventory.inter-department-requisition.edit',compact('row','branches', 'stores', 'departments', 'categories', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\InterDepartmentRequisition  $interDepartmentRequisition
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InterDepartmentRequisitionService $service, $id)
    {
        $validator = $service->editInterDepartmentRequisitionValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $result = $service->editInterDepartmentRequisition($request, $id);

        if ($result) {
            return Redirect('/inter-department-requisition')->with('success', 'New Procurement Requisition Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\InterDepartmentRequisition  $interDepartmentRequisition
     * @return \Illuminate\Http\Response
     */
    public function destroy(InterDepartmentRequisition $interDepartmentRequisition)
    {
        //
    }


    public function destroyInterDepartmentRequisitionItem($id)
    {
        $del = DB::table('inter_department_requisition_items')->where('id', $id)->delete();
        if($del){
            return response()->json(array('data'=>1));
        } else {
            return response()->json(array('data'=>0));
        }
    }

    public function updateInterDepartmentRequisitionItems(Request $request,$id){
        try {
            DB::beginTransaction();
            $tabs = TempInterDepartmentRequisitionItems::find($id);
            $tabs->quantity = $request->quantity;
            $success = $tabs->save();
            if ($success){
                DB::commit();
                return response()->json(array('msg'=>'Requisition Item Quantity Successfully Updated', 'data'=>1));
            } else {
                DB::rollBack();
                return response()->json(array('msg'=>'Sorry Failed To Update', 'data'=>0));
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(array('msg'=>$e->getMessage(), 'data'=>0));
        }
    }

    public function approveInterDepartmentRequisition(InterDepartmentRequisitionService $service, $requisition_id)
    {
        $result = $service->approveInterDepartmentRequisition($requisition_id);

        if ($result) {
            return Redirect('/inter-department-requisition')->with('success', 'New Procurement Requisition Approved Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }
}
