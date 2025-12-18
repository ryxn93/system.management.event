@php
    $user = auth()->user();
@endphp

<nav class="hk-navbar navbar navbar-expand-xl navbar-light fixed-top">
    <div class="container-fluid">
        <!-- Start Nav -->
        <div class="nav-start-wrap">
            <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle d-xl-none">
                <span class="icon"><span class="feather-icon"><i data-feather="align-left"></i></span></span>
            </button>
            
            <!-- Search -->
            <form class="dropdown navbar-search" action="{{ route('admin.search') }}" method="GET">
                <div class="dropdown-toggle no-caret" data-bs-toggle="dropdown" data-dropdown-animation data-bs-auto-close="outside">
                    <a href="#" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover d-xl-none">
                        <span class="icon"><span class="feather-icon"><i data-feather="search"></i></span></span>
                    </a>
                    <div class="input-group d-xl-flex d-none">
                        <span class="input-affix-wrapper input-search affix-border">
                            <input type="text" name="q" class="form-control bg-transparent"
                                   placeholder="Cari event, peserta..." aria-label="Search">
                            <span class="input-suffix">
                                <span>/</span>
                                <span class="btn-input-clear">
                                    <i class="bi bi-x-circle-fill"></i>
                                </span>
                            </span>
                        </span>
                    </div>
                </div>
            </form>
        </div>

        <!-- End Nav -->
        <div class="nav-end-wrap">
            <ul class="navbar-nav flex-row">

                <!-- Notifications -->
                <li class="nav-item">
                    <div class="dropdown dropdown-notifications">
                        <a href="#" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover dropdown-toggle no-caret"
                           data-bs-toggle="dropdown" data-dropdown-animation role="button">
                            <span class="icon">
                                <span class="position-relative">
                                    <span class="feather-icon"><i data-feather="bell"></i></span>

                                    @if($user && $user->unreadNotifications->count() > 0)
                                        <span class="badge badge-success badge-indicator position-top-end-overflow-1"></span>
                                    @endif
                                </span>
                            </span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end p-0">
                            <h6 class="dropdown-header px-4 fs-6">Notifikasi</h6>

                            <div data-simplebar class="dropdown-body p-2">
                                @forelse(($user?->unreadNotifications?->take(5) ?? collect()) as $notification)
                                    <a href="{{ $notification->data['url'] ?? '#' }}" class="dropdown-item">
                                        <div class="media">
                                            <div class="media-head">
                                                <div class="avatar avatar-icon avatar-sm avatar-primary avatar-rounded">
                                                    <span class="initial-wrap">
                                                        <span class="feather-icon"><i data-feather="bell"></i></span>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="media-body">
                                                <div class="notifications-text">
                                                    {{ $notification->data['message'] ?? '-' }}
                                                </div>
                                                <div class="notifications-time">
                                                    {{ $notification->created_at?->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="dropdown-item text-center text-muted">
                                        Tidak ada notifikasi
                                    </div>
                                @endforelse
                            </div>

                            <div class="dropdown-footer">
                                <a href="#"><u>Lihat semua notifikasi</u></a>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- User Profile -->
                <li class="nav-item">
                    <div class="dropdown ps-2">
                        <a class="dropdown-toggle no-caret" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="avatar avatar-rounded avatar-xs">
                                <img src="{{ $user->avatar ?? asset('dist/img/avatar12.jpg') }}"
                                     alt="user" class="avatar-img">
                            </div>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="p-2">
                                <div class="media">
                                    <div class="media-head me-2">
                                        <div class="avatar avatar-primary avatar-sm avatar-rounded">
                                            <span class="initial-wrap">
                                                {{ $user ? strtoupper(substr($user->name, 0, 2)) : 'AD' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="media-body">
                                        <div class="fw-medium">
                                            {{ $user->name ?? 'Admin' }}
                                        </div>
                                        <div class="fs-7">
                                            {{ $user->email ?? '-' }}
                                        </div>

                                        @if($user)
                                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-link p-0 fs-8 link-secondary">
                                                    <u>Keluar</u>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">
                                Profil
                            </a>
                            <a class="dropdown-item" href="#">
                                <span class="dropdown-icon feather-icon">
                                    <i data-feather="settings"></i>
                                </span>
                                <span>Pengaturan</span>
                            </a>
                        </div>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</nav>
