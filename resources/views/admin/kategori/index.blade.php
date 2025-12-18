@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori Event')
@section('page-subtitle', 'Atur kategori untuk mengklasifikasikan event')

@section('page-action')
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addKategoriModal">
    <span><span class="icon"><span class="feather-icon"><i data-feather="plus"></i></span></span>
    <span class="btn-text">Tambah Kategori</span></span>
</button>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-border">
            <div class="card-header card-header-action">
                <h6>Daftar Kategori
                    {{-- <span class="badge badge-sm badge-light ms-1">{{ $categories->total() }}</span> --}}
                </h6>
                <div class="card-action-wrap">
                    <div class="input-group w-250p">
                        <input type="text" class="form-control" placeholder="Cari kategori..." id="searchKategori">
                        <button class="btn btn-outline-light" type="button">
                            <i data-feather="search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover nowrap w-100">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="10%">Icon</th>
                                <th width="25%">Nama Kategori</th>
                                <th width="30%">Deskripsi</th>
                                <th width="10%">Jumlah Event</th>
                                <th width="10%">Status</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events as $index => $kategori)
                            <tr>
                                {{-- <td>{{ $kategori->firstItem() + $index }}</td> --}}
                                <td>
                                    @if($kategori->icon)
                                    <div class="avatar avatar-sm avatar-soft-{{ $kategori->color ?? 'primary' }} avatar-rounded">
                                        <span class="initial-wrap">
                                            <i data-feather="{{ $kategori->icon }}"></i>
                                        </span>
                                    </div>
                                    @else
                                    <div class="avatar avatar-sm avatar-soft-secondary avatar-rounded">
                                        <span class="initial-wrap">{{ strtoupper(substr($kategori->name, 0, 1)) }}</span>
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $kategori->name }}</div>
                                    <div class="fs-7 text-muted">{{ $kategori->slug }}</div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 300px;">
                                        {{ $kategori->description ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-soft-primary">{{ $kategori->events_count ?? 0 }} Event</span>
                                </td>
                                <td>
                                    @if($kategori->is_active)
                                    <span class="badge badge-soft-success">Aktif</span>
                                    @else
                                    <span class="badge badge-soft-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <button type="button" class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-edit"
                                                data-id="{{ $kategori->id }}"
                                                data-name="{{ $kategori->name }}"
                                                data-slug="{{ $kategori->slug }}"
                                                data-description="{{ $kategori->description }}"
                                                data-icon="{{ $kategori->icon }}"
                                                data-color="{{ $kategori->color }}"
                                                data-active="{{ $kategori->is_active }}"
                                                title="Edit">
                                            <span class="icon"><span class="feather-icon"><i data-feather="edit-2"></i></span></span>
                                        </button>
                                        <button type="button" class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-delete"
                                                data-id="{{ $kategori->id }}"
                                                data-name="{{ $kategori->name }}"
                                                title="Hapus">
                                            <span class="icon"><span class="feather-icon"><i data-feather="trash"></i></span></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i data-feather="inbox" style="width: 48px; height: 48px;"></i>
                                        <div class="mt-2">Belum ada kategori</div>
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
                        {{-- Menampilkan {{ $categories->firstItem() ?? 0 }} sampai {{ $categories->lastItem() ?? 0 }} dari {{ $categories->total() }} data --}}
                    </div>
                    <div>
                        {{-- {{ $categories->links() }} --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Kategori Modal -->
<div class="modal fade" id="addKategoriModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" placeholder="Otomatis dari nama">
                        <small class="text-muted">Kosongkan untuk generate otomatis</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi kategori"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Icon</label>
                            <select name="icon" class="form-select">
                                <option value="">Pilih Icon</option>
                                <option value="calendar">Calendar</option>
                                <option value="music">Music</option>
                                <option value="briefcase">Briefcase</option>
                                <option value="monitor">Monitor</option>
                                <option value="users">Users</option>
                                <option value="book">Book</option>
                                <option value="award">Award</option>
                                <option value="coffee">Coffee</option>
                                <option value="trending-up">Trending Up</option>
                                <option value="heart">Heart</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warna</label>
                            <select name="color" class="form-select">
                                <option value="primary">Primary</option>
                                <option value="success">Success</option>
                                <option value="info">Info</option>
                                <option value="warning">Warning</option>
                                <option value="danger">Danger</option>
                                <option value="purple">Purple</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                        <label class="form-check-label" for="isActive">Status Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Kategori Modal -->
<div class="modal fade" id="editKategoriModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editKategoriForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" id="edit_slug" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Icon</label>
                            <select name="icon" id="edit_icon" class="form-select">
                                <option value="">Pilih Icon</option>
                                <option value="calendar">Calendar</option>
                                <option value="music">Music</option>
                                <option value="briefcase">Briefcase</option>
                                <option value="monitor">Monitor</option>
                                <option value="users">Users</option>
                                <option value="book">Book</option>
                                <option value="award">Award</option>
                                <option value="coffee">Coffee</option>
                                <option value="trending-up">Trending Up</option>
                                <option value="heart">Heart</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warna</label>
                            <select name="color" id="edit_color" class="form-select">
                                <option value="primary">Primary</option>
                                <option value="success">Success</option>
                                <option value="info">Info</option>
                                <option value="warning">Warning</option>
                                <option value="danger">Danger</option>
                                <option value="purple">Purple</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active">
                        <label class="form-check-label" for="edit_is_active">Status Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteKategoriModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus kategori "<strong id="delete_kategori_name"></strong>"?</p>
                <p class="text-danger">Kategori yang sudah digunakan tidak dapat dihapus!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteKategoriForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    feather.replace();

    // Edit Kategori
    $('.btn-edit').click(function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const slug = $(this).data('slug');
        const description = $(this).data('description');
        const icon = $(this).data('icon');
        const color = $(this).data('color');
        const isActive = $(this).data('active');

        $('#edit_name').val(name);
        $('#edit_slug').val(slug);
        $('#edit_description').val(description);
        $('#edit_icon').val(icon);
        $('#edit_color').val(color);
        $('#edit_is_active').prop('checked', isActive);

        $('#editKategoriForm').attr('action', `/admin/kategori/${id}`);
        $('#editKategoriModal').modal('show');
    });

    // Delete Kategori
    $('.btn-delete').click(function() {
        const id = $(this).data('id');
        const name = $(this).data('name');

        $('#delete_kategori_name').text(name);
        $('#deleteKategoriForm').attr('action', `/admin/kategori/${id}`);
        $('#deleteKategoriModal').modal('show');
    });

    // Search
    $('#searchKategori').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Auto generate slug
    $('input[name="name"]').on('keyup', function() {
        const slug = $(this).val().toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/(^-|-$)/g, '');
        $(this).closest('form').find('input[name="slug"]').val(slug);
    });
});
</script>
@endpush
