<nav class="hk-navbar navbar navbar-expand-xl navbar-light fixed-top">
    <div class="container-fluid">
        <!-- Start Nav -->
        <div class="nav-start-wrap">
            <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle d-xl-none">
                <span class="icon"><span class="feather-icon"><i data-feather="align-left"></i></span></span>
            </button>
            
            <!-- Search -->
            <form class="dropdown navbar-search" action="{{ route('user.event.search') }}" method="GET">
                <div class="dropdown-toggle no-caret" data-bs-toggle="dropdown" data-dropdown-animation data-bs-auto-close="outside">
                    <a href="#" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover d-xl-none">
                        <span class="icon"><span class="feather-icon"><i data-feather="search"></i></span></span>
                    </a>
                    <div class="input-group d-xl-flex d-none">
                        <span class="input-affix-wrapper input-search affix-border">
                            <input type="text" name="q" class="form-control bg-transparent" placeholder="Cari event..." aria-label="Search">
                            <span class="input-suffix">
                                <span>/</span>
                                <span class="btn-input-clear"><i class="bi bi-x-circle-fill"></i></span>
                            </span>
                        </span>
                    </div>
                </div>
            </form>
        </div>

        <!-- End Nav -->
        <div class="nav-end-wrap">
            <ul class="navbar-nav flex-row">
                <!-- Tiket Saya -->
                <li class="nav-item">
                    <a href="{{ route('user.tiket.index') }}" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover" title="Tiket Saya">
                        <span class="icon">
                            <span class="position-relative">
                                <span class="feather-icon"><i data-feather="bookmark"></i></span>
                                @if(auth()->user()->active_tickets_count > 0)
                                <span class="badge badge-sm badge-soft-primary badge-pill position-top-end-overflow-1">
                                    {{ auth()->user()->active_tickets_count }}
                                </span>
                                @endif
                            </span>
                        </span>
                    </a>
                </li>

                <!-- Notifications -->
                <li class="nav-item">
                    <div class="dropdown dropdown-notifications">
                        <a href="#" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover dropdown-toggle no-caret" 
                           data-bs-toggle="dropdown" data-dropdown-animation role="button">
                            <span class="icon">
                                <span class="position-relative">
                                    <span class="feather-icon"><i data-feather="bell"></i></span>
                                    @if(auth()->user()->unreadNotifications->count() > 0)
                                    <span class="badge badge-success badge-indicator position-top-end-overflow-1"></span>
                                    @endif
                                </span>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end p-0">
                            <h6 class="dropdown-header px-4 fs-6">Notifikasi</h6>
                            <div data-simplebar class="dropdown-body p-2">
                                @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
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
                                            <div class="notifications-text">{{ $notification->data['message'] }}</div>
                                            <div class="notifications-time">{{ $notification->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </a>
                                @empty
                                <div class="dropdown-item text-center">Tidak ada notifikasi</div>
                                @endforelse
                            </div>
                            <div class="dropdown-footer">
                                <a href="{{ route('user.notifications') }}"><u>Lihat semua notifikasi</u></a>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- User Profile -->
                <li class="nav-item">
                    <div class="dropdown ps-2">
                        <a class="dropdown-toggle no-caret" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="avatar avatar-rounded avatar-xs">
                                <img src="{{ auth()->user()->avatar ?? asset('dist/img/avatar12.jpg') }}" alt="user" class="avatar-img">
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="p-2">
                                <div class="media">
                                    <div class="media-head me-2">
                                        <div class="avatar avatar-primary avatar-sm avatar-rounded">
                                            <span class="initial-wrap">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                                        </div>
                                    </div>
                                    <div class="media-body">
                                        <div class="fw-medium">{{ auth()->user()->name }}</div>
                                        <div class="fs-7">{{ auth()->user()->email }}</div>
                                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-link p-0 fs-8 link-secondary">
                                                <u>Keluar</u>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('user.dashboard') }}">
                                <span class="dropdown-icon feather-icon"><i data-feather="home"></i></span>
                                <span>Dashboard</span>
                            </a>
                            <a class="dropdown-item" href="{{ route('user.profil.index') }}">
                                <span class="dropdown-icon feather-icon"><i data-feather="user"></i></span>
                                <span>Profil Saya</span>
                            </a>
                            <a class="dropdown-item" href="{{ route('user.event-saya.index') }}">
                                <span class="dropdown-icon feather-icon"><i data-feather="calendar"></i></span>
                                <span>Event Saya</span>
                            </a>
                            <a class="dropdown-item" href="{{ route('user.pembayaran.index') }}">
                                <span class="dropdown-icon feather-icon"><i data-feather="credit-card"></i></span>
                                <span>Riwayat Pembayaran</span>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>