<!-- Topbar Start -->
<div class="navbar-custom">
    <ul class="list-unstyled topnav-menu float-right mb-0">

        <!-- <li class="d-none d-sm-block">
            <form class="app-search">
                <div class="app-search-box">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search...">
                        <div class="input-group-append">
                            <button class="btn" type="submit">
                                <i class="fe-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </li> -->

        @guest
            {{ __('Please Log In') }}
        @else
        <li class="dropdown notification-list">
            <a class="nav-link dropdown-toggle waves-effect" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <i class="fe-bell noti-icon"></i>
                @if(auth()->user()->unreadNotifications->count())
                    <span class="badge badge-danger rounded-circle noti-icon-badge">
                        {{ auth()->user()->unreadNotifications->count() ? auth()->user()->unreadNotifications->count() : 0 }}
                    </span>
                @endif
            </a>
            <div class="dropdown-menu dropdown-menu-right dropdown-lg">

                <!-- item-->
                <div class="dropdown-item noti-title">
                    <h5 class="m-0">
                        <span class="float-right">
{{--                            <a href="" class="text-blue font-weight-bold">--}}
{{--                                <small>Mark All As Read</small>--}}
{{--                            </a>--}}
                        </span>Notification
                    </h5>
                </div>

                <div class="slimscroll noti-scroll">
                    @if(auth()->user()->unreadNotifications->count()>0)
                        @foreach(auth()->user()->unreadNotifications as $notification)
                            <!-- item-->
                            @php
                                $nid = $notification->data['id']??0;
                                $notification_id = $notification->id??0;
                            @endphp
                            <a href="/onhold-prn-items?id={{ $nid }}&notification_id={{$notification_id}}" onclick="viewPrnItem({{$nid}})" class="dropdown-item notify-item active">
                                <div class="notify-icon mr-3">
                                    <span class="bg-dark rounded-circle font-weight-bold p-1">{{ $notification->data['type'] }}</span>
                                </div>
                                <p class="notify-details">{{ $notification->data['title'] }}</p>
                                <p class="text-muted mb-0 user-msg">
                                    <small>{{ $notification->data['msg'] }}</small>
                                </p>
                            </a>
                        @endforeach
                    @else
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item active">
                            <strong>No New Notifications Found</strong>
                        </a>
                    @endif

                    @if(auth()->user()->readNotifications->count()>0)
                        @foreach(auth()->user()->readNotifications as $notification)
                            <!-- item-->
                            @php
                                $nid = $notification->data['id']??0;
                                $notification_id = $notification->id??0;
                            @endphp
                                <a href="/{{$notification->data['url']}}?id={{ $nid }}&notification_id={{$notification_id}}"
                                    class="dropdown-item notify-item active">
                                    <div class="notify-icon mr-3">
                                        <span class="bg-soft-dark rounded-circle font-weight-bold p-1">{{ strtoupper($notification->data['type']) }}</span>
                                    </div>
                                    <p class="notify-details">{{ $notification->data['title'] }} {{$notification->data['url']}}</p>
                                    <p class="text-muted mb-0 user-msg">
                                        <small>{{ $notification->data['msg'] }}</small>
                                    </p>
                                </a>
                        @endforeach
                    @else
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item active">
                            <strong>No Old Notifications Found</strong>
                        </a>
                    @endif

                </div>

                <!-- All-->
{{--                <a href="{{ route('markAsRead') }}" class="dropdown-item text-center text-blue font-weight-bold notify-item notify-all">--}}
{{--                    <strong>Mark All As Read</strong>--}}
{{--                    <i class="fi-arrow-right"></i>--}}
{{--                </a>--}}

            </div>
        </li>
        <li class="dropdown notification-list">
            <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <img src="{{ url('/') }}/{{ Auth::user()->profile_image??'images/user.png' }}" alt="user-image" class="rounded-circle">
                <span class="pro-user-name ml-1">
                    {{ Auth::user()->full_name }} <i class="mdi mdi-chevron-down"></i>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                <!-- item-->
                <div class="dropdown-header noti-title">
                    <h6 class="text-overflow m-0">Welcome !</h6>
                </div>

                <!-- item-->
                <a href="/user-profile" class="dropdown-item notify-item">
                    <i class="fe-user"></i>
                    <span>View Profile</span>
                </a>

                <!-- item-->
                <a href="/change-password" class="dropdown-item notify-item">
                    <i class="fe-edit"></i>
                    <span>Change Password</span>
                </a>

                <div class="dropdown-divider"></div>

                <!-- item-->
                <a class="dropdown-item notify-item" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fe-log-out"></i>
                    <span>{{ __('Logout') }}</span>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

            </div>
        </li>
        @endguest
{{--        <li class="dropdown notification-list">--}}
{{--            <a href="javascript:void(0);" class="nav-link right-bar-toggle waves-effect waves-light">--}}
{{--                <i class="fe-settings noti-icon"></i>--}}
{{--            </a>--}}
{{--        </li>--}}


    </ul>

    <!-- LOGO -->
    <div class="logo-box bg-light" style="border: 5px solid aquamarine; border-radius: 8px;">
        <a href="/" class="logo text-center" style="line-height: 55px;">
            <span class="logo-lg">
                <img src="{{ URL::asset('assets/images/analyticalj.png')}}" alt="HOSPIFORT" style="height: 45px;margin-right: 9%;">
                <img src="{{ URL::asset('assets/images/hospital-logo.png')}}" alt="HOSPIFORT" style="height: 45px;">
                <!-- <span class="logo-lg-text-light">UBold</span> -->
            </span>
            <span class="logo-sm">
                <!-- <span class="logo-sm-text-dark">U</span> -->
                <img src="{{ URL::asset('assets/images/analyticalj.png')}}" alt="" style="height: 45px;">
            </span>
        </a>
    </div>

    <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
        <li>
            <button class="button-menu-mobile waves-effect waves-light">
                <i class="fe-menu"></i>
            </button>
        </li>

{{--        <li class="dropdown d-none d-lg-block">--}}
{{--            <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">--}}
{{--                Create New--}}
{{--                <i class="mdi mdi-chevron-down"></i> --}}
{{--            </a>--}}
{{--            <div class="dropdown-menu">--}}
{{--                <!-- item-->--}}
{{--                <a href="javascript:void(0);" class="dropdown-item">--}}
{{--                    <i class="fe-briefcase mr-1"></i>--}}
{{--                    <span>New Projects</span>--}}
{{--                </a>--}}

{{--                <!-- item-->--}}
{{--                <a href="javascript:void(0);" class="dropdown-item">--}}
{{--                    <i class="fe-user mr-1"></i>--}}
{{--                    <span>Create Users</span>--}}
{{--                </a>--}}

{{--                <!-- item-->--}}
{{--                <a href="javascript:void(0);" class="dropdown-item">--}}
{{--                    <i class="fe-bar-chart-line- mr-1"></i>--}}
{{--                    <span>Revenue Report</span>--}}
{{--                </a>--}}

{{--                <!-- item-->--}}
{{--                <a href="javascript:void(0);" class="dropdown-item">--}}
{{--                    <i class="fe-settings mr-1"></i>--}}
{{--                    <span>Settings</span>--}}
{{--                </a>--}}

{{--                <div class="dropdown-divider"></div>--}}

{{--                <!-- item-->--}}
{{--                <a href="javascript:void(0);" class="dropdown-item">--}}
{{--                    <i class="fe-headphones mr-1"></i>--}}
{{--                    <span>Help & Support</span>--}}
{{--                </a>--}}

{{--            </div>--}}
{{--        </li>--}}

{{--        <li class="dropdown dropdown-mega d-none d-lg-block">--}}
{{--            <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">--}}
{{--                Mega Menu--}}
{{--                <i class="mdi mdi-chevron-down"></i> --}}
{{--            </a>--}}
{{--            <div class="dropdown-menu dropdown-megamenu">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-sm-8">--}}
{{--                        --}}
{{--                        <div class="row">--}}
{{--                            <div class="col-md-4">--}}
{{--                                <h5 class="text-dark mt-0">UI Components</h5>--}}
{{--                                <ul class="list-unstyled megamenu-list">--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Widgets</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Nestable List</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Range Sliders</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Masonry Items</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Sweet Alerts</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Treeview Page</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Tour Page</a>--}}
{{--                                    </li>--}}
{{--                                </ul>--}}
{{--                            </div>--}}

{{--                            <div class="col-md-4">--}}
{{--                                <h5 class="text-dark mt-0">Applications</h5>--}}
{{--                                <ul class="list-unstyled megamenu-list">--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">eCommerce Pages</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">CRM Pages</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Email</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Calendar</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Team Contacts</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Task Board</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Email Templates</a>--}}
{{--                                    </li>--}}
{{--                                </ul>--}}
{{--                            </div>--}}

{{--                            <div class="col-md-4">--}}
{{--                                <h5 class="text-dark mt-0">Extra Pages</h5>--}}
{{--                                <ul class="list-unstyled megamenu-list">--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Left Sidebar with User</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Menu Collapsed</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Small Left Sidebar</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">New Header Style</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Search Result</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Gallery Pages</a>--}}
{{--                                    </li>--}}
{{--                                    <li>--}}
{{--                                        <a href="javascript:void(0);">Maintenance & Coming Soon</a>--}}
{{--                                    </li>--}}
{{--                                </ul>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="col-sm-4">--}}
{{--                        <div class="text-center mt-3">--}}
{{--                            <h3 class="text-dark">Special Discount Sale!</h3>--}}
{{--                            <h4>Save up to 70% off.</h4>--}}
{{--                            <button class="btn btn-primary btn-rounded mt-3">Download Now</button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}
{{--        </li>--}}
    </ul>
</div>
<!-- end Topbar -->
