<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Account CD') }}</title>

        <link rel="shortcut icon" href="{{ url('assets/images/favicon.ico') }}" />
        <!-- jvectormap -->
        <link
            href="{{ url('assets/plugins/jvectormap/jquery-jvectormap-2.0.2.css') }}"
            rel="stylesheet"
        />
        <link
            href="{{ url('assets/plugins/fullcalendar/vanillaCalendar.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ url('assets/plugins/magnific-popup/magnific-popup.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ url('assets/plugins/select2/select2.min.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link href="{{ url('assets/plugins/morris/morris.css') }}" rel="stylesheet" />
        <link
            href="{{ url('assets/css/bootstrap.min.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ url('assets/plugins/sweet-alert2/sweetalert2.min.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link href="{{ url('assets/css/icons.css') }}" rel="stylesheet" type="text/css" />
        <!-- @yield('style') -->
        <link href="{{ url('assets/css/style.css') }}" rel="stylesheet" type="text/css" />
        <!-- Scripts -->
        {{ $style ?? '' }}
        
    </head>
    <body class="fixed-left">
        <!-- Loader -->
        <div id="preloader">
            <div id="status"><div class="spinner"></div></div>
        </div>
        <!-- Begin page -->
        <div id="wrapper">
            @include('admin.layouts.sidebar')

            <div class="content-page">
                <!-- Start content -->
                <div class="content">
            @include('admin.layouts.navigation')

            <div class="page-content-wrapper">

            
                {{ $slot }}
                </div>
                    <!-- Page content Wrapper -->
                </div>
          
            @include ('admin.layouts.footer')

           
            </div>
            <!-- End Right content here -->
        </div>
        </div>
    </body>



    <script src="{{ url('assets/js/jquery.min.js') }}"></script>
        <script src="{{ url('assets/js/popper.min.js') }}"></script>
        <script src="{{ url('assets/js/bootstrap.min.js') }}"></script>
        <script src="{{ url('assets/js/modernizr.min.js') }}"></script>
        <script src="{{ url('assets/js/detect.js') }}"></script>
        <script src="{{ url('assets/js/fastclick.js') }}"></script>
        <script src="{{ url('assets/js/jquery.blockUI.js') }}"></script>
        <script src="{{ url('assets/js/waves.js') }}"></script>
        <script src="{{ url('assets/js/jquery.nicescroll.js') }}"></script>
        <script src="{{ url('assets/plugins/jvectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>
        <script src="{{ url('assets/plugins/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
        <script src="{{ url('assets/plugins/skycons/skycons.min.js') }}"></script>
        <script src="{{ url('assets/plugins/fullcalendar/vanillaCalendar.js') }}"></script>
        <script src="{{ url('assets/plugins/raphael/raphael-min.js') }}"></script>
        <script src="{{ url('assets/plugins/morris/morris.min.js') }}"></script>
        <script src="{{ url('assets/pages/dashborad.js') }}"></script>
        <script src="{{ url('assets/plugins/magnific-popup/jquery.magnific-popup.min.js ') }}"></script>
        <script src="{{ url('assets/pages/lightbox.js ') }}"></script>
          <!-- Sweet-Alert  -->
          <script src="{{ url('assets/plugins/sweet-alert2/sweetalert2.min.js') }}"></script>
        <script src="{{ url('assets/pages/sweet-alert.init.js') }}"></script>
        <!-- App js -->
        <script
            src="{{ url('assets/plugins/select2/select2.min.js') }}"
            type="text/javascript"
        ></script>
        {{ $scripts ?? '' }}
        <script src="{{ url('assets/js/app.js') }}"></script>
</html>
