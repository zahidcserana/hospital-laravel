<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\BillingItems;
use App\Models\BillingSerial;
use App\Models\Branch;
use App\Models\Patients;
use App\Models\Services;
use App\Services\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BillingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $auth_user = Auth::user();
        $query = Billing::select();

        if ($q = $request->q) {
            $query = $query->where(function ($query) use ($q) {
                $query->with(['getPatient'])
                    ->orWhere('date', 'like', '%' . $q . '%')
                    ->orWhere('billing_number', 'like', '%' . $q . '%')
                    ->orWhereHas('getPatient', function ($query) use ($q) {
                        $query->where('patient_number', 'like', '%' . $q . '%');
                        $query->orWhere('full_name', 'like', '%' . $q . '%');
                        $query->orWhere('mobile_number', 'like', '%' . $q . '%');
                    });
            });
        }

        $rows = $query->paginate(10);

        foreach ($rows as $row) {
            $list = [];
            foreach ($row->getBillingItems as $item) {
                $aData = [];
                $aData['service_code'] = $item->getService->service_code;
                $aData['name'] = $item->getService->name;
                $aData['product_type'] = $item->getService->product_type;
                $aData['subtotal'] = $item->subtotal;
                $aData['quantity'] = $item->quantity;
                $aData['unit_price'] = $item->unit_price;

                $list[$item->getService->product_type][] = $aData;
            }
            $row->list = $list;

            $billingItems = DB::table('billing_items')->where('billing_id', $row->id)->get();
            $sum = 0;

            foreach ($billingItems as $billingItems) {
                $sum += $billingItems->subtotal;
            }

            $bill = $sum;
            $row->ttl_bill = ($bill - 0) - ($row->discount - 0);
        }

        return view('opd.billing.index', compact('rows', 'auth_user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $auth_user = Auth::user();
        $patients = Patients::where('is_active', 1)->get();
        $services = Services::where('is_active', 1)->get();

        $last_bill_serial = BillingSerial::select('serial')->latest('created_at')->first();
        $new_bill_serial = ($last_bill_serial->serial ?? 0 - 0) + 1;

        return view('opd.billing.create', compact('services', 'patients', 'auth_user', 'new_bill_serial'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, BillingService $service)
    {
        $validator = $service->createBillingValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $result = $service->createBilling($request);

        if ($result) {
            return Redirect('/billing')->with('success', 'New Billing Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Billing  $billing
     * @return \Illuminate\Http\Response
     */
    public function show(Billing $billing)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Billing  $billing
     * @return \Illuminate\Http\Response
     */
    public function edit(Billing $billing)
    {
        dd($billing);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Billing  $billing
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Billing $billing)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Billing  $billing
     * @return \Illuminate\Http\Response
     */
    public function destroy(Billing $billing)
    {
        //
    }

    public function getOpdBillingItems(Request $request)
    {
        $billing_service_items = BillingItems::where('billing_number', $request->billing_number)->where('patient_id', $request->patient_id)->whereNotNull('service_id')->where('is_paid', false)->orderBy('id', 'ASC')->get();

        if ($billing_service_items) {

            $billing_items_detail = [];
            foreach ($billing_service_items as $bsi) {
                $biling_services = Services::where('id', $bsi->service_id)->where('is_active', 1)->first();

                $product_detail = [];
                $product_detail['id'] = $bsi->id;
                $product_detail['quantity'] = $bsi->quantity;
                $product_detail['code'] = $biling_services->service_code;
                $product_detail['name'] = $biling_services->name;
                $product_detail['product_type'] = $biling_services->product_type;
                $product_detail['unit_price'] = $biling_services->charge;
                $product_detail['subtotal'] = $biling_services->charge;

                $billing_items_detail[$biling_services->product_type][] = $product_detail;
            }

            return response()->json(array('data' => $billing_items_detail, 'ttl_bill' => $billing_service_items->sum('subtotal'), 'success' => true));
        }
    }
    public function storeBillingItems(Request $request)
    {
        $temp_exists = BillingItems::where('date', $request->date)->where('billing_number', $request->billing_number)->where('patient_id', $request->patient_id)->where('service_id', $request->service_id)->first();

        if ($temp_exists) {

            $billing_service_items = BillingItems::where('billing_number', $request->billing_number)->where('patient_id', $request->patient_id)->whereNotNull('service_id')->where('is_paid', false)->orderBy('id', 'ASC')->get();

            $billing_items_detail = [];
            foreach ($billing_service_items as $bsi) {
                $biling_services = Services::where('id', $bsi->service_id)->where('is_active', 1)->first();

                $product_detail = [];
                $product_detail['id'] = $bsi->id;
                $product_detail['quantity'] = $bsi->quantity;
                $product_detail['code'] = $biling_services->service_code;
                $product_detail['name'] = $biling_services->name;
                $product_detail['product_type'] = $biling_services->product_type;
                $product_detail['unit_price'] = $biling_services->charge;
                $product_detail['subtotal'] = $biling_services->charge * $bsi->quantity;
                // $billing_items_detail[] = $product_detail;
                $billing_items_detail[$biling_services->product_type][] = $product_detail;
            }

            return response()->json(array('data' => $billing_items_detail, 'ttl_bill' => $billing_service_items->sum('subtotal'), 'msg' => 'billing item can not be added. it already exists!', 'success' => false));
        } else {
            $services = Services::where('id', $request->service_id)->where('is_active', 1)->first();

            try {
                DB::beginTransaction();
                $tab = new BillingItems;
                $tab->date = $request->date;
                $tab->billing_number = $request->billing_number;
                $tab->patient_id = $request->patient_id;
                $tab->service_id = $request->service_id;
                $tab->quantity = $request->quantity ?? 1;
                $tab->unit_price = $services->charge;
                $tab->subtotal = $services->charge * $tab->quantity;
                $tab->created_by = Auth::user()->id;
                $tab->updated_by = Auth::user()->id;
                $result = $tab->save();

                if ($result) {
                    DB::commit();
                    $billing_service_items = BillingItems::where('billing_number', $request->billing_number)->where('patient_id', $request->patient_id)->whereNotNull('service_id')->where('is_paid', false)->orderBy('id', 'ASC')->get();

                    $billing_items_detail = [];
                    foreach ($billing_service_items as $bsi) {
                        $biling_services = Services::where('id', $bsi->service_id)->where('is_active', 1)->first();

                        $product_detail = [];
                        $product_detail['id'] = $bsi->id;
                        $product_detail['code'] = $biling_services->service_code;
                        $product_detail['name'] = $biling_services->name;
                        $product_detail['product_type'] = $biling_services->product_type;
                        $product_detail['unit_price'] = $biling_services->charge;
                        $product_detail['quantity'] = $bsi->quantity;
                        $product_detail['subtotal'] = $biling_services->charge * $bsi->quantity;

                        // $billing_items_detail[] = $product_detail;
                        $billing_items_detail[$biling_services->product_type][] = $product_detail;
                    }

                    return response()->json(array('data' => $billing_items_detail, 'ttl_bill' => $billing_service_items->sum('subtotal'), 'msg' => 'billing item added successfully!', 'success' => true));
                }
            } catch (\Exception $e) {
                DB::rollBack();
                echo 'Caught exception: ', $e->getMessage(), "\n";
            }
        }
    }

    public function destroyBillingItem($id)
    {
        $item = BillingItems::findOrFail($id);
        $list = BillingItems::where('id', '<>', $item->id)->where('billing_number', $item->billing_number)->where('patient_id', $item->patient_id)->whereNotNull('service_id')->where('is_paid', false)->get();
        $ttl_bill = $list->sum('subtotal');
        $count = $list->count();
        $del = $item->delete();

        if ($del) {
            return response()->json(array('data' => ['ttl_bill' => $ttl_bill, 'count' => $count]));
        } else {
            return response()->json(array('data' => 0));
        }
    }

    public function printReciept($id)
    {
        $row = Billing::find($id);
        $list = [];
        foreach ($row->getBillingItems as $item) {
            $aData = [];
            $aData['service_code'] = $item->getService->service_code;
            $aData['name'] = $item->getService->name;
            $aData['product_type'] = $item->getService->product_type;
            $aData['subtotal'] = $item->subtotal;
            $aData['quantity'] = $item->quantity;
            $aData['unit_price'] = $item->unit_price;

            $list[$item->getService->product_type][] = $aData;
        }
        $auth_user_branch = Auth::user()->branch_id;
        $branch = Branch::find($auth_user_branch);

        $bills = DB::table('billing_items')->where('billing_id', $row->id)->get();
        $bill = 0;
        if (!empty($bills)) {
            $bill = $bills->sum('subtotal');
        }
        $ttl_bill = ($bill - 0) - ($row->discount - 0);

        return view('opd.billing.reciept', compact('row', 'ttl_bill', 'branch', 'list'));
    }
}
