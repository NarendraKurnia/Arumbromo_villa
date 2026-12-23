<div class="content-wrapper">

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>{{ $title }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('adminarum.voucher.index') }}">Voucher</a>
                    </li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Voucher</h3>
            </div>

            <form action="{{ route('adminarum.voucher.store') }}" method="POST">
                @csrf

                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label>Kode Voucher <span class="text-danger">*</span></label>
                        <input type="text" name="code"
                            class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code') }}" placeholder="Contoh: PROMO20"
                            maxlength="50" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nama Voucher <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Nama voucher" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" rows="3"
                            class="form-control"
                            placeholder="Masukkan deskripsi voucher">{{ old('description') }}</textarea>
                    </div>

                    <hr>

                    <h5 class="mb-3">Pengaturan Diskon</h5>

                    <div class="form-group">
                        <label>Jenis Diskon <span class="text-danger">*</span></label>
                        <select name="discount_type" id="discount_type" class="form-control" required>
                            <option value="">-- Pilih Jenis Diskon --</option>
                            <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>
                                Persentase (%)
                            </option>
                            <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>
                                Nominal Tetap (Rp)
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nilai Diskon <span class="text-danger">*</span></label>
                        <input type="number" name="discount_value"
                            class="form-control" value="{{ old('discount_value') }}"
                            min="0.01" step="0.01" placeholder="Masukkan nilai diskon" required>
                        <small class="text-muted">
                            Untuk diskon persentase, masukkan angka maksimal 100.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Maksimal Diskon (Rp)</label>
                        <input type="number" name="max_discount"
                            class="form-control" value="{{ old('max_discount') }}"
                            min="0" step="0.01" placeholder="Kosongkan jika tidak dibatasi">
                    </div>

                    <div class="form-group">
                        <label>Minimal Booking (Rp)</label>
                        <input type="number" name="min_booking_amount"
                            class="form-control" value="{{ old('min_booking_amount', 0) }}"
                            min="0" step="0.01">
                    </div>

                    <hr>

                    <h5 class="mb-3">Batas Penggunaan</h5>

                    <div class="form-group">
                        <label>Batas Penggunaan Voucher</label>
                        <input type="number" name="usage_limit"
                            class="form-control" value="{{ old('usage_limit') }}"
                            min="1" placeholder="Kosongkan jika tidak terbatas">
                    </div>

                    <div class="form-group">
                        <label>Batas Penggunaan Per User</label>
                        <input type="number" name="usage_per_user"
                            class="form-control" value="{{ old('usage_per_user', 1) }}"
                            min="1" required>
                    </div>

                    <hr>

                    <h5 class="mb-3">Masa Berlaku Voucher</h5>

                    <div class="form-group">
                        <label>Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="start_date"
                            class="form-control"
                            value="{{ old('start_date') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Berakhir <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="end_date"
                            class="form-control"
                            value="{{ old('end_date') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Voucher
                    </button>

                    <a href="{{ route('adminarum.voucher.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>

    </div>
</section>

</div>