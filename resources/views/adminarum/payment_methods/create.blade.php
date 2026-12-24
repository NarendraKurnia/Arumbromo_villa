
<div class="container-fluid">

    <div class="mb-4">
        <h4>Tambah Metode Pembayaran</h4>
        <p class="text-muted">
            Masukkan informasi rekening atau akun pembayaran baru.
        </p>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('adminarum.payment_methods.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label>Nama Metode Pembayaran</label>
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Contoh: BCA, BNI, GoPay, QRIS"
                           required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Bank</label>
                    <input type="text"
                           name="bank_name"
                           class="form-control"
                           value="{{ old('bank_name') }}"
                           placeholder="Contoh: Bank Central Asia">

                    <small class="text-muted">
                        Kosongkan jika bukan metode transfer bank.
                    </small>
                </div>

                <div class="form-group">
                    <label>Nomor Rekening / Nomor Akun</label>
                    <input type="text"
                           name="account_number"
                           class="form-control"
                           value="{{ old('account_number') }}"
                           placeholder="Masukkan nomor rekening atau akun">
                </div>

                <div class="form-group">
                    <label>Nama Pemilik Rekening / Akun</label>
                    <input type="text"
                           name="account_name"
                           class="form-control"
                           value="{{ old('account_name') }}"
                           placeholder="Contoh: Arum Bromo Villas">
                </div>

                <div class="form-group">
                    <label>Petunjuk Pembayaran</label>
                    <textarea name="instructions"
                              rows="4"
                              class="form-control"
                              placeholder="Tuliskan petunjuk pembayaran untuk pelanggan">{{ old('instructions') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Upload QR Code</label>
                    <input type="file"
                           name="qr_image"
                           class="form-control-file @error('qr_image') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">

                    @error('qr_image')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="form-group">
                    <label>Status Metode Pembayaran</label>
                    <select name="status" class="form-control" required>
                        <option value="active"
                            {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="inactive"
                            {{ old('status') == 'inactive' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('adminarum.payment_methods.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Metode
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
