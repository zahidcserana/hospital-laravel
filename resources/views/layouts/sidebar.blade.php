<!-- ========== Left Sidebar Start ========== -->
<div class="left-side-menu">

    <div class="slimscroll-menu">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <ul class="metismenu" id="side-menu">
                {{-- <li class="menu-title">Navigation</li>
                --}}

                <li>
                    <a href="/dashboard" class="
{{ Request::is('*/dashboard') || Request::is('*/dashboard/*') || Request::is('dashboard') || Request::is('dashboard/*') || Request::is('/') || Request::is('/*') ? 'active' : '' }}
                    ">
                        <i class="fe-airplay"></i>
                        <span> Dashboard </span>
                    </a>
                </li>

                @if (has_group_access(['Auth-Users', 'Auth-Role', 'Auth-Resource', 'Department', 'Designation', 'Branch', 'Services', 'DoctorSpeciality', 'Doctor']))
                    <li class=" {{ Request::is('*/users') ||
                Request::is('*/users/*') ||
                Request::is('users') ||
                Request::is('users/*') ||
                (Request::is('*/user-role') || Request::is('*/user-role/*') || Request::is('user-role') || Request::is('user-role/*')) ||
                (Request::is('*/user-resource') || Request::is('*/user-resource/*') || Request::is('user-resource') || Request::is('user-resource/*')) ||
                (Request::is('*/role') || Request::is('*/role/*') || Request::is('role') || Request::is('role/*')) ||
                (Request::is('*/resource') || Request::is('*/resource/*') || Request::is('resource') || Request::is('resource/*')) ||
                (Request::is('*/department') || Request::is('*/department/*') || Request::is('department') || Request::is('department/*')) ||
                (Request::is('*/designation') || Request::is('*/designation/*') || Request::is('designation') || Request::is('designation/*')) ||
                (Request::is('*/branch') || Request::is('*/branch/*') || Request::is('branch') || Request::is('branch/*')) ||
                (Request::is('*/doctor-speciality') || Request::is('*/doctor-speciality/*') || Request::is('doctor-speciality') || Request::is('doctor-speciality/*')) ||
                (Request::is('*/service') || Request::is('*/service/*') || Request::is('service') || Request::is('service/*')) ||
                (Request::is('*/doctor') || Request::is('*/doctor/*') || Request::is('doctor') || Request::is('doctor/*'))
                    ? 'active'
                    : '' }}">
                        <a href="javascript: void(0);">
                            <i class="fe-settings"></i>
                            <span> Settings </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="nav-second-level {{ Request::is('*/users') || Request::is('*/users/*') || Request::is('users') || Request::is('users/*') || (Request::is('*/user-role') || Request::is('*/user-role/*') || Request::is('user-role') || Request::is('user-role/*')) || (Request::is('*/user-resource') || Request::is('*/user-resource/*') || Request::is('user-resource') || Request::is('user-resource/*')) || (Request::is('*/role') || Request::is('*/role/*') || Request::is('role') || Request::is('role/*')) || (Request::is('*/resource') || Request::is('*/resource/*') || Request::is('resource') || Request::is('resource/*')) || (Request::is('*/department') || Request::is('*/department/*') || Request::is('department') || Request::is('department/*')) || (Request::is('*/designation') || Request::is('*/designation/*') || Request::is('designation') || Request::is('designation/*')) || (Request::is('*/branch') || Request::is('*/branch/*') || Request::is('branch') || Request::is('branch/*')) ? 'collapse in' : '' }}"
                            aria-expanded="false">

                            @if (has_access('Auth\UsersController@index'))
                                <li
                                    class="{{ Request::is('*/users') || Request::is('*/users/*') || Request::is('users') || Request::is('users/*') ? 'active' : '' }}">
                                    <a href="/users"><i class="fe-chevrons-right"></i> User</a>
                                </li>
                            @endif
                            <!-- @if (has_access('Auth\RoleController@index'))
                                <li
                                    class="{{ Request::is('*/user-role') || Request::is('*/user-role/*') || Request::is('user-role') || Request::is('user-role/*') || (Request::is('*/role') || Request::is('*/role/*') || Request::is('role') || Request::is('role/*')) ? 'active' : '' }}">
                                    <a href="/user-role"><i class="fe-chevrons-right"></i>Role</a>
                                </li>
                            @endif 
                            @if (has_access('Auth\ResourceController@index'))
                                <li
                                    class="{{ Request::is('*/user-resource') || Request::is('*/user-resource/*') || Request::is('user-resource') || Request::is('user-resource/*') || (Request::is('*/resource') || Request::is('*/resource/*') || Request::is('resource') || Request::is('resource/*')) ? 'active' : '' }}">
                                    <a href="/user-resource"><i class="fe-chevrons-right"></i>Permission</a>
                                </li>
                            @endif-->
                            @if (has_access('DepartmentController@index'))
                                <li
                                    class="{{ Request::is('*/department') || Request::is('*/department/*') || Request::is('department') || Request::is('department/*') ? 'active' : '' }}">
                                    <a href="/department"><i class="fe-chevrons-right"></i>Department</a>
                                </li>
                            @endif
                            @if (has_access('DesignationController@index'))
                                <li
                                    class="{{ Request::is('*/designation') || Request::is('*/designation/*') || Request::is('designation') || Request::is('designation/*') ? 'active' : '' }}">
                                    <a href="/designation"><i class="fe-chevrons-right"></i>Designation</a>
                                </li>
                            @endif
                            @if (has_access('BranchController@index'))
                                <li
                                    class="{{ Request::is('*/branch') || Request::is('*/branch/*') || Request::is('branch') || Request::is('branch/*') ? 'active' : '' }}">
                                    <a href="/branch"><i class="fe-chevrons-right"></i>Branch</a>
                                </li>
                            @endif
                            @if (has_access('DoctorSpecialityController@index'))
                                <li
                                    class="{{ Request::is('*/doctor-speciality') || Request::is('*/doctor-speciality/*') || Request::is('doctor-speciality') || Request::is('doctor-speciality/*') ? 'active' : '' }}">
                                    <a href="/doctor-speciality"><i class="fe-chevrons-right"></i>Doctor Speciality</a>
                                </li>
                            @endif

                            @if (has_access('CorporateDiscountController@index'))
                                <li
                                    class="{{ Request::is('*/corporate-discount') || Request::is('*/corporate-discount/*') || Request::is('corporate-discount') || Request::is('corporate-discount/*') ? 'active' : '' }}">
                                    <a href="/corporate-discount"><i class="fe-chevrons-right"></i>Corporate
                                        Discount</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (has_group_access(['Services', 'Billing']))
                    <li
                        class=" {{ Request::is('*/service') || Request::is('*/service/*') || Request::is('service') || Request::is('service/*') || (Request::is('*/billing') || Request::is('*/billing/*') || Request::is('billing') || Request::is('billing/*')) ? 'active' : '' }}">
                        <a href="javascript: void(0);">
                            <i class="fe-grid"></i>
                            <span> Opd </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="nav-second-level {{ Request::is('*/service') || Request::is('*/service/*') || Request::is('service') || Request::is('service/*') || (Request::is('*/billing') || Request::is('*/billing/*') || Request::is('billing') || Request::is('billing/*')) ? 'collapse in' : '' }}"
                            aria-expanded="false">

                            @if (has_access('ServicesController@index'))
                                <li
                                    class="{{ Request::is('*/service') || Request::is('*/service/*') || Request::is('service') || Request::is('service/*') ? 'active' : '' }}">
                                    <a href="/service"><i class="fe-chevrons-right"></i>OPD Service</a>
                                </li>
                            @endif

                            @if (has_access('BillingController@index'))
                                <li
                                    class="{{ Request::is('*/billing') || Request::is('*/billing/*') || Request::is('billing') || Request::is('billing/*') ? 'active' : '' }}">
                                    <a href="/billing"><i class="fe-chevrons-right"></i> Billing</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                @if (has_group_access(['Patients', 'Doctor']))
                    <li
                        class=" {{ Request::is('*/patient') || Request::is('*/patient/*') || Request::is('patient') || Request::is('patient/*') || (Request::is('*/doctor') || Request::is('*/doctor/*') || Request::is('doctor') || Request::is('doctor/*')) ? 'active' : '' }}">
                        <a href="javascript: void(0);">
                            <i class="fe-grid"></i>
                            <span> Registration </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="nav-second-level {{ Request::is('*/patient') || Request::is('*/patient/*') || Request::is('patient') || Request::is('patient/*') || (Request::is('*/doctor') || Request::is('*/doctor/*') || Request::is('doctor') || Request::is('doctor/*')) ? 'collapse in' : '' }}"
                            aria-expanded="false">

                            @if (has_access('PatientsController@index'))
                                <li
                                    class="{{ Request::is('*/patient') || Request::is('*/patient/*') || Request::is('patient') || Request::is('patient/*') ? 'active' : '' }}">
                                    <a href="/patient"><i class="fe-chevrons-right"></i> Patient</a>
                                </li>
                            @endif

                            @if (has_access('DoctorController@index'))
                                <li
                                    class="{{ Request::is('*/doctor') || Request::is('*/doctor/*') || Request::is('doctor') || Request::is('doctor/*') ? 'active' : '' }}">
                                    <a href="/doctor"><i class="fe-chevrons-right"></i>Doctor</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif


                @if (has_group_access(['IpdBilling']))
                    <li
                        class=" {{ Request::is('*/ipd-billing') || Request::is('*/ipd-billing/*') || Request::is('ipd-billing') || Request::is('ipd-billing/*') ? 'active' : '' }}">
                        <a href="javascript: void(0);">
                            <i class="fe-grid"></i>
                            <span> Ipd </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="nav-second-level {{ Request::is('*/ipd-billing') || Request::is('*/ipd-billing/*') || Request::is('ipd-billing') || Request::is('ipd-billing/*') ? 'collapse in' : '' }}"
                            aria-expanded="false">

                            @if (has_access('IpdServicesController@index'))
                                <li
                                    class="{{ Request::is('*/ipd-service') || Request::is('*/ipd-service/*') || Request::is('ipd-service') || Request::is('ipd-service/*') ? 'active' : '' }}">
                                    <a href="/ipd-service"><i class="fe-chevrons-right"></i>IPD Service</a>
                                </li>
                            @endif

                            @if (has_access('IpdBillingController@index'))
                                <li
                                    class="{{ Request::is('*/ipd-billing') || Request::is('*/ipd-billing/*') || Request::is('ipd-billing') || Request::is('ipd-billing/*') ? 'active' : '' }}">
                                    <a href="/ipd-billing"><i class="fe-chevrons-right"></i> Billing</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                @if (has_group_access(['Category', 'Brand', 'Unit', 'Supplier', 'Product', 'StoreType', 'Store', 'Supplier', 'Inventory', 'ProcurementRequisition', 'ProcurementIssueNote', 'GoodsReceiveNote', 'InterDepartmentRequisition', 'GoodsIssueNote', 'IncidenceReport', 'InventoryUsage']))
                    <li class=" {{ Request::is('*/category') ||
                    Request::is('*/category/*') ||
                    Request::is('category') ||
                    Request::is('category/*') ||
                    (Request::is('*/brand') || Request::is('*/brand/*') || Request::is('brand') || Request::is('brand/*')) ||
                    (Request::is('*/unit') || Request::is('*/unit/*') || Request::is('unit') || Request::is('unit/*')) ||
                    (Request::is('*/product') || Request::is('*/product/*') || Request::is('product') || Request::is('product/*')) ||
                    (Request::is('*/storetype') || Request::is('*/storetype/*') || Request::is('storetype') || Request::is('storetype/*')) ||
                    (Request::is('*/store') || Request::is('*/store/*') || Request::is('store') || Request::is('store/*')) ||
                    (Request::is('*/supplier') || Request::is('*/supplier/*') || Request::is('supplier') || Request::is('supplier/*')) ||
                    (Request::is('*/inventory') || Request::is('*/inventory/*') || Request::is('inventory') || Request::is('inventory/*')) ||
                    (Request::is('*/procurement-requisition') || Request::is('*/procurement-requisition/*') || Request::is('procurement-requisition') || Request::is('procurement-requisition/*')) ||
                    (Request::is('*/procurement-issue-note') || Request::is('*/procurement-issue-note/*') || Request::is('procurement-issue-note') || Request::is('procurement-issue-note/*')) ||
                    (Request::is('*/goods-recieve-note') || Request::is('*/goods-recieve-note/*') || Request::is('goods-recieve-note') || Request::is('goods-recieve-note/*')) ||
                    (Request::is('*/inter-department-requisition') || Request::is('*/inter-department-requisition/*') || Request::is('inter-department-requisition') || Request::is('inter-department-requisition/*')) ||
                    (Request::is('*/goods-issue-note') || Request::is('*/goods-issue-note/*') || Request::is('goods-issue-note') || Request::is('goods-issue-note/*')) ||
                    (Request::is('*/incidence-report') || Request::is('*/incidence-report/*') || Request::is('incidence-report') || Request::is('incidence-report/*')) ||
                    (Request::is('*/inventory-usage') || Request::is('*/inventory-usage/*') || Request::is('inventory-usage') || Request::is('inventory-usage/*')) ||
                    (Request::is('*/trashed-prn-items') || Request::is('*/trashed-prn-items/*') || Request::is('trashed-prn-items') || Request::is('trashed-prn-items/*')) ||
                    (Request::is('*/onhold-prn-items') || Request::is('*/onhold-prn-items/*') || Request::is('onhold-prn-items') || Request::is('onhold-prn-items/*')) ||
                    (Request::is('*/cancelled-prn-items') || Request::is('*/cancelled-prn-items/*') || Request::is('cancelled-prn-items') || Request::is('cancelled-prn-items/*'))
                        ? 'active'
                        : '' }}">
                        <a href="javascript: void(0);">
                            <i class="fe-archive"></i>
                            <span> Inventory </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul class="nav-second-level {{ Request::is('*/category') ||
                        Request::is('*/category/*') ||
                        Request::is('category') ||
                        Request::is('category/*') ||
                        (Request::is('*/brand') || Request::is('*/brand/*') || Request::is('brand') || Request::is('brand/*')) ||
                        (Request::is('*/unit') || Request::is('*/unit/*') || Request::is('unit') || Request::is('unit/*')) ||
                        (Request::is('*/supplier') || Request::is('*/supplier/*') || Request::is('supplier') || Request::is('supplier/*')) ||
                        (Request::is('*/product') || Request::is('*/product/*') || Request::is('product') || Request::is('product/*')) ||
                        (Request::is('*/storetype') || Request::is('*/storetype/*') || Request::is('storetype') || Request::is('storetype/*')) ||
                        (Request::is('*/store') || Request::is('*/store/*') || Request::is('store') || Request::is('store/*')) ||
                        (Request::is('*/supplier') || Request::is('*/supplier/*') || Request::is('supplier') || Request::is('supplier/*')) ||
                        (Request::is('*/inventory') || Request::is('*/inventory/*') || Request::is('inventory') || Request::is('inventory/*')) ||
                        (Request::is('*/procurement-requisition') || Request::is('*/procurement-requisition/*') || Request::is('procurement-requisition') || Request::is('procurement-requisition/*')) ||
                        (Request::is('*/procurement-issue-note') || Request::is('*/procurement-issue-note/*') || Request::is('procurement-issue-note') || Request::is('procurement-issue-note/*')) ||
                        (Request::is('*/goods-recieve-note') || Request::is('*/goods-recieve-note/*') || Request::is('goods-recieve-note') || Request::is('goods-recieve-note/*')) ||
                        (Request::is('*/inter-department-requisition') || Request::is('*/inter-department-requisition/*') || Request::is('inter-department-requisition') || Request::is('inter-department-requisition/*')) ||
                        (Request::is('*/goods-issue-note') || Request::is('*/goods-issue-note/*') || Request::is('goods-issue-note') || Request::is('goods-issue-note/*')) ||
                        (Request::is('*/incidence-report') || Request::is('*/incidence-report/*') || Request::is('incidence-report') || Request::is('incidence-report/*')) ||
                        (Request::is('*/inventory-usage') || Request::is('*/inventory-usage/*') || Request::is('inventory-usage') || Request::is('inventory-usage/*')) ||
                        (Request::is('*/trashed-prn-items') || Request::is('*/trashed-prn-items/*') || Request::is('trashed-prn-items') || Request::is('trashed-prn-items/*')) ||
                        (Request::is('*/onhold-prn-items') || Request::is('*/onhold-prn-items/*') || Request::is('onhold-prn-items') || Request::is('onhold-prn-items/*')) ||
                        (Request::is('*/cancelled-prn-items') || Request::is('*/cancelled-prn-items/*') || Request::is('cancelled-prn-items') || Request::is('cancelled-prn-items/*'))
                            ? 'collapse in'
                            : '' }}" aria-expanded="false">

                            @if (has_access('CategoryController@index'))
                                <li
                                    class="{{ Request::is('*/category') || Request::is('*/category/*') || Request::is('category') || Request::is('category/*') ? 'active' : '' }}">
                                    <a href="/category"><i class="fe-chevrons-right"></i>Category</a>
                                </li>
                            @endif
                            @if (has_access('BrandController@index'))
                                <li
                                    class="{{ Request::is('*/brand') || Request::is('*/brand/*') || Request::is('brand') || Request::is('brand/*') ? 'active' : '' }}">
                                    <a href="/brand"><i class="fe-chevrons-right"></i>Brand</a>
                                </li>
                            @endif
                            @if (has_access('UnitController@index'))
                                <li
                                    class="{{ Request::is('*/unit') || Request::is('*/unit/*') || Request::is('unit') || Request::is('unit/*') ? 'active' : '' }}">
                                    <a href="/unit"><i class="fe-chevrons-right"></i>Unit</a>
                                </li>
                            @endif
                            @if (has_access('SupplierController@index'))
                                <li
                                    class="{{ Request::is('*/supplier') || Request::is('*/supplier/*') || Request::is('supplier') || Request::is('supplier/*') ? 'active' : '' }}">
                                    <a href="/supplier"><i class="fe-chevrons-right"></i>Supplier</a>
                                </li>
                            @endif
                            @if (has_access('ProductController@index'))
                                <li
                                    class="{{ Request::is('*/product') || Request::is('*/product/*') || Request::is('product') || Request::is('product/*') ? 'active' : '' }}">
                                    <a href="/product"><i class="fe-chevrons-right"></i>Product</a>
                                </li>
                            @endif
                            @if (has_access('StoreTypeController@index'))
                                <li
                                    class="{{ Request::is('*/storetype') || Request::is('*/storetype/*') || Request::is('storetype') || Request::is('storetype/*') ? 'active' : '' }}">
                                    <a href="/storetype"><i class="fe-chevrons-right"></i>StoreType</a>
                                </li>
                            @endif
                            @if (has_access('StoreController@index'))
                                <li
                                    class="{{ Request::is('*/store') || Request::is('*/store/*') || Request::is('store') || Request::is('store/*') ? 'active' : '' }}">
                                    <a href="/store"><i class="fe-chevrons-right"></i>Store</a>
                                </li>
                            @endif
                            @if (has_access('InventoryController@index'))
                                <li
                                    class="{{ Request::is('*/inventory') || Request::is('*/inventory/*') || Request::is('inventory') || Request::is('inventory/*') ? 'active' : '' }}">
                                    <a href="/inventory"><i class="fe-chevrons-right"></i>Inventory</a>
                                </li>
                            @endif
                            @if (has_access('ProcurementRequisitionController@index'))
                                <li
                                    class="{{ Request::is('*/procurement-requisition') || Request::is('*/procurement-requisition/*') || Request::is('procurement-requisition') || Request::is('procurement-requisition/*') ? 'active' : '' }}">
                                    <a href="/procurement-requisition"><i class="fe-chevrons-right"></i>Procurement
                                        Requisition</a>
                                </li>
                            @endif
                            @if (has_access('ProcurementRequisitionController@trashedPrnItems'))
                                <li
                                    class="{{ Request::is('*/trashed-prn-items') || Request::is('*/trashed-prn-items/*') || Request::is('trashed-prn-items') || Request::is('trashed-prn-items/*') ? 'active' : '' }}">
                                    <a href="/trashed-prn-items"><i class="fe-chevrons-right"></i>Trashed PRN List</a>
                                </li>
                            @endif
                            @if (has_access('ProcurementRequisitionController@onHoldPrnItems'))
                                <li
                                    class="{{ Request::is('*/onhold-prn-items') || Request::is('*/onhold-prn-items/*') || Request::is('onhold-prn-items') || Request::is('onhold-prn-items/*') ? 'active' : '' }}">
                                    <a href="/onhold-prn-items"><i class="fe-chevrons-right"></i>On Hold PRN List</a>
                                </li>
                            @endif
                            @if (has_access('ProcurementRequisitionController@cancelledPrnItems'))
                                <li
                                    class="{{ Request::is('*/cancelled-prn-items') || Request::is('*/cancelled-prn-items/*') || Request::is('cancelled-prn-items') || Request::is('cancelled-prn-items/*') ? 'active' : '' }}">
                                    <a href="/cancelled-prn-items"><i class="fe-chevrons-right"></i>Cancelled PRN
                                        List</a>
                                </li>
                            @endif
                            @if (has_access('ProcurementIssueNoteController@index'))
                                <li
                                    class="{{ Request::is('*/procurement-issue-note') || Request::is('*/procurement-issue-note/*') || Request::is('procurement-issue-note') || Request::is('procurement-issue-note/*') ? 'active' : '' }}">
                                    <a href="/procurement-issue-note"><i class="fe-chevrons-right"></i>Procurement Issue
                                        Note</a>
                                </li>
                            @endif
                            @if (has_access('GoodsReceiveNoteController@index'))
                                <li
                                    class="{{ Request::is('*/goods-recieve-note') || Request::is('*/goods-recieve-note/*') || Request::is('goods-recieve-note') || Request::is('goods-recieve-note/*') ? 'active' : '' }}">
                                    <a href="/goods-recieve-note"><i class="fe-chevrons-right"></i>Goods Receive
                                        Note</a>
                                </li>
                            @endif
                            @if (has_access('InterDepartmentRequisitionController@index'))
                                <li
                                    class="{{ Request::is('*/inter-department-requisition') || Request::is('*/inter-department-requisition/*') || Request::is('inter-department-requisition') || Request::is('inter-department-requisition/*') ? 'active' : '' }}">
                                    <a href="/inter-department-requisition"><i
                                            class="fe-chevrons-right"></i>Requisition</a>
                                </li>
                            @endif
                            @if (has_access('GoodsIssueNoteController@index'))
                                <li
                                    class="{{ Request::is('*/goods-issue-note') || Request::is('*/goods-issue-note/*') || Request::is('goods-issue-note') || Request::is('goods-issue-note/*') ? 'active' : '' }}">
                                    <a href="/goods-issue-note"><i class="fe-chevrons-right"></i>Goods Issue Note</a>
                                </li>
                            @endif
                            @if (has_access('IncidenceReportController@index'))
                                <li
                                    class="{{ Request::is('*/incidence-report') || Request::is('*/incidence-report/*') || Request::is('incidence-report') || Request::is('incidence-report/*') ? 'active' : '' }}">
                                    <a href="/incidence-report"><i class="fe-chevrons-right"></i>Incidence Report</a>
                                </li>
                            @endif
                            @if (has_access('InventoryUsageController@index'))
                                <li
                                    class="{{ Request::is('*/inventory-usage') || Request::is('*/inventory-usage/*') || Request::is('inventory-usage') || Request::is('inventory-usage/*') ? 'active' : '' }}">
                                    <a href="/inventory-usage"><i class="fe-chevrons-right"></i>Inventory Usage</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
    <!-- Sidebar -left -->

</div>
<!-- Left Sidebar End -->
