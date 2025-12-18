@extends('layouts.admin')

@section('title', 'Kelola Kehadiran')
@section('page-title', 'Absensi Kehadiran Event')
@section('page-subtitle', 'Monitor dan kelola kehadiran peserta event')

@section('page-action')
<div class="d-flex gap-2">
    <button type="button" class="btn btn-outline-light" id="btnScanQR">
        <span><span class="icon"><span class="feather-icon"><i data-feather="camera"></i></span></span>
        <span class="btn-text">Scan QR Code</span></span>
    </button>
    <button type="button" class="btn btn-outline-light" id="btnExportKehadiran">
        <span><span class="icon"><span class="feather-icon"><i data-feather="download"></i></span></span>
        <span class="btn-text">Export</span></span>
    </button>
</div>
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="row">
    <div class="col-xl-3 col-sm-6 mb-3">
        <div class="card card-border">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-icon avatar-lg avatar-soft-primary avatar-rounded">
                        <span class="initial-wrap">
                            <span class="feather-icon"><i data-feather="users"></i></span>
                        </span>
                    </div>
                    <div class="ms-3">
                        <span class="d-block fw-medium text-dark mb-1">Total Peserta</span>
                        <h3 class="mb-0">{{ $totalParticipants ?? 0 }}</h3>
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
                        <span class="d-block fw-medium text-dark mb-1">Sudah Hadir</span>
                        <h3 class="mb-0">{{ $totalAttendance ?? 0 }}</h3>
                        <span class="badge badge-sm badge-soft-success">{{ $attendancePercentage ?? 0 }}%</span>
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
                        <span class="d-block fw-medium text-dark mb-1">Belum Hadir</span>
                        <h3 class="mb-0">{{ $totalAbsent ?? 0 }}</h3>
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
                            <span class="feather-icon"><i data-feather="trending-up"></i></span>
                        </span>
                    </div>
                    <div class="ms-3">
                        <span class="d-block fw-medium text-dark mb-1">Hari Ini</span>
                        <h3 class="mb-0">{{ $todayAttendance ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-border">
            <div class="card-header card-header-action">
                <h6>Daftar Kehadiran
                    {{-- <span class="badge badge-sm badge-light ms-1">{{ $attendances->total() }}</span> --}}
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
                            <option value="present">Hadir</option>
                            <option value="absent">Belum Hadir</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <input type="date" class="form-control" id="filterDate" placeholder="Pilih Tanggal">
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Cari peserta..." id="searchKehadiran">
                            <button class="btn btn-outline-light" type="button">
                                <i data-feather="search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover nowrap w-100">
                        <thead>
                            <tr>
                                <th><input type="checkbox" class="form-check-input" id="checkAll"></th>
                                <th>Peserta</th>
                                <th>Event</th>
                                <th>Waktu Check-In</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @forelse($attendances as $attendance) --}}
                            <tr>
                                <td>
                                    {{-- <input type="checkbox" class="form-check-input" value="{{ $attendance->id }}"> --}}
                                </td>
                                <td>
                                    <div class="media align-items-center">
                                        <div class="media-head me-2">
                                            <div class="avatar avatar-sm avatar-rounded">
                                                {{-- <span class="avatar-text">{{ strtoupper(substr($attendance->participant->user->name, 0, 2)) }}</span> --}}
                                            </div>
                                        </div>
                                        <div class="media-body">
                                            {{-- <div class="text-high-em">{{ $attendance->participant->user->name }}</div> --}}
                                            {{-- <div class="fs-7 text-muted">{{ $attendance->participant->user->email }}</div> --}}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    {{-- <div class="fw-medium">{{ $attendance->event->name }}</div> --}}
                                    {{-- <div class="fs-7 text-muted">{{ $attendance->event->date->format('d M Y') }}</div> --}}
                                </td>
                                <td>
                                    {{-- @if($attendance->check_in_time) --}}
                                    {{-- <div>{{ $attendance->check_in_time->format('d M Y') }}</div> --}}
                                    {{-- <div class="fs-7 text-muted">{{ $attendance->check_in_time->format('H:i') }} WIB</div> --}}
                                    {{-- @else --}}
                                    <span class="text-muted">-</span>
                                    {{-- @endif --}}
                                </td>
                                <td>
                                    {{-- @if($attendance->check_in_method == 'qr') --}}
                                    <span class="badge badge-soft-primary">
                                        <i data-feather="grid"></i> QR Code
                                    </span>
                                    {{-- @elseif($attendance->check_in_method == 'manual') --}}
                                    <span class="badge badge-soft-info">
                                        <i data-feather="edit"></i> Manual
                                    </span>
                                    {{-- @else --}}
                                    <span class="badge badge-soft-secondary">-</span>
                                    {{-- @endif --}}
                                </td>
                                <td>
                                    {{-- @if($attendance->status == 'present') --}}
                                    <span class="badge badge-soft-success">
                                        <i data-feather="check"></i> Hadir
                                    </span>
                                    {{-- @else --}}
                                    <span class="badge badge-soft-secondary">
                                        <i data-feather="minus"></i> Belum Hadir
                                    </span>
                                    {{-- @endif --}}
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 150px;">
                                        {{ $attendance->notes ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        {{-- @if($attendance->status != 'present') --}}
                                        <button type="button" class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-checkin"
                                                {{-- data-id="{{ $attendance->id }}" --}}
                                                {{-- data-name="{{ $attendance->participant->user->name }}" --}}
                                                title="Check In Manual">
                                            <span class="icon"><span class="feather-icon"><i data-feather="check"></i></span></span>
                                        </button>
                                        {{-- @endif --}}
                                        <button type="button" class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-note"
                                                {{-- data-id="{{ $attendance->id }}" --}}
                                                {{-- data-notes="{{ $attendance->notes }}" --}}
                                                title="Tambah Catatan">
                                            <span class="icon"><span class="feather-icon"><i data-feather="edit-2"></i></span></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            {{-- @empty --}}
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i data-feather="inbox" style="width: 48px; height: 48px;"></i>
                                        <div class="mt-2">Belum ada data kehadiran</div>
                                    </div>
                                </td>
                            </tr>
                            {{-- @endforelse --}}
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        {{-- Menampilkan {{ $attendances->firstItem() ?? 0 }} sampai {{ $attendances->lastItem() ?? 0 }} dari {{ $attendances->total() }} data --}}
                    </div>
                    <div>
                        {{-- {{ $attendances->links() }} --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- QR Scanner Modal -->
<div class="modal fade" id="qrScannerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Scan QR Code Tiket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="qr-reader" style="width: 100%;"></div>
                <div id="qr-result" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

<!-- Check In Modal -->
<div class="modal fade" id="checkinModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="checkinForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Check In Manual</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Check in peserta: <strong id="checkin_name"></strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i data-feather="check"></i> Check In
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Note Modal -->
<div class="modal fade" id="noteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="noteForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Catatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" id="note_text" class="form-control" rows="4" placeholder="Tambahkan catatan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- QR Code Scanner -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
$(document).ready(function() {
    feather.replace();

    let html5QrCode;

    // Check All
    $('#checkAll').change(function() {
        $('tbody input[type="checkbox"]').prop('checked', this.checked);
    });

    // Open QR Scanner
    $('#btnScanQR').click(function() {
        $('#qrScannerModal').modal('show');

        html5QrCode = new Html5Qrcode("qr-reader");
        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: 250 },
            onScanSuccess,
            onScanError
        );
    });

    // Close QR Scanner
    $('#qrScannerModal').on('hidden.bs.modal', function() {
        if (html5QrCode) {
            html5QrCode.stop();
        }
    });

    function onScanSuccess(decodedText, decodedResult) {
        // Process QR code
        $.post('/admin/kehadiran/scan', {
            _token: '{{ csrf_token() }}',
            qr_code: decodedText
        }).done(function(response) {
            $('#qr-result').html(`
                <div class="alert alert-success">
                    <strong>Berhasil!</strong> ${response.message}
                </div>
            `);
            setTimeout(function() {
                $('#qrScannerModal').modal('hide');
                location.reload();
            }, 2000);
        }).fail(function() {
            $('#qr-result').html(`
                <div class="alert alert-danger">
                    <strong>Gagal!</strong> QR Code tidak valid
                </div>
            `);
        });
    }

    function onScanError(errorMessage) {
        // Handle scan error
    }

    // Manual Check In
    $('.btn-checkin').click(function() {
        const id = $(this).data('id');
        const name = $(this).data('name');

        $('#checkin_name').text(name);
        $('#checkinForm').attr('action', `/admin/kehadiran/${id}/checkin`);
        $('#checkinModal').modal('show');
    });

    // Add Note
    $('.btn-note').click(function() {
        const id = $(this).data('id');
        const notes = $(this).data('notes');

        $('#note_text').val(notes);
        $('#noteForm').attr('action', `/admin/kehadiran/${id}/note`);
        $('#noteModal').modal('show');
    });

    // Export
    $('#btnExportKehadiran').click(function() {
        const eventId = $('#filterEvent').val();
        // let url = '{{ route("admin.kehadiran.export") }}';
        if (eventId) url += `?event_id=${eventId}`;
        window.location.href = url;
    });

    // Filters
    $('#filterEvent, #filterStatus, #filterDate').change(function() {
        const event = $('#filterEvent').val();
        const status = $('#filterStatus').val();
        const date = $('#filterDate').val();

        let url = '{{ route("admin.kehadiran.index") }}?';
        if (event) url += `event=${event}&`;
        if (status) url += `status=${status}&`;
        if (date) url += `date=${date}&`;

        window.location.href = url;
    });

    // Search
    $('#searchKehadiran').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
</script>
@endpush
