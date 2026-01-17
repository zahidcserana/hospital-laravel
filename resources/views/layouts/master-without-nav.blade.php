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
        <link rel="shortcut icon" href="/assets/images/favicon.png">

        @include('layouts.head')
        <style type="text/css">
            body {
                color: #2c3e50 !important;
                font-size: 1rem;
                font-weight: 600;
                line-height: 1.5;
                background-color: #FFFFFF;
            }

            body.authentication-bg-pattern {
                background-color: #99CC64 !important;
            }

            .footer a {
                color: #2c3e50 !important;
                font-weight: bold !important;
            }

            .breadcrumb-item > a {
                color: #2c3e50 !important;
            }

            .breadcrumb-item + .breadcrumb-item::before {
                color: #6c757d;
            }

            .navbar-custom{
                background-color: #99CC64 !important;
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

            .bg-primary {
                background-color: burlywood !important;
            }
        </style>
  </head>

@yield('body')

@yield('content')

@include('layouts.footer-script')
    </body>
</html>
