@extends('layouts.admin')

@section('title', 'Tambah Event')
@section('page-title', 'Tambah Event Baru')
@section('page-subtitle', 'Buat event baru untuk peserta')

@section('content')
<form action="{{ route('admin.event.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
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
                               value="{{ old('name') }}" placeholder="Masukkan nama event" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Deskripsikan event Anda..." required>{{ old('description') }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="mb-3">
                            <label class="form-label">Kategori Event <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach(\App\Models\Event::KATEGORI_OPTIONS as $kategori)
                                    <option value="{{ $kategori }}"
                                        {{ (old('kategori', $event->kategori ?? '') == $kategori) ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipe Event</label>
                            <select name="type" class="form-select">
                                <option value="online" {{ old('type') == 'online' ? 'selected' : '' }}>Online</option>
                                <option value="offline" {{ old('type') == 'offline' ? 'selected' : '' }}>Offline</option>
                                <option value="hybrid" {{ old('type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Event</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, max 2MB</small>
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
                                   value="{{ old('date') }}" required>
                            @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Waktu Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="time" class="form-control @error('time') is-invalid @enderror"
                                   value="{{ old('time') }}" required>
                            @error('time')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Durasi (jam)</label>
                            <input type="number" name="duration" class="form-control" value="{{ old('duration', 2) }}" min="1">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Batas Registrasi</label>
                            <input type="date" name="registration_deadline" class="form-control" value="{{ old('registration_deadline') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                               value="{{ old('location') }}" placeholder="Contoh: Gedung Serbaguna, Semarang" required>
                        @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Link Maps (Opsional)</label>
                        <input type="url" name="maps_url" class="form-control" value="{{ old('maps_url') }}"
                               placeholder="https://maps.google.com/...">
                    </div>

                    <div class="mb-0" id="onlineFields" style="display: none;">
                        <label class="form-label">Link Meeting Online</label>
                        <input type="url" name="meeting_url" class="form-control" value="{{ old('meeting_url') }}"
                               placeholder="https://zoom.us/...">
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
                                   value="{{ old('capacity', 100) }}" min="1" required>
                            @error('capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Tiket (Rp)</label>
                            <input type="number" name="price" class="form-control" value="{{ old('price', 0) }}" min="0">
                            <small class="text-muted">Isi 0 untuk event gratis</small>
                        </div>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_early_bird" id="earlyBird"
                               {{ old('is_early_bird') ? 'checked' : '' }}>
                        <label class="form-check-label" for="earlyBird">Aktifkan Harga Early Bird</label>
                    </div>

                    <div id="earlyBirdFields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga Early Bird (Rp)</label>
                                <input type="number" name="early_bird_price" class="form-control" value="{{ old('early_bird_price', 0) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Batas Early Bird</label>
                                <input type="date" name="early_bird_deadline" class="form-control" value="{{ old('early_bird_deadline') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pembicara/Narasumber -->
            <div class="card card-border mb-3">
                <div class="card-header">
                    <h6>Pembicara/Narasumber (Opsional)</h6>
                </div>
                <div class="card-body">
                    <div id="speakerList">
                        <div class="speaker-item mb-3">
                            <div class="row">
                                <div class="col-md-5">
                                    <input type="text" name="speakers[0][name]" class="form-control" placeholder="Nama Pembicara">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="speakers[0][title]" class="form-control" placeholder="Jabatan/Profesi">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-outline-danger btn-remove-speaker w-100">
                                        <i data-feather="trash-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addSpeaker">
                        <i data-feather="plus"></i> Tambah Pembicara
                    </button>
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
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        </select>
                        <small class="text-muted">Draft tidak akan muncul di halaman user</small>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured"
                               {{ old('is_featured') ? 'checked' : '' }}>
                        <label class="form-check-label" for="isFeatured">Tampilkan di Featured</label>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="requires_approval" id="requiresApproval"
                               {{ old('requires_approval') ? 'checked' : '' }}>
                        <label class="form-check-label" for="requiresApproval">Memerlukan Persetujuan Admin</label>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="send_reminder" id="sendReminder"
                               {{ old('send_reminder', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="sendReminder">Kirim Email Pengingat</label>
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
                               value="{{ old('organizer_name', auth()->user()->name) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="organizer_email" class="form-control"
                               value="{{ old('organizer_email', auth()->user()->email) }}">
                    </div>

                    <div class="mb-0">
                        <label class="form-label">No. WhatsApp</label>
                        <input type="text" name="organizer_phone" class="form-control"
                               value="{{ old('organizer_phone') }}" placeholder="08123456789">
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card card-border">
                <div class="card-body">
                    <button type="submit" name="action" value="publish" class="btn btn-primary w-100 mb-2">
                        <i data-feather="check"></i> Simpan & Publikasikan
                    </button>
                    <button type="submit" name="action" value="draft" class="btn btn-outline-secondary w-100 mb-2">
                        <i data-feather="save"></i> Simpan sebagai Draft
                    </button>
                    <a href="{{ route('admin.event.index') }}" class="btn btn-outline-light w-100">
                        <i data-feather="x"></i> Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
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
                $('#imagePreview').html(`<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 200px;">`);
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

    // Add Speaker
    let speakerIndex = 1;
    $('#addSpeaker').click(function() {
        const html = `
            <div class="speaker-item mb-3">
                <div class="row">
                    <div class="col-md-5">
                        <input type="text" name="speakers[${speakerIndex}][name]" class="form-control" placeholder="Nama Pembicara">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="speakers[${speakerIndex}][title]" class="form-control" placeholder="Jabatan/Profesi">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger btn-remove-speaker w-100">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        $('#speakerList').append(html);
        feather.replace();
        speakerIndex++;
    });

    // Remove Speaker
    $(document).on('click', '.btn-remove-speaker', function() {
        if ($('.speaker-item').length > 1) {
            $(this).closest('.speaker-item').remove();
        } else {
            alert('Minimal harus ada 1 pembicara');
        }
    });
});
</script>
@endpush
