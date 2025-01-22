<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="shortcut icon" href="{{ url('assets/images/favicon.ico') }}" />
        <link
            href="{{ url('assets/css/bootstrap.min.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link href="{{ url('assets/css/icons.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ url('assets/css/style.css') }}" rel="stylesheet" type="text/css" />
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    </head>
    <body class="">
        {{ $slot }}
            



                <!-- jQuery  -->
        <script src="{ url('assets/js/jquery.min.js') }}"></script>
        <script src="{ url('assets/js/popper.min.js') }}"></script>
        <script src="{ url('assets/js/bootstrap.min.js') }}"></script>
        <script src="{ url('assets/js/modernizr.min.js') }}"></script>
        <script src="{ url('assets/js/detect.js') }}"></script>
        <script src="{ url('assets/js/fastclick.js') }}"></script>
        <script src="{ url('assets/js/jquery.blockUI.js') }}"></script>
        <script src="{ url('assets/js/waves.js') }}"></script>
        <script src="{ url('assets/js/jquery.nicescroll.js') }}"></script>
        <!-- App js -->
        <script src="{ url('assets/js/app.js') }}"></script>
    </body>
</html>
