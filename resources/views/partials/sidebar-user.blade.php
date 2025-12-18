<div class="hk-menu">
    <!-- Brand -->
    <div class="menu-header">
        <span>
            <a class="navbar-brand" href="{{ route('user.dashboard') }}">
                <img class="brand-img img-fluid" src="{{ asset('dist/img/brand-sm.svg') }}" alt="brand" />
                <img class="brand-img img-fluid" src="{{ asset('dist/img/Jampack.svg') }}" alt="brand" />
            </a>
            <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle">
                <span class="icon">
                    <span class="svg-icon fs-5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-bar-to-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <line x1="10" y1="12" x2="20" y2="12"></line>
                            <line x1="10" y1="12" x2="14" y2="16"></line>
                            <line x1="10" y1="12" x2="14" y2="8"></line>
                            <line x1="4" y1="4" x2="4" y2="20"></line>
                        </svg>
                    </span>
                </span>
            </button>
        </span>
    </div>

    <!-- Main Menu -->
    <div data-simplebar class="nicescroll-bar">
        <div class="menu-content-wrap">
            <!-- Dashboard -->
            <div class="menu-group">
                <ul class="navbar-nav flex-column">
                    <li class="nav-item {{ Request::routeIs('user.dashboard') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('user.dashboard') }}">
                            <span class="nav-icon-wrap">
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-layout-dashboard" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 4h6v8h-6z" />
                                        <path d="M4 16h6v4h-6z" />
                                        <path d="M14 12h6v8h-6z" />
                                        <path d="M14 4h6v4h-6z" />
                                    </svg>
                                </span>
                            </span>
                            <span class="nav-link-text">Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu-gap"></div>

            <!-- Event -->
            <div class="menu-group">
                <div class="nav-header">
                    <span>Event</span>
                </div>
                <ul class="navbar-nav flex-column">
                    <!-- Jelajahi Event -->
                    <li class="nav-item {{ Request::routeIs('user.event.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('user.event.index') }}">
                            <span class="nav-icon-wrap">
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-event" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <rect x="4" y="5" width="16" height="16" rx="2" />
                                        <line x1="16" y1="3" x2="16" y2="7" />
                                        <line x1="8" y1="3" x2="8" y2="7" />
                                        <line x1="4" y1="11" x2="20" y2="11" />
                                        <rect x="8" y="15" width="2" height="2" />
                                    </svg>
                                </span>
                            </span>
                            <span class="nav-link-text">Jelajahi Event</span>
                        </a>
                    </li>

                    <!-- Event Saya -->
                    <li class="nav-item {{ Request::routeIs('user.event-saya.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('user.event-saya.index') }}">
                            <span class="nav-icon-wrap position-relative">
                                @if(auth()->user()->registered_events_count > 0)
                                <span class="badge badge-sm badge-primary badge-pill position-top-end-overflow">
                                    {{ auth()->user()->registered_events_count }}
                                </span>
                                @endif
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-bookmark" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 4h6a2 2 0 0 1 2 2v14l-5 -3l-5 3v-14a2 2 0 0 1 2 -2" />
                                    </svg>
                                </span>
                            </span>
                            <span class="nav-link-text">Event Saya</span>
                        </a>
                    </li>

                    <!-- Tiket -->
                    <li class="nav-item {{ Request::routeIs('user.tiket.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('user.tiket.index') }}">
                            <span class="nav-icon-wrap">
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-ticket" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <line x1="15" y1="5" x2="15" y2="7" />
                                        <line x1="15" y1="11" x2="15" y2="13" />
                                        <line x1="15" y1="17" x2="15" y2="19" />
                                        <path d="M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-3a2 2 0 0 0 0 -4v-3a2 2 0 0 1 2 -2" />
                                    </svg>
                                </span>
                            </span>
                            <span class="nav-link-text">Tiket Saya</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu-gap"></div>

            <!-- Transaksi -->
            <div class="menu-group">
                <div class="nav-header">
                    <span>Transaksi</span>
                </div>
                <ul class="navbar-nav flex-column">
                    <!-- Pembayaran -->
                    <li class="nav-item {{ Request::routeIs('user.pembayaran.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('user.pembayaran.index') }}">
                            <span class="nav-icon-wrap">
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-credit-card" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <rect x="3" y="5" width="18" height="14" rx="3" />
                                        <line x1="3" y1="10" x2="21" y2="10" />
                                        <line x1="7" y1="15" x2="7.01" y2="15" />
                                        <line x1="11" y1="15" x2="13" y2="15" />
                                    </svg>
                                </span>
                            </span>
                            <span class="nav-link-text">Riwayat Pembayaran</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu-gap"></div>

            <!-- Akun -->
            <div class="menu-group">
                <div class="nav-header">
                    <span>Akun</span>
                </div>
                <ul class="navbar-nav flex-column">
                    <!-- Profil -->
                    <li class="nav-item {{ Request::routeIs('user.profil.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('user.profil.index') }}">
                            <span class="nav-icon-wrap">
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <circle cx="12" cy="7" r="4" />
                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                    </svg>
                                </span>
                            </span>
                            <span class="nav-link-text">Profil Saya</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Quick Action Card -->
            <div class="callout card card-flush bg-primary-light-5 text-center mt-5 w-220p mx-auto">
                <div class="card-body">
                    <div class="avatar avatar-icon avatar-lg avatar-primary avatar-rounded mb-3 mx-auto">
                        <span class="initial-wrap">
                            <span class="feather-icon"><i data-feather="help-circle"></i></span>
                        </span>
                    </div>
                    <h5 class="h5">Butuh Bantuan?</h5>
                    <p class="p-sm card-text">Hubungi customer service kami</p>
                    <a href="{{ route('support') }}" class="btn btn-primary btn-block btn-sm">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</div>