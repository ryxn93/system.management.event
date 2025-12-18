@extends('layouts.admin')

@section('title', 'Kelola Event')
@section('page-title', 'Kelola Event')
@section('page-subtitle', 'Daftar semua event yang tersedia')

@section('page-action')
    <a href="{{ route('admin.event.create') }}" class="btn btn-primary">
        <span><span class="icon"><span class="feather-icon"><i data-feather="plus"></i></span></span>
            <span class="btn-text">Tambah Event</span></span>
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-border">
                <div class="card-header card-header-action">
                    <h6>Daftar Event
                        <span class="badge badge-sm badge-light ms-1">{{ $events }}</span>
                    </h6>
                    <div class="card-action-wrap">
                        <button class="btn btn-sm btn-outline-light">
                            <span><span class="icon"><span class="feather-icon"><i
                                            data-feather="filter"></i></span></span>
                                <span class="btn-text">Filter</span></span>
                        </button>
                        <button class="btn btn-sm btn-outline-light ms-2">
                            <span><span class="icon"><span class="feather-icon"><i
                                            data-feather="download"></i></span></span>
                                <span class="btn-text">Export</span></span>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Berhasil!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Filter Section -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <select class="form-select" id="filterKategori">
                                <option value="">Semua Kategori</option>
                                @foreach ($events ?? [] as $category)
                                    <option value="{{ $category->id }}">{{ $category->kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <select class="form-select" id="filterStatus">
                                <option value="">Semua Status</option>
                                <option value="draft">Draft</option>
                                <option value="active">Aktif</option>
                                <option value="completed">Selesai</option>
                            </select>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-3">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Cari event..." id="searchEvent">
                                <button class="btn btn-outline-light" type="button">
                                    <i data-feather="search"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table id="eventTable" class="table table-hover nowrap w-100">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" class="form-check-input" id="checkAll"></th>
                                    <th>Event</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Peserta</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($events as $event)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input" value="{{ $event->id }}">
                                        </td>
                                        <td>
                                            <div class="media align-items-center">
                                                <div class="media-head me-2">
                                                    <div class="avatar avatar-sm avatar-rounded">
                                                        <img src="{{ $event->image ?? asset('dist/img/event-default.jpg') }}"
                                                            alt="{{ $event->name }}" class="avatar-img">
                                                    </div>
                                                </div>
                                                <div class="media-body">
                                                    <div class="text-high-em fw-medium">{{ $event->nama_event }}</div>
                                                    <div class="fs-7 text-muted">{{ Str::limit($event->description, 50) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-soft-primary">{{ $event->kategori ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <div>{{ $event->tanggal_mulai->format('d M Y') }}</div>
                                            <div class="fs-7 text-muted">{{ $event->time }}</div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i data-feather="map-pin" class="me-1"
                                                    style="width: 14px; height: 14px;"></i>
                                                {{ Str::limit($event->lokasi, 20) }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="progress-lb-wrap">
                                                <div class="d-flex align-items-center mb-1">
                                                    <span class="fs-7">{{ $event->participants_count ?? 0 }} /
                                                        {{ $event->kuota }}</span>
                                                </div>
                                                <div class="progress progress-bar-rounded progress-bar-xs">
                                                    @php
                                                        $percentage =
                                                            $event->kuota > 0
                                                                ? ($event->participants_count / $event->kuota) * 100
                                                                : 0;
                                                    @endphp
                                                    <div class="progress-bar bg-primary"
                                                        style="width: {{ $percentage }}%" role="progressbar"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($event->price > 0)
                                                <div class="fw-medium">Rp {{ number_format($event->price, 0, ',', '.') }}
                                                </div>
                                            @else
                                                <span class="badge badge-soft-success">Gratis</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($event->status == 'active')
                                                <span class="badge badge-soft-success">Aktif</span>
                                            @elseif($event->status == 'completed')
                                                <span class="badge badge-soft-secondary">Selesai</span>
                                            @else
                                                <span class="badge badge-soft-warning">Draft</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('admin.event.show', $event->id) }}"
                                                    class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover"
                                                    title="Lihat">
                                                    <span class="icon"><span class="feather-icon"><i
                                                                data-feather="eye"></i></span></span>
                                                </a>
                                                <a href="{{ route('admin.event.edit', $event->id) }}"
                                                    class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover"
                                                    title="Edit">
                                                    <span class="icon"><span class="feath`er-icon"><i
                                                                data-feather="edit-2"></i></span></span>
                                                </a>
                                                <button type="button"
                                                    class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-delete"
                                                    data-id="{{ $event->id }}" title="Hapus">
                                                    <span class="icon"><span class="feather-icon"><i
                                                                data-feather="trash"></i></span></span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i data-feather="inbox" style="width: 48px; height: 48px;"></i>
                                                <div class="mt-2">Belum ada event</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            {{-- Menampilkan {{ $events->firstItem() ?? 0 }} sampai {{ $events->lastItem() ?? 0 }} dari {{ $events->total() }} data --}}
                        </div>
                        <div>
                            {{-- {{ $events->links() }} --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('vendors/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Initialize Feather Icons
            feather.replace();

            // Check All
            $('#checkAll').change(function() {
                $('tbody input[type="checkbox"]').prop('checked', this.checked);
            });

            // Delete Event
            $('.btn-delete').click(function() {
                const eventId = $(this).data('id');
                if (confirm('Apakah Anda yakin ingin menghapus event ini?')) {
                    $.ajax({
                        url: `/admin/event/${eventId}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            location.reload();
                        },
                        error: function(xhr) {
                            alert('Terjadi kesalahan saat menghapus event');
                        }
                    });
                }
            });

            // Filter
            $('#filterKategori, #filterStatus').change(function() {
                // Apply filter logic here
            });

            // Search
            $('#searchEvent').on('keyup', function() {
                // Apply search logic here
            });
        });
    </script>
@endpush
