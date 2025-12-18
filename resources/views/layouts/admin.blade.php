<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    @stack('styles')
</head>
<body>
    <!-- Wrapper -->
    <div class="hk-wrapper" data-layout="vertical" data-layout-style="default" data-menu="light" data-footer="simple">
        
        <!-- Top Navbar -->
        @include('partials.navbar-admin')
        
        <!-- Vertical Nav / Sidebar -->
        @include('partials.sidebar-admin')
        <div id="hk_menu_backdrop" class="hk-menu-backdrop"></div>

        <!-- Main Content -->
        <div class="hk-pg-wrapper">
            <div class="container-xxl">
                <!-- Page Header -->
                <div class="hk-pg-header pt-7">
                    <div class="d-flex">
                        <div class="d-flex flex-wrap justify-content-between flex-1">
                            <div class="mb-lg-0 mb-2 me-8">
                                <h1 class="pg-title">@yield('page-title', 'Dashboard')</h1>
                                <p>@yield('page-subtitle', 'Kelola sistem event Anda')</p>
                            </div>
                            <div class="pg-header-action-wrap">
                                @yield('page-action')
                            </div>
                        </div>
                    </div>
                    @yield('page-tabs')
                </div>
                <!-- /Page Header -->

                <!-- Page Body -->
                <div class="hk-pg-body">
                    @yield('content')
                </div>
                <!-- /Page Body -->
            </div>

            <!-- Page Footer -->
            @include('partials.footer')
        </div>
        <!-- /Main Content -->
    </div>
    <!-- /Wrapper -->

    @include('partials.script')
    @stack('scripts')
</body>
</html>