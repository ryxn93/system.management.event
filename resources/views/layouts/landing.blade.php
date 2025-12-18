{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jampack - Admin CRM Dashboard')</title>
    <meta name="description" content="A modern CRM Dashboard Template"/>
    
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Daterangepicker CSS -->
    <link href="{{ asset('vendors/daterangepicker/daterangepicker.css') }}" rel="stylesheet" type="text/css" />
    
    <!-- Data Table CSS -->
    <link href="{{ asset('vendors/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('vendors/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    
    <!-- Main CSS -->
    <link href="{{ asset('dist/css/style.css') }}" rel="stylesheet" type="text/css">
    
    @stack('styles')
</head>
<body>
    <div class="hk-wrapper" data-layout="vertical" data-layout-style="default" data-menu="light" data-footer="simple">
        
        @include('layouts.navbar')
        
        @include('layouts.sidebar')
        
        <div class="hk-pg-wrapper">
            <div class="container-xxl">
                @yield('content')
            </div>
            
            @include('layouts.footer')
        </div>
    </div>
    
    <!-- jQuery -->
    <script src="{{ asset('vendors/jquery/dist/jquery.min.js') }}"></script>
    
    <!-- Bootstrap Core JS -->
    <script src="{{ asset('vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- FeatherIcons JS -->
    <script src="{{ asset('dist/js/feather.min.js') }}"></script>
    
    <!-- Fancy Dropdown JS -->
    <script src="{{ asset('dist/js/dropdown-bootstrap-extended.js') }}"></script>
    
    <!-- Simplebar JS -->
    <script src="{{ asset('vendors/simplebar/dist/simplebar.min.js') }}"></script>
    
    <!-- Data Table JS -->
    <script src="{{ asset('vendors/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables.net-select/js/dataTables.select.min.js') }}"></script>
    
    <!-- Daterangepicker JS -->
    <script src="{{ asset('vendors/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('vendors/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('dist/js/daterangepicker-data.js') }}"></script>
    
    <!-- Amcharts Maps JS -->
    <script src="{{ asset('vendors/@amcharts/amcharts4/core.js') }}"></script>
    <script src="{{ asset('vendors/@amcharts/amcharts4/maps.js') }}"></script>
    <script src="{{ asset('vendors/@amcharts/amcharts4-geodata/worldLow.js') }}"></script>
    <script src="{{ asset('vendors/@amcharts/amcharts4-geodata/worldHigh.js') }}"></script>
    <script src="{{ asset('vendors/@amcharts/amcharts4/themes/animated.js') }}"></script>
    
    <!-- Apex JS -->
    <script src="{{ asset('vendors/apexcharts/dist/apexcharts.min.js') }}"></script>
    
    <!-- Init JS -->
    <script src="{{ asset('dist/js/init.js') }}"></script>
    <script src="{{ asset('dist/js/chips-init.js') }}"></script>
    <script src="{{ asset('dist/js/dashboard-data.js') }}"></script>
    
    @stack('scripts')
</body>
</html>