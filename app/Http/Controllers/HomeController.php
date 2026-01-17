<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\BillingItems;
use App\Models\Doctor;
use App\Models\IpdBilling;
use App\Models\IpdBillingItem;
use App\Models\Patients;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $doctor = Doctor::all();
        $patient = Patients::all();
        $opdBilling = Billing::all();
        $opdBillingItem = BillingItems::all();
        $ipdBilling = IpdBilling::all();
        $ipdBillingItem = IpdBillingItem::all();

        $data = array(
            'totalDoctor' => $doctor->count(),
            'totalPatient' => $patient->count(),
            'totalOpdBilling' => $opdBillingItem->sum('subtotal') - $opdBilling->sum('discount'),
            'totalIpdBilling' => $ipdBillingItem->sum('subtotal') - $ipdBilling->sum('discount'),
        );

        return view('dashboard.index', $data);
    }
}
