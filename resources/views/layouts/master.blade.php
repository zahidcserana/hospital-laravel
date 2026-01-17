<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>{{ env('CLIENT_NAME') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ URL::asset('assets/images/favicon.png')}}">
        @include('layouts.head')

        <style type="text/css">
            body {
                color: #2c3e50 !important;
                font-size: 1rem;
                font-weight: 600;
                line-height: 1.5;
                background-color: #FFFFFF;
            }

            .footer a {
                color: #2c3e50 !important;
                font-weight: bold !important;
            }

            .footer a:hover {
                color: aquamarine !important;
                font-weight: bold !important;
            }

            .breadcrumb-item > a {
                color: #2c3e50 !important;
            }

            .breadcrumb-item + .breadcrumb-item::before {
                color: #6c757d;
            }

            .navbar-custom{
                background-color: aquamarine !important;
            }

            .breadcrumb-item.active {
                color: #2c3e50 !important;
            }

            .card-header .row h4{
                color: #2c3e50 !important;
            }

            .btn-primary {
                color: white;
                background-color: darkslategray !important;
                border-color: darkslategray !important;
                font-weight: bold !important;
            }

            .navbar-custom .topnav-menu .nav-link {
                color: #2c3e50 !important;
                font-weight: bold !important;
            }

            .navbar-custom .button-menu-mobile{
                color: #2c3e50 !important;
                font-weight: bold !important;
            }

            .navbar-custom .button-menu-mobile .fe-menu{
                border: 2px solid #2c3e50 !important;
                border-radius: 4px !important;
                padding: 10px !important;
            }

            .bg-primary {
                background-color: aquamarine !important;
            }

            #sidebar-menu > ul > li > a.active{
                background-color: aquamarine !important;
                color: #2c3e50 !important;
            }

            #sidebar-menu > ul > li.active > a{
                background-color: aquamarine !important;
                color: #2c3e50 !important;
            }

            #sidebar-menu > ul > li > a:hover{
                background-color: aquamarine !important;
                color: #2c3e50 !important;
            }

            .nav-second-level li a:hover, .nav-thrid-level li a:hover{
                background-color: aquamarine !important;
                color: #2c3e50 !important;
            }

            .nav-second-level li a.active, .nav-thrid-level li a.active{
                background-color: aquamarine !important;
                color: #2c3e50 !important;
            }

            .nav-second-level li.active a, .nav-thrid-level li.active a{
                background-color: aquamarine !important;
                color: #2c3e50 !important;
            }

            #sidebar-menu > ul > li > a {
                color: #2c3e50 !important;
                font-weight: bold;
            }
            .nav-second-level li a, .nav-thrid-level li a {
                color: #2c3e50 !important;
                font-weight: 600;
            }
            .nav-second-level li a i, .nav-thrid-level li a i{
                display: inline-block;
                line-height: 1.0625rem;
                margin: 0 10px 0 3px;
                text-align: center;
                vertical-align: middle;
                width: 20px;
            }

            #sidebar-menu > ul > li > ul {
                padding-left: 0px !important;
            }
        </style>

    </head>

    <body>

          <!-- Begin page -->
          <div id="wrapper">
      @include('layouts.topbar')
      @include('layouts.sidebar')
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
      @yield('content')
      @include('layouts.right-sidebar')
                </div> <!-- content -->
    @include('layouts.footer')
            </div>
            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->
      <script type="text/javascript">
          setTimeout(function(){
              $('.alert').alert('close');
          }, 3000);

          // href="/onhold-prn-items?id="
          function viewPrnItem(itemId) {

          }
      </script>
    @include('layouts.footer-script')
    </body>
</html>
