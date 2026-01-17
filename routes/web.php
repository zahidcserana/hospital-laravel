<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Laravel 12)
|--------------------------------------------------------------------------
*/

// Redirect root
Route::get('/', function () {
    return redirect('login');
});

/*
|--------------------------------------------------------------------------
| COMMON / AJAX ROUTES
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\UpazilaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TempRequisitionItemsController;
use App\Http\Controllers\ProcurementRequisitionController;
use App\Http\Controllers\TempInterDepartmentRequisitionItemsController;
use App\Http\Controllers\InterDepartmentRequisitionController;

Route::get('/get-districts', [DistrictController::class, 'getDistricts']);
Route::get('/get-upazilas', [UpazilaController::class, 'getUpazilas']);
Route::get('/get-products', [ProductController::class, 'getProducts']);
Route::get('/get-suppliers/{id}', [SupplierController::class, 'getSuppliers']);
Route::get('/get-supplier-contact/{supplier_id}', [SupplierController::class, 'getSupplierContact']);

/*
|--------------------------------------------------------------------------
| PROCUREMENT REQUISITION
|--------------------------------------------------------------------------
*/
Route::post(
    '/store-temp-requisition-items',
    [TempRequisitionItemsController::class, 'storeTempProcurementRequisitionItems']
);
Route::get(
    '/remove-requisition-item/{id}',
    [TempRequisitionItemsController::class, 'destroyTempRequisitionItem']
);
Route::get(
    '/remove-old-requisition-item/{id}',
    [ProcurementRequisitionController::class, 'destroyRequisitionItem']
);
Route::get(
    '/update-requisition-item-quantity/{id}',
    [ProcurementRequisitionController::class, 'updateProcurementRequisitionItems']
);
Route::get(
    '/approve-requisition/{requisition_id}',
    [ProcurementRequisitionController::class, 'approveProcurementRequisition']
);

/*
|--------------------------------------------------------------------------
| INTER DEPARTMENT REQUISITION
|--------------------------------------------------------------------------
*/
Route::post(
    '/store-temp-inter-department-requisition-items',
    [TempInterDepartmentRequisitionItemsController::class, 'storeTempInterDepartmentRequisitionItems']
);
Route::get(
    '/remove-inter-department-requisition-item/{id}',
    [TempInterDepartmentRequisitionItemsController::class, 'destroyTempInterDepartmentRequisitionItem']
);
Route::get(
    '/remove-old-inter-department-requisition-item/{id}',
    [InterDepartmentRequisitionController::class, 'destroyInterDepartmentRequisitionItem']
);
Route::get(
    '/update-inter-department-requisition-item-quantity/{id}',
    [InterDepartmentRequisitionController::class, 'updateInterDepartmentRequisitionItems']
);
Route::get(
    '/approve-inter-department-requisition/{requisition_id}',
    [InterDepartmentRequisitionController::class, 'approveInterDepartmentRequisition']
);

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (IMPORTANT)
|--------------------------------------------------------------------------
| Laravel 12 does NOT support Auth::routes()
| Use Breeze / Fortify instead
|--------------------------------------------------------------------------
*/
// ❌ REMOVE: Auth::routes();

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\UsersController;
use App\Http\Controllers\Auth\RoleController;
use App\Http\Controllers\Auth\ResourceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StoreTypeController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProcurementIssueNoteController;
use App\Http\Controllers\GoodsReceiveNoteController;
use App\Http\Controllers\GoodsIssueNoteController;
use App\Http\Controllers\IncidenceReportController;
use App\Http\Controllers\InventoryUsageController;
use App\Http\Controllers\PatientsController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorSpecialityController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\IpdServicesController;
use App\Http\Controllers\IpdBillingController;
use App\Http\Controllers\CorporateDiscountController;

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {

    Route::get('/', [HomeController::class, 'index']);
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    Route::get('user-profile', [UsersController::class, 'showUserProfile']);
    Route::get('change-password', [UsersController::class, 'showChangePassword']);
    Route::post('change-password', [UsersController::class, 'changePassword']);
    Route::post('change-user-status', [UsersController::class, 'changeUserStatus']);

    Route::resource('user-role', RoleController::class);
    Route::resource('user-resource', ResourceController::class);
    Route::resource('users', UsersController::class);

    Route::resource('department', DepartmentController::class);
    Route::post('change-department-status', [DepartmentController::class, 'changeDepartmentStatus']);

    Route::resource('designation', DesignationController::class);
    Route::post('change-designation-status', [DesignationController::class, 'changeDesignationStatus']);

    Route::resource('branch', BranchController::class);
    Route::post('change-branch-status', [BranchController::class, 'changeBranchStatus']);

    Route::resource('brand', BrandController::class);
    Route::post('change-brand-status', [BrandController::class, 'changeBrandStatus']);

    Route::resource('unit', UnitController::class);
    Route::post('change-unit-status', [UnitController::class, 'changeUnitStatus']);

    Route::resource('category', CategoryController::class);
    Route::post('change-category-status', [CategoryController::class, 'changeCategoryStatus']);

    Route::resource('supplier', SupplierController::class);
    Route::post('change-supplier-status', [SupplierController::class, 'changeSupplierStatus']);

    Route::resource('product', ProductController::class);
    Route::post('change-product-status', [ProductController::class, 'changeProductStatus']);

    Route::resource('storetype', StoreTypeController::class);
    Route::post('change-storetype-status', [StoreTypeController::class, 'changeStoreTypeStatus']);

    Route::resource('store', StoreController::class);
    Route::post('change-store-status', [StoreController::class, 'changeStoreStatus']);

    Route::resource('inventory', InventoryController::class);
    Route::post('change-inventory-status', [InventoryController::class, 'changeInventoryStatus']);

    Route::resource('procurement-requisition', ProcurementRequisitionController::class);
    Route::post(
        'procurement-requisition/change-status',
        [ProcurementRequisitionController::class, 'updatePRNStatus']
    );
    Route::get('trashed-prn-items', [ProcurementRequisitionController::class, 'trashedPrnItems']);
    Route::get('restore-trashed-prn-item/{id}', [ProcurementRequisitionController::class, 'retrieveTrashedPRN']);
    Route::get('onhold-prn-items', [ProcurementRequisitionController::class, 'onHoldPrnItems'])->name('prnOnHold');
    Route::get('restore-onhold-prn/{id}', [ProcurementRequisitionController::class, 'retrieveOnHoldPRN']);
    Route::get('cancelled-prn-items', [ProcurementRequisitionController::class, 'cancelledPrnItems']);
    Route::get('restore-cancelled-prn/{id}', [ProcurementRequisitionController::class, 'retrieveCancelledPRN']);

    Route::resource('procurement-issue-note', ProcurementIssueNoteController::class);
    Route::get(
        'procurement-issue-note/create/{requisition_id}',
        [ProcurementIssueNoteController::class, 'create']
    );
    Route::post(
        'procurement-issue-note/change-procurement-status',
        [ProcurementIssueNoteController::class, 'updateProcurementStatus']
    );

    Route::resource('goods-recieve-note', GoodsReceiveNoteController::class);
    Route::get(
        'goods-recieve-note/create/{issue_id}',
        [GoodsReceiveNoteController::class, 'create']
    );

    Route::resource('inter-department-requisition', InterDepartmentRequisitionController::class);

    Route::resource('goods-issue-note', GoodsIssueNoteController::class);
    Route::get(
        'goods-issue-note/create/{requisition_id}',
        [GoodsIssueNoteController::class, 'create']
    );
    Route::post(
        'restore-unused-idr-items',
        [GoodsIssueNoteController::class, 'saveUnusedIdrItems']
    );

    Route::resource('incidence-report', IncidenceReportController::class);
    Route::resource('inventory-usage', InventoryUsageController::class);

    Route::resource('patient', PatientsController::class);
    Route::post('patient-visits', [PatientsController::class, 'saveVisits']);
    Route::get('patient/{id}/admission/{admissionId?}', [PatientsController::class, 'AdmissionForm']);
    Route::post('patient/admission', [PatientsController::class, 'patientAdmission']);
    Route::get('/patient/facesheet/{id}/print', [PatientsController::class, 'facesheet']);
    Route::post('patient-vitals', [PatientsController::class, 'saveVitals']);
    Route::post('patient-symptoms', [PatientsController::class, 'saveSymptoms']);
    Route::post('patient-tests', [PatientsController::class, 'saveTests']);
    Route::post('patient-diagnosis', [PatientsController::class, 'saveDiagnosis']);
    Route::post('patient-opinion', [PatientsController::class, 'saveOpinion']);
    Route::post('patient-prescription-items', [PatientsController::class, 'savePrescriptionItems']);
    Route::get('remove-prescription-item', [PatientsController::class, 'removePrescriptionItem']);
    Route::post('patient-prescription', [PatientsController::class, 'savePrescription']);
    Route::get('/patient-visit-prescription/{id}', [PatientsController::class, 'printReciept']);

    Route::resource('service', ServicesController::class);
    Route::post('change-service-status', [ServicesController::class, 'changeServiceStatus']);

    Route::resource('doctor', DoctorController::class);
    Route::resource('doctor-speciality', DoctorSpecialityController::class);

    Route::resource('billing', BillingController::class);
    Route::post('store-billing-items', [BillingController::class, 'storeBillingItems']);
    Route::get('/remove-billing-items/{id}', [BillingController::class, 'destroyBillingItem']);
    Route::get('/billing-reciept/{id}', [BillingController::class, 'printReciept']);
    Route::get('get-opd-billing-items', [BillingController::class, 'getOpdBillingItems']);

    Route::resource('ipd-service', IpdServicesController::class);
    Route::post('change-ipd-service-status', [IpdServicesController::class, 'changeIpdServiceStatus']);

    Route::resource('ipd-billing', IpdBillingController::class);
    Route::post('store-ipd-billing-items', [IpdBillingController::class, 'storeIpdBillingItems']);
    Route::get('get-ipd-billing-items', [IpdBillingController::class, 'getIpdBillingItems']);
    Route::get('/remove-ipd-billing-items/{id}', [IpdBillingController::class, 'destroyIpdBillingItem']);
    Route::get('/ipd-billing-reciept/{id}', [IpdBillingController::class, 'printReciept']);

    Route::resource('corporate-discount', CorporateDiscountController::class);
    Route::post(
        'change-corporate-discount-status',
        [CorporateDiscountController::class, 'changeCorporateDiscountStatus']
    );
});
