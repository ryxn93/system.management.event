@extends('layouts.admin')

@section('title', 'Edit Event')
@section('page-title', 'Edit Event')
@section('page-subtitle', 'Perbarui informasi event')

@section('content')
<form action="{{ route('admin.event.update', $event->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Informasi Dasar -->
            <div class="card card-border mb-3">
                <div class="card-header">
                    <h6>Informasi Dasar Event</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Event <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $event->name) }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $event->description) }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipe Event</label>
                            <select name="type" class="form-select">
                                <option value="online" {{ old('type', $event->type) == 'online' ? 'selected' : '' }}>Online</option>
                                <option value="offline" {{ old('type', $event->type) == 'offline' ? 'selected' : '' }}>Offline</option>
                                <option value="hybrid" {{ old('type', $event->type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Event</label>
                        @if($event->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $event->image) }}" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                        @endif
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Upload gambar baru untuk mengganti</small>
                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="imagePreview" class="mt-2"></div>
                    </div>
                </div>
            </div>

            <!-- Waktu & Lokasi -->
            <div class="card card-border mb-3">
                <div class="card-header">
                    <h6>Waktu & Lokasi</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Event <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" 
                                   value="{{ old('date', $event->date->format('Y-m-d')) }}" required>
                            @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Waktu Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="time" class="form-control @error('time') is-invalid @enderror" 
                                   value="{{ old('time', $event->time) }}" required>
                            @error('time')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Durasi (jam)</label>
                            <input type="number" name="duration" class="form-control" value="{{ old('duration', $event->duration) }}" min="1">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Batas Registrasi</label>
                            <input type="date" name="registration_deadline" class="form-control" 
                                   value="{{ old('registration_deadline', $event->registration_deadline ? $event->registration_deadline->format('Y-m-d') : '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" 
                               value="{{ old('location', $event->location) }}" required>
                        @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Link Maps (Opsional)</label>
                        <input type="url" name="maps_url" class="form-control" value="{{ old('maps_url', $event->maps_url) }}">
                    </div>

                    <div class="mb-0" id="onlineFields">
                        <label class="form-label">Link Meeting Online</label>
                        <input type="url" name="meeting_url" class="form-control" value="{{ old('meeting_url', $event->meeting_url) }}">
                    </div>
                </div>
            </div>

            <!-- Tiket & Harga -->
            <div class="card card-border mb-3">
                <div class="card-header">
                    <h6>Tiket & Harga</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kapasitas Peserta <span class="text-danger">*</span></label>
                            <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror" 
                                   value="{{ old('capacity', $event->capacity) }}" min="1" required>
                            <small class="text-muted">Terdaftar: {{ $event->participants_count ?? 0 }} peserta</small>
                            @error('capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Tiket (Rp)</label>
                            <input type="number" name="price" class="form-control" value="{{ old('price', $event->price) }}" min="0">
                        </div>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_early_bird" id="earlyBird" 
                               {{ old('is_early_bird', $event->is_early_bird) ? 'checked' : '' }}>
                        <label class="form-check-label" for="earlyBird">Aktifkan Harga Early Bird</label>
                    </div>

                    <div id="earlyBirdFields">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga Early Bird (Rp)</label>
                                <input type="number" name="early_bird_price" class="form-control" 
                                       value="{{ old('early_bird_price', $event->early_bird_price) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Batas Early Bird</label>
                                <input type="date" name="early_bird_deadline" class="form-control" 
                                       value="{{ old('early_bird_deadline', $event->early_bird_deadline ? $event->early_bird_deadline->format('Y-m-d') : '') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Status & Publikasi -->
            <div class="card card-border mb-3">
                <div class="card-header">
                    <h6>Publikasi</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" {{ old('status', $event->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="active" {{ old('status', $event->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="completed" {{ old('status', $event->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" 
                               {{ old('is_featured', $event->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isFeatured">Tampilkan di Featured</label>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="requires_approval" id="requiresApproval" 
                               {{ old('requires_approval', $event->requires_approval) ? 'checked' : '' }}>
                        <label class="form-check-label" for="requiresApproval">Memerlukan Persetujuan Admin</label>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="send_reminder" id="sendReminder" 
                               {{ old('send_reminder', $event->send_reminder) ? 'checked' : '' }}>
                        <label class="form-check-label" for="sendReminder">Kirim Email Pengingat</label>
                    </div>
                </div>
            </div>

            <!-- Statistik -->
            <div class="card card-border mb-3">
                <div class="card-header">
                    <h6>Statistik Event</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Total Peserta</span>
                            <span class="fw-bold fs-5">{{ $event->participants_count ?? 0 }}</span>
                        </div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Pendapatan</span>
                            <span class="fw-bold fs-5 text-success">Rp {{ number_format($event->total_revenue ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Kehadiran</span>
                            <span class="fw-bold fs-5">{{ $event->attendance_count ?? 0 }}</span>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Dibuat</span>
                            <span class="fs-7">{{ $event->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kontak -->
            <div class="card card-border mb-3">
                <div class="card-header">
                    <h6>Kontak Penyelenggara</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Penyelenggara</label>
                        <input type="text" name="organizer_name" class="form-control" 
                               value="{{ old('organizer_name', $event->organizer_name) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="organizer_email" class="form-control" 
                               value="{{ old('organizer_email', $event->organizer_email) }}">
                    </div>

                    <div class="mb-0">
                        <label class="form-label">No. WhatsApp</label>
                        <input type="text" name="organizer_phone" class="form-control" 
                               value="{{ old('organizer_phone', $event->organizer_phone) }}">
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card card-border">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i data-feather="save"></i> Update Event
                    </button>
                    <a href="{{ route('admin.event.index') }}" class="btn btn-outline-light w-100 mb-2">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                    <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <i data-feather="trash-2"></i> Hapus Event
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus event "<strong>{{ $event->name }}</strong>"?</p>
                <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('admin.event.destroy', $event->id) }}" method="POST" class="d-inline">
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

    // Image Preview
    $('input[name="image"]').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').html(`<img src="${e.target.result}" class="img-fluid rounded mt-2" style="max-height: 200px;">`);
            }
            reader.readAsDataURL(file);
        }
    });

    // Toggle Online/Offline Fields
    $('select[name="type"]').change(function() {
        if ($(this).val() === 'online' || $(this).val() === 'hybrid') {
            $('#onlineFields').show();
        } else {
            $('#onlineFields').hide();
        }
    }).trigger('change');

    // Toggle Early Bird Fields
    $('#earlyBird').change(function() {
        if ($(this).is(':checked')) {
            $('#earlyBirdFields').slideDown();
        } else {
            $('#earlyBirdFields').slideUp();
        }
    }).trigger('change');
});
</script>
@endpush