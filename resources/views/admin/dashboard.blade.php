@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Selamat datang di sistem management event')

@section('page-action')
<div class="input-group w-300p">
    <span class="input-affix-wrapper">
        <span class="input-prefix"><span class="feather-icon"><i data-feather="calendar"></i></span></span>
        <input class="form-control form-wth-icon" name="datetimes" value="{{ date('M d, Y') }} - {{ date('M d, Y') }}">
    </span>
</div>
@endsection

@section('page-tabs')
<ul class="nav nav-line nav-light nav-tabs">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#overview">
            <span class="nav-link-text">Overview</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#analytics">
            <span class="nav-link-text">Analytics</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#reports">
            <span class="nav-link-text">Laporan</span>
        </a>
    </li>
</ul>
@endsection

@section('content')
<div class="tab-content">
    <div class="tab-pane fade show active" id="overview">
        <!-- Statistik Cards -->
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
                                <span class="d-block fw-medium fs-7 text-dark mb-1">Total Event</span>
                                <h2 class="mb-0">{{ $totalEvents ?? 0 }}</h2>
                                <span class="badge badge-sm badge-soft-success">
                                    <i class="bi bi-arrow-up"></i> {{ $eventGrowth ?? 0 }}%
                                </span>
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
                                    <span class="feather-icon"><i data-feather="users"></i></span>
                                </span>
                            </div>
                            <div class="ms-3">
                                <span class="d-block fw-medium fs-7 text-dark mb-1">Total Peserta</span>
                                <h2 class="mb-0">{{ $totalPeserta ?? 0 }}</h2>
                                <span class="badge badge-sm badge-soft-success">
                                    <i class="bi bi-arrow-up"></i> {{ $pesertaGrowth ?? 0 }}%
                                </span>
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
                                    <span class="feather-icon"><i data-feather="dollar-sign"></i></span>
                                </span>
                            </div>
                            <div class="ms-3">
                                <span class="d-block fw-medium fs-7 text-dark mb-1">Total Pendapatan</span>
                                <h2 class="mb-0">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h2>
                                <span class="badge badge-sm badge-soft-success">
                                    <i class="bi bi-arrow-up"></i> {{ $revenueGrowth ?? 0 }}%
                                </span>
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
                                <span class="d-block fw-medium fs-7 text-dark mb-1">Event Berlangsung</span>
                                <h2 class="mb-0">{{ $ongoingEvents ?? 0 }}</h2>
                                <span class="text-muted fs-7">Event aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="row">
            <div class="col-xxl-8 col-lg-7 mb-3">
                <div class="card card-border h-100">
                    <div class="card-header card-header-action">
                        <h6>Statistik Pendaftaran</h6>
                        <div class="card-action-wrap">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-light active">Minggu Ini</button>
                                <button type="button" class="btn btn-outline-light">Bulan Ini</button>
                                <button type="button" class="btn btn-outline-light">Tahun Ini</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        {{-- {{ dd($registrationData->pluck('total')) }} --}}
                        <div id="registration_chart"></div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-lg-5 mb-3">
                <div class="card card-border h-100">
                    <div class="card-header card-header-action">
                        <h6>Kategori Event</h6>
                    </div>
                    <div class="card-body text-center">
                        <div id="category_chart"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event Terbaru -->
        <div class="row">
            <div class="col-12 mb-3">
                <div class="card card-border">
                    <div class="card-header card-header-action">
                        <h6>Event Terbaru
                            <!-- <span class="badge badge-sm badge-light ms-1">{{ $recentEvents->count() ?? 0 }}</span> -->
                            <span class="badge badge-sm badge-light ms-1">{{ ($recentEvents ?? collect())->count() }}</span>
                        </h6>
                        <div class="card-action-wrap">
                            <a href="{{ route('admin.event.index') }}" class="btn btn-sm btn-primary">
                                <span><span class="icon"><span class="feather-icon"><i data-feather="eye"></i></span></span>
                                <span class="btn-text">Lihat Semua</span></span>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Kategori</th>
                                        <th>Tanggal</th>
                                        <th>Peserta</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse(($recentEvents ?? collect()) as $event)
                                    <tr>
                                        <td>
                                            <div class="media align-items-center">
                                                <div class="media-head me-2">
                                                    <div class="avatar avatar-xs avatar-rounded">
                                                        <img src="{{ $event->image ?? asset('dist/img/event-default.jpg') }}" alt="event" class="avatar-img">
                                                    </div>
                                                </div>
                                                <div class="media-body">
                                                    <div class="text-high-em">{{ $event->nama_event }}</div>
                                                    <div class="fs-7 text-muted">{{ $event->lokasi }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-soft-primary">
                                                {{ $event->kategori ?? '-' }}
                                            </span>
                                        </td>
                                        <td>{{ $event->tanggal_mulai->format('d M Y') }}</td>

                                        <td>{{ $event->peserta_count ?? 0 }} / {{ $event->kuota }}</td>
                                       <td>
                                            <span class="badge {{ $event->status_badge }}">
                                                {{ $event->status_label }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('admin.event.edit', $event->id) }}" class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover">
                                                    <span class="icon"><span class="feather-icon"><i data-feather="edit-2"></i></span></span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data event</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="analytics">
        <div class="alert alert-info">Analytics akan segera tersedia</div>
    </div>

    <div class="tab-pane fade" id="reports">
        <div class="alert alert-info">Laporan akan segera tersedia</div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendors/apexcharts/dist/apexcharts.min.js') }}"></script>

<script type="text/javascript">
// Registration Chart
var registrationOptions = {
    series: [{
        name: 'Pendaftaran',
        data: {!! json_encode($registrationData->pluck('total') ?? [70, 40, 35, 50, 49, 60, 70]) !!}
    }],
    chart: {
        height: 350,
        type: 'area',
        toolbar: { show: false }
    },
    dataLabels: { enabled: false },
    stroke: { curve: 'smooth' },
    xaxis: {
        categories: {!! json_encode($registrationLabels ?? ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']) !!}
    }
};

new ApexCharts(
    document.querySelector("#registration_chart"),
    registrationOptions
).render();

// Category Chart
var categoryOptions = {
    series: {!! json_encode($categoryData ?? [44, 55, 13, 33]) !!},
    chart: {
        type: 'donut',
        height: 300
    },
    labels: {!! json_encode($categoryLabels ?? ['Seminar', 'Workshop', 'Webinar', 'Konser']) !!}
};

new ApexCharts(
    document.querySelector("#category_chart"),
    categoryOptions
).render();
</script>
@endpush
