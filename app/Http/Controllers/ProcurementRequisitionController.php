<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\PrnSerial;
use App\Models\ProcurementRequisition;
use App\Models\ProcurementRequisitionItems;
use App\Models\Product;
use App\Models\Store;
use App\Services\RequisitionService;
use App\TempRequisitionItems;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Notifications\ProcurementRequisitionOnHold;
use App\Models\User;

class ProcurementRequisitionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = ProcurementRequisition::where('status', '!=', 'onhold')->where('status', '!=', 'cancelled')->select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getBranch', 'getStore'])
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
        $permitted_roles = array(3,4,5,6);
        return view('inventory.procurement-requisition.index',compact('rows', 'auth_user', 'permitted_roles'));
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
        $categories = Category::where('is_active', 1)->get();
        $brands = Brand::where('is_active', 1)->get();
        $auth_user_branch = Auth::user()->branch_id;

        $last_prn_serial = PrnSerial::select('serial')->latest('created_at')->first();
        $new_prn_serial = ($last_prn_serial->serial??0-0)+1;

        return view('inventory.procurement-requisition.create',compact('branches', 'stores', 'categories', 'brands', 'auth_user_branch', 'new_prn_serial'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, RequisitionService $service)
    {
        $validator = $service->createProcurementRequisitionValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $result = $service->createProcurementRequisition($request);

        if($result){
            return Redirect('/procurement-requisition')->with('success','New Procurement Requisition Added Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ProcurementRequisition  $procurementRequisition
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = ProcurementRequisition::find($id);

        return view('inventory.procurement-requisition.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ProcurementRequisition  $procurementRequisition
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = ProcurementRequisition::find($id);
        $branches = Branch::where('is_active', 1)->get();
        $stores = Store::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        $brands = Brand::where('is_active', 1)->get();

        return view('inventory.procurement-requisition.edit',compact('row','branches', 'stores', 'categories', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ProcurementRequisition  $procurementRequisition
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, RequisitionService $service, $id)
    {
        $validator = $service->editProcurementRequisitionValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $result = $service->editProcurementRequisition($request, $id);

        if ($result) {
            return Redirect('/procurement-requisition')->with('success', 'New Procurement Requisition Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ProcurementRequisition  $procurementRequisition
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = ProcurementRequisition::destroy($id);
        if($del){
            return response()->json(array('data'=>1));
        } else {
            return response()->json(array('data'=>0));
        }
    }

    public function destroyRequisitionItem($id)
    {
        $del = DB::table('procurement_requisition_items')->where('id', $id)->delete();
        if($del){
            return response()->json(array('data'=>1));
        } else {
            return response()->json(array('data'=>0));
        }
    }

    public function updateProcurementRequisitionItems(Request $request,$id){
        try {
            DB::beginTransaction();
            $tabs = TempRequisitionItems::find($id);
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

    public function approveProcurementRequisition(RequisitionService $service, $requisition_id)
    {
        $result = $service->approveProcurementRequisition($requisition_id);

        if ($result) {
            return Redirect('/procurement-requisition')->with('success', 'New Procurement Requisition Approved Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    public function updatePRNStatus(Request $request){
        try {
            DB::beginTransaction();

            if($request->status==1){
                $procurement_requisition = ProcurementRequisition::find($request->id);
                $procurement_requisition->status = 'onhold';
                $procurement_requisition->updated_by = Auth::user()->id;
                $success = $procurement_requisition->save();

                if ($success){
                    DB::commit();
                    $users = User::find(1);
                    $users->notify(new ProcurementRequisitionOnHold($procurement_requisition));

                    return response()->json(array('msg'=>'Procurement Requisition Status Successfully Updated', 'data'=>1));
                } else {
                    DB::rollBack();
                    return response()->json(array('msg'=>'Sorry Failed To Update', 'data'=>0));
                }
            }elseif($request->status==2){
                $procurement_requisition = ProcurementRequisition::find($request->id);
                $procurement_requisition->status = 'cancelled';
                $procurement_requisition->updated_by = Auth::user()->id;
                $success = $procurement_requisition->save();

                if ($success){
                    DB::commit();
                    return response()->json(array('msg'=>'Procurement Requisition Status Successfully Updated', 'data'=>1));
                } else {
                    DB::rollBack();
                    return response()->json(array('msg'=>'Sorry Failed To Update', 'data'=>0));
                }
            }else{
                $procurement_requisition = ProcurementRequisition::find($request->id);
                $procurement_requisition->status = 'none';
                $procurement_requisition->updated_by = Auth::user()->id;
                $success = $procurement_requisition->save();

                if ($success){
                    DB::commit();
                    return response()->json(array('msg'=>'Procurement Requisition Status Successfully Updated', 'data'=>1));
                } else {
                    DB::rollBack();
                    return response()->json(array('msg'=>'Sorry Failed To Update', 'data'=>0));
                }
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(array('msg'=>$e->getMessage(), 'data'=>0));
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function trashedPrnItems(Request $request)
    {
        $query = ProcurementRequisition::onlyTrashed()->select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getBranch', 'getStore'])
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
        $permitted_roles = array(3,4,5,6);
        return view('inventory.procurement-requisition.trashed',compact('rows', 'auth_user', 'permitted_roles'));
    }

    public function retrieveTrashedPRN($id){
        try {
            DB::beginTransaction();
            $tabs = ProcurementRequisition::withTrashed()->find($id);
            $success = $tabs->restore();
            if ($success){
                DB::commit();
                return response()->json(array('msg'=>'Procurement Requisition Item Successfully Restored', 'data'=>1));
            } else {
                DB::rollBack();
                return response()->json(array('msg'=>'Sorry Failed To Restore', 'data'=>0));
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(array('msg'=>$e->getMessage(), 'data'=>0));
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function onHoldPrnItems(Request $request)
    {
        $notificationid = $request->notification_id;

        $notification = auth()->user()->unreadNotifications->find($notificationid);
        if($notification) {
            $notification->markAsRead();
        }

        $query = ProcurementRequisition::where('status', 'onhold')->select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getBranch', 'getStore'])
                    ->orWhere('requisition_number','like','%' . $q. '%')
                    ->orWhereHas('getBranch', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    })
                    ->orWhereHas('getStore', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    });
            });
        }

        if($id =$request->id){
            $query =$query->where('id', $id);
        }

        $rows = $query->paginate(10);
        $auth_user = Auth::user();
        $permitted_roles = array(3,4,5,6);
        return view('inventory.procurement-requisition.on_hold',compact('rows', 'auth_user', 'permitted_roles'));
    }

    public function retrieveOnHoldPRN($id){
        try {
            DB::beginTransaction();
            $procurement_requisition = ProcurementRequisition::find($id);
            $procurement_requisition->status = 'none';
            $procurement_requisition->updated_by = Auth::user()->id;
            $success = $procurement_requisition->save();

            if ($success) {
                DB::commit();
                return Redirect('/procurement-requisition')->with('success', 'Procurement Requisition Successfully Restored');
            } else {
                DB::rollBack();
                return back()->withInput()->with('error', 'Something is went wrong!!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(array('msg'=>$e->getMessage(), 'data'=>0));
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function cancelledPrnItems(Request $request)
    {
        $query = ProcurementRequisition::where('status', 'cancelled')->select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getBranch', 'getStore'])
                    ->orWhere('requisition_number','like','%' . $q. '%')
                    ->orWhereHas('getBranch', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    })
                    ->orWhereHas('getStore', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    });
            });
        }

        if($id =$request->id){
            $query =$query->where('id', $id);
        }

        $rows = $query->paginate(10);
        $auth_user = Auth::user();
        $permitted_roles = array(3,4,5,6);
        return view('inventory.procurement-requisition.on_hold',compact('rows', 'auth_user', 'permitted_roles'));
    }

    public function retrieveCancelledPRN($id){
        try {
            DB::beginTransaction();
            $procurement_requisition = ProcurementRequisition::find($id);
            $procurement_requisition->status = 'none';
            $procurement_requisition->updated_by = Auth::user()->id;
            $success = $procurement_requisition->save();

            if ($success) {
                DB::commit();
                return Redirect('/procurement-requisition')->with('success', 'Procurement Requisition Successfully Restored');
            } else {
                DB::rollBack();
                return back()->withInput()->with('error', 'Something is went wrong!!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(array('msg'=>$e->getMessage(), 'data'=>0));
        }
    }
}
