@extends('layouts.admin')

@section('title', 'Kelola Peserta')
@section('page-title', 'Data Peserta Event')
@section('page-subtitle', 'Kelola semua peserta yang terdaftar')

@section('page-action')
<div class="d-flex gap-2">
    <button type="button" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#importModal">
        <span><span class="icon"><span class="feather-icon"><i data-feather="upload"></i></span></span>
        <span class="btn-text">Import</span></span>
    </button>
    <button type="button" class="btn btn-outline-light" id="btnExport">
        <span><span class="icon"><span class="feather-icon"><i data-feather="download"></i></span></span>
        <span class="btn-text">Export</span></span>
    </button>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPesertaModal">
        <span><span class="icon"><span class="feather-icon"><i data-feather="plus"></i></span></span>
        <span class="btn-text">Tambah Peserta</span></span>
    </button>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-border">
            <div class="card-header card-header-action">
                <h6>Daftar Peserta
                    {{-- <span class="badge badge-sm badge-light ms-1">{{ $peserta->total() }}</span> --}}
                </h6>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Filter Section -->
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <select class="form-select" id="filterEvent">
                            <option value="">Semua Event</option>
                            @foreach($events ?? [] as $event)
                            <option value="{{ $event->id }}">{{ $event->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <select class="form-select" id="filterStatus">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <select class="form-select" id="filterPembayaran">
                            <option value="">Status Pembayaran</option>
                            <option value="paid">Sudah Bayar</option>
                            <option value="unpaid">Belum Bayar</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Cari peserta..." id="searchPeserta">
                            <button class="btn btn-outline-light" type="button">
                                <i data-feather="search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table id="pesertaTable" class="table table-hover nowrap w-100">
                        <thead>
                            <tr>
                                <th><input type="checkbox" class="form-check-input" id="checkAll"></th>
                                <th>Peserta</th>
                                <th>Event</th>
                                <th>Kontak</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Kehadiran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @forelse($peserta as $peserta) --}}
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input" value="{{ $peserta->id }}">
                                </td>
                                <td>
                                    <div class="media align-items-center">
                                        <div class="media-head me-2">
                                            <div class="avatar avatar-sm avatar-rounded">
                                                @if($peserta->user->avatar)
                                                <img src="{{ $peserta->user->avatar }}" alt="user" class="avatar-img">
                                                @else
                                                <span class="avatar-text">{{ strtoupper(substr($peserta->user->name, 0, 2)) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="media-body">
                                            <div class="text-high-em fw-medium">{{ $peserta->user->name }}</div>
                                            <div class="fs-7 text-muted">ID: #{{ $peserta->registration_number }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $peserta->event->name }}</div>
                                    <div class="fs-7 text-muted">{{ $peserta->event->date->format('d M Y') }}</div>
                                </td>
                                <td>
                                    <div class="fs-7">
                                        <div><i data-feather="mail" style="width: 14px; height: 14px;"></i> {{ $peserta->user->email }}</div>
                                        @if($peserta->user->phone)
                                        <div><i data-feather="phone" style="width: 14px; height: 14px;"></i> {{ $peserta->user->phone }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $peserta->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    @if($peserta->status == 'approved')
                                    <span class="badge badge-soft-success">Disetujui</span>
                                    @elseif($peserta->status == 'pending')
                                    <span class="badge badge-soft-warning">Pending</span>
                                    @else
                                    <span class="badge badge-soft-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    @if($peserta->payment_status == 'paid')
                                    <span class="badge badge-soft-success">Lunas</span>
                                    @elseif($peserta->payment_status == 'pending')
                                    <span class="badge badge-soft-warning">Pending</span>
                                    @else
                                    <span class="badge badge-soft-secondary">Belum Bayar</span>
                                    @endif
                                </td>
                                <td>
                                    @if($peserta->attendance)
                                    <span class="badge badge-soft-success">
                                        <i data-feather="check"></i> Hadir
                                    </span>
                                    @else
                                    <span class="badge badge-soft-secondary">
                                        <i data-feather="minus"></i> Belum Hadir
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="dropdown">
                                            <button class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover dropdown-toggle no-caret"
                                                    data-bs-toggle="dropdown">
                                                <span class="icon"><span class="feather-icon"><i data-feather="more-vertical"></i></span></span>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="{{ route('admin.peserta.show', $peserta->id) }}">
                                                    <i data-feather="eye"></i> Lihat Detail
                                                </a>
                                                @if($peserta->status == 'pending')
                                                <a class="dropdown-item btn-approve" href="#" data-id="{{ $peserta->id }}">
                                                    <i data-feather="check"></i> Setujui
                                                </a>
                                                <a class="dropdown-item btn-reject" href="#" data-id="{{ $peserta->id }}">
                                                    <i data-feather="x"></i> Tolak
                                                </a>
                                                @endif
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" href="{{ route('admin.peserta.ticket', $peserta->id) }}" target="_blank">
                                                    <i data-feather="download"></i> Download Tiket
                                                </a>
                                                <a class="dropdown-item btn-send-email" href="#" data-id="{{ $peserta->id }}">
                                                    <i data-feather="mail"></i> Kirim Email
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-danger btn-delete" href="#" data-id="{{ $peserta->id }}">
                                                    <i data-feather="trash"></i> Hapus
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <div class="text-muted">
                                        <i data-feather="inbox" style="width: 48px; height: 48px;"></i>
                                        <div class="mt-2">Belum ada peserta terdaftar</div>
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
                        Menampilkan {{ $participants->firstItem() ?? 0 }} sampai {{ $participants->lastItem() ?? 0 }} dari {{ $participants->total() }} data
                    </div>
                    <div>
                        {{ $participants->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Peserta Modal -->
<div class="modal fade" id="addPesertaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.peserta.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Peserta Manual</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Event <span class="text-danger">*</span></label>
                            <select name="event_id" class="form-select" required>
                                <option value="">Pilih Event</option>
                                @foreach($events ?? [] as $event)
                                <option value="{{ $event->id }}">{{ $event->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Peserta <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Institusi/Organisasi</label>
                            <input type="text" name="organization" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status Registrasi</label>
                            <select name="status" class="form-select">
                                <option value="approved">Disetujui</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status Pembayaran</label>
                            <select name="payment_status" class="form-select">
                                <option value="paid">Sudah Bayar</option>
                                <option value="unpaid">Belum Bayar</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Peserta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.peserta.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Peserta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih Event</label>
                        <select name="event_id" class="form-select" required>
                            <option value="">Pilih Event</option>
                            @foreach($events ?? [] as $event)
                            <option value="{{ $event->id }}">{{ $event->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">File Excel/CSV</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Format: .xlsx, .xls, .csv</small>
                    </div>

                    <div class="alert alert-info">
                        <strong>Format File:</strong>
                        <p class="mb-0">Kolom: Nama, Email, Telepon, Organisasi</p>
                        <a href="{{ route('admin.peserta.template') }}" class="alert-link">Download Template</a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendors/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendors/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
$(document).ready(function() {
    feather.replace();

    // Check All
    $('#checkAll').change(function() {
        $('tbody input[type="checkbox"]').prop('checked', this.checked);
    });

    // Approve
    $('.btn-approve').click(function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        if (confirm('Setujui pendaftaran peserta ini?')) {
            $.post(`/admin/peserta/${id}/approve`, {
                _token: '{{ csrf_token() }}'
            }).done(function() {
                location.reload();
            });
        }
    });

    // Reject
    $('.btn-reject').click(function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        if (confirm('Tolak pendaftaran peserta ini?')) {
            $.post(`/admin/peserta/${id}/reject`, {
                _token: '{{ csrf_token() }}'
            }).done(function() {
                location.reload();
            });
        }
    });

    // Delete
    $('.btn-delete').click(function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        if (confirm('Hapus peserta ini?')) {
            $.ajax({
                url: `/admin/peserta/${id}`,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' }
            }).done(function() {
                location.reload();
            });
        }
    });

    // Export
    $('#btnExport').click(function() {
        window.location.href = '{{ route("admin.peserta.export") }}';
    });

    // Filters
    $('#filterEvent, #filterStatus, #filterPembayaran').change(function() {
        // Apply filters - reload page with query params
        const event = $('#filterEvent').val();
        const status = $('#filterStatus').val();
        const payment = $('#filterPembayaran').val();

        let url = '{{ route("admin.peserta.index") }}?';
        if (event) url += `event=${event}&`;
        if (status) url += `status=${status}&`;
        if (payment) url += `payment=${payment}&`;

        window.location.href = url;
    });

    // Search
    $('#searchPeserta').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
</script>
@endpush
