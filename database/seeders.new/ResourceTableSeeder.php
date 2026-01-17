<?php

use Illuminate\Database\Seeder;
use Shanto\Acl\Models\Resource;

class ResourceTableSeeder extends Seeder {

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\RoleController@index', false),'name'=>'Role List', 'controller'=>'Role', 'action'=>'Shanto\Acl\Http\RoleController@index']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\RoleController@create', false),'name'=>'Role Create', 'controller'=>'Role', 'action'=>'Shanto\Acl\Http\RoleController@create']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\RoleController@edit', false),'name'=>'Role Edit', 'controller'=>'Role', 'action'=>'Shanto\Acl\Http\RoleController@edit']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\RoleController@destroy', false),'name'=>'Role Delete', 'controller'=>'Role', 'action'=>'Shanto\Acl\Http\RoleController@destroy']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\RoleController@store', false),'name'=>'Role Save', 'controller'=>'Role', 'action'=>'Shanto\Acl\Http\RoleController@store']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\RoleController@update', false),'name'=>'Role Update', 'controller'=>'Role', 'action'=>'Shanto\Acl\Http\RoleController@update']);

        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\ResourceController@index', false),'name'=>'Resource List', 'controller'=>'Resource', 'action'=>'Shanto\Acl\Http\ResourceController@index']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\ResourceController@create', false),'name'=>'Resource Create', 'controller'=>'Resource', 'action'=>'Shanto\Acl\Http\ResourceController@create']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\ResourceController@edit', false),'name'=>'Resource Edit', 'controller'=>'Resource', 'action'=>'Shanto\Acl\Http\ResourceController@edit']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\ResourceController@destroy', false),'name'=>'Resource Delete', 'controller'=>'Resource', 'action'=>'Shanto\Acl\Http\ResourceController@destroy']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\ResourceController@store', false),'name'=>'Resource Save', 'controller'=>'Resource', 'action'=>'Shanto\Acl\Http\ResourceController@store']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\ResourceController@update', false),'name'=>'Resource Update', 'controller'=>'Resource', 'action'=>'Shanto\Acl\Http\ResourceController@update']);
        Resource::create(['resource_id'=>sha1('Shanto\Acl\Http\ResourceController@reGenerateResource', false),'name'=>'Resource ReGenerateResource', 'controller'=>'Resource', 'action'=>'Shanto\Acl\Http\ResourceController@reGenerateResource']);


        $controllers = [
            ['model' => 'InventoryUsage', 'controller' => 'InventoryUsageController'],
            ['model' => 'Department', 'controller' => 'DepartmentController'],
            ['model' => 'GoodsReceiveNote', 'controller' => 'GoodsReceiveNoteController'],
            ['model' => 'Home', 'controller' => 'HomeController'],
            ['model' => 'Patients', 'controller' => 'PatientsController'],
            ['model' => 'Billing', 'controller' => 'BillingController'],
            ['model' => 'Auth-Users', 'controller' => 'Auth\UsersController'],
            ['model' => 'Doctor', 'controller' => 'DoctorController'],
            ['model' => 'IpdBilling', 'controller' => 'IpdBillingController'],
            ['model' => 'Store', 'controller' => 'StoreController'],
            ['model' => 'ProcurementRequisition', 'controller' => 'ProcurementRequisitionController'],
            ['model' => 'InterDepartmentRequisition', 'controller' => 'InterDepartmentRequisitionController'],
            ['model' => 'Product', 'controller' => 'ProductController'],
            ['model' => 'Brand', 'controller' => 'BrandController'],
            ['model' => 'Auth-Resource', 'controller' => 'Auth\ResourceController'],
            ['model' => 'Branch', 'controller' => 'BranchController'],
            ['model' => 'StoreType', 'controller' => 'StoreTypeController'],
            ['model' => 'Services', 'controller' => 'ServicesController'],
            ['model' => 'IpdServices', 'controller' => 'IpdServicesController'],
            ['model' => 'Inventory', 'controller' => 'InventoryController'],
            ['model' => 'IncidenceReport', 'controller' => 'IncidenceReportController'],
            ['model' => 'Supplier', 'controller' => 'SupplierController'],
            ['model' => 'Designation', 'controller' => 'DesignationController'],
            ['model' => 'Unit', 'controller' => 'UnitController'],
            ['model' => 'Category', 'controller' => 'CategoryController'],
            ['model' => 'GoodsIssueNote', 'controller' => 'GoodsIssueNoteController'],
            ['model' => 'Auth-Role', 'controller' => 'Auth\RoleController'],
            ['model' => 'ProcurementIssueNote', 'controller' => 'ProcurementIssueNoteController'],
            ['model' => 'DoctorSpeciality', 'controller' => 'DoctorSpecialityController'],
        ];

        $actions = [
            'index',
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ];

        foreach ($actions as $action) {
            foreach ($controllers as $controller) {
                $resource = "App\Http\Controllers\\". $controller['controller'] .'@' . $action;
                $name = $controller['model'] . ' ' . ($action == 'index'?'List':$action);

                Resource::create(['resource_id'=>sha1($resource, false),'name'=>$name, 'controller'=>$controller['model'], 'action'=>$resource]);
            }
        }
    }
}
