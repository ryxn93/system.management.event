@extends('layouts.user')

@section('title', 'Dashboard User')
@section('page-title', 'Halo, ' . auth()->user()->name . '! 👋')
@section('page-subtitle', 'Selamat datang kembali di dashboard Anda')

@section('content')
<!-- Quick Stats -->
<div class="row">
    <div class="col-xl-3 col-sm-6 mb-3">
        <div class="card card-border">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-icon avatar-lg avatar-soft-primary avatar-rounded">
                        <span class="initial-wrap">
                            <span class="feather-icon"><i data-feather="calendar"></i></span>
                        </span>
                    </div>
                    <div class="ms-3">
                        <span class="d-block fw-medium text-dark mb-1">Event Terdaftar</span>
                        <h3 class="mb-0">{{ $registeredEvents ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-3">
        <div class="card card-border">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-icon avatar-lg avatar-soft-success avatar-rounded">
                        <span class="initial-wrap">
                            <span class="feather-icon"><i data-feather="check-circle"></i></span>
                        </span>
                    </div>
                    <div class="ms-3">
                        <span class="d-block fw-medium text-dark mb-1">Event Selesai</span>
                        <h3 class="mb-0">{{ $completedEvents ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-3">
        <div class="card card-border">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-icon avatar-lg avatar-soft-warning avatar-rounded">
                        <span class="initial-wrap">
                            <span class="feather-icon"><i data-feather="clock"></i></span>
                        </span>
                    </div>
                    <div class="ms-3">
                        <span class="d-block fw-medium text-dark mb-1">Event Mendatang</span>
                        <h3 class="mb-0">{{ $upcomingEvents ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-3">
        <div class="card card-border">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-icon avatar-lg avatar-soft-info avatar-rounded">
                        <span class="initial-wrap">
                            <span class="feather-icon"><i data-feather="ticket"></i></span>
                        </span>
                    </div>
                    <div class="ms-3">
                        <span class="d-block fw-medium text-dark mb-1">Tiket Aktif</span>
                        <h3 class="mb-0">{{ $activeTickets ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Mendatang -->
<div class="row">
    <div class="col-lg-8 mb-3">
        <div class="card card-border h-100">
            <div class="card-header card-header-action">
                <h6>Event Mendatang Saya</h6>
                <div class="card-action-wrap">
                    <a href="{{ route('user.event-saya.index') }}" class="btn btn-sm btn-outline-light">
                        Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body">
                @forelse($myUpcomingEvents ?? [] as $event)
                <div class="card card-border mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <div class="event-date-box">
                                    <div class="text-primary fw-bold fs-1">{{ $event->date->format('d') }}</div>
                                    <div class="text-muted">{{ $event->date->format('M Y') }}</div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <h5 class="mb-1">{{ $event->name }}</h5>
                                <div class="d-flex align-items-center text-muted mb-2">
                                    <i data-feather="clock" class="me-1" style="width: 16px; height: 16px;"></i>
                                    <span class="me-3">{{ $event->time }}</span>
                                    <i data-feather="map-pin" class="me-1" style="width: 16px; height: 16px;"></i>
                                    <span>{{ $event->location }}</span>
                                </div>
                                <span class="badge badge-soft-primary">{{ $event->category->name }}</span>
                            </div>
                            <div class="col-md-3 text-end">
                                <a href="{{ route('user.tiket.show', $event->id) }}" class="btn btn-outline-primary btn-sm w-100 mb-2">
                                    <i data-feather="download"></i> Download Tiket
                                </a>
                                <a href="{{ route('user.event.show', $event->id) }}" class="btn btn-outline-light btn-sm w-100">
                                    Detail Event
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <div class="avatar avatar-icon avatar-xl avatar-soft-secondary avatar-rounded mb-3">
                        <span class="initial-wrap">
                            <span class="feather-icon"><i data-feather="calendar"></i></span>
                        </span>
                    </div>
                    <h5>Belum ada event terdaftar</h5>
                    <p class="text-muted">Jelajahi event menarik dan daftar sekarang!</p>
                    <a href="{{ route('user.event.index') }}" class="btn btn-primary">
                        <i data-feather="search"></i> Jelajahi Event
                    </a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-3">
        <!-- Profil Card -->
        <div class="card card-border mb-3">
            <div class="card-body text-center">
                <div class="avatar avatar-xxl avatar-rounded mb-3">
                    <img src="{{ auth()->user()->avatar ?? asset('dist/img/avatar12.jpg') }}" alt="user" class="avatar-img">
                </div>
                <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                <p class="text-muted mb-3">{{ auth()->user()->email }}</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('user.profil.index') }}" class="btn btn-outline-primary btn-sm">
                        <i data-feather="user"></i> Lihat Profil
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card card-border">
            <div class="card-header">
                <h6>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('user.event.index') }}" class="btn btn-outline-light btn-block">
                        <div class="d-flex align-items-center justify-content-between">
                            <span><i data-feather="search"></i> Jelajahi Event</span>
                            <i data-feather="chevron-right"></i>
                        </div>
                    </a>
                    <a href="{{ route('user.tiket.index') }}" class="btn btn-outline-light btn-block">
                        <div class="d-flex align-items-center justify-content-between">
                            <span><i data-feather="ticket"></i> Tiket Saya</span>
                            <i data-feather="chevron-right"></i>
                        </div>
                    </a>
                    <a href="{{ route('user.pembayaran.index') }}" class="btn btn-outline-light btn-block">
                        <div class="d-flex align-items-center justify-content-between">
                            <span><i data-feather="credit-card"></i> Pembayaran</span>
                            <i data-feather="chevron-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Rekomendasi -->
<div class="row">
    <div class="col-12 mb-3">
        <div class="card card-border">
            <div class="card-header card-header-action">
                <h6>Event Rekomendasi Untuk Anda</h6>
                <div class="card-action-wrap">
                    <a href="{{ route('user.event.index') }}" class="btn btn-sm btn-primary">
                        Lihat Semua Event
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($recommendedEvents ?? [] as $event)
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card card-border h-100">
                            <div class="card-img-top" style="height: 200px; overflow: hidden;">
                                <img src="{{ $event->image ?? asset('dist/img/event-default.jpg') }}" 
                                     alt="{{ $event->name }}" class="w-100 h-100" style="object-fit: cover;">
                            </div>
                            <div class="card-body">
                                <span class="badge badge-soft-primary mb-2">{{ $event->category->name }}</span>
                                <h6 class="card-title mb-2">{{ Str::limit($event->name, 50) }}</h6>
                                <div class="d-flex align-items-center text-muted mb-2">
                                    <i data-feather="calendar" class="me-1" style="width: 14px; height: 14px;"></i>
                                    <small>{{ $event->date->format('d M Y') }}</small>
                                </div>
                                <div class="d-flex align-items-center text-muted mb-3">
                                    <i data-feather="map-pin" class="me-1" style="width: 14px; height: 14px;"></i>
                                    <small>{{ Str::limit($event->location, 30) }}</small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    @if($event->price > 0)
                                    <div class="fw-bold text-primary">Rp {{ number_format($event->price, 0, ',', '.') }}</div>
                                    @else
                                    <div class="badge badge-soft-success">Gratis</div>
                                    @endif
                                    <a href="{{ route('user.event.show', $event->id) }}" class="btn btn-sm btn-primary">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-muted">Belum ada event rekomendasi</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    feather.replace();
});
</script>
@endpush