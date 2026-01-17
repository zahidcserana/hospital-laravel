<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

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
            <style type="text/css" media="print">
                @page
                {
                    size: auto;   /* auto is the current printer page size */
                    margin: 0mm 5mm;  /* this affects the margin in the printer settings */
                }

                body
                {
                    margin: 0px 30px;  /* the margin on the content before printing */
                }
            </style>
        @show
</head>

{{-- <body  onload="window.print();"> --}}
<body>
    <div id="app">
        <main>
            @yield('content')
        </main>
    </div>

    @yield('script')
</body>

</html>
