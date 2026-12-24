
<div class="container-fluid">

    <div class="mb-4">
        <h4>Edit Metode Pembayaran</h4>
        <p class="text-muted">
            Perbarui informasi rekening atau metode pembayaran.
        </p>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('adminarum.payment_methods.update', $paymentMethod->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Metode Pembayaran</label>
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $paymentMethod->name) }}"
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
                           value="{{ old('bank_name', $paymentMethod->bank_name) }}"
                           placeholder="Nama bank jika tersedia">
                </div>

                <div class="form-group">
                    <label>Nomor Rekening / Nomor Akun</label>
                    <input type="text"
                           name="account_number"
                           class="form-control"
                           value="{{ old('account_number', $paymentMethod->account_number) }}">
                </div>

                <div class="form-group">
                    <label>Nama Pemilik Rekening / Akun</label>
                    <input type="text"
                           name="account_name"
                           class="form-control"
                           value="{{ old('account_name', $paymentMethod->account_name) }}">
                </div>

                <div class="form-group">
                    <label>Petunjuk Pembayaran</label>
                    <textarea name="instructions"
                              rows="4"
                              class="form-control">{{ old('instructions', $paymentMethod->instructions) }}</textarea>
                </div>

                <div class="form-group">
                    <label>QR Code Saat Ini</label>

                    @if($paymentMethod->qr_image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $paymentMethod->qr_image) }}"
                                 alt="QR {{ $paymentMethod->name }}"
                                 width="150"
                                 class="img-thumbnail">
                        </div>
                    @else
                        <p class="text-muted">
                            Belum ada gambar QR Code.
                        </p>
                    @endif
                </div>

                <div class="form-group">
                    <label>Ganti QR Code</label>
                    <input type="file"
                           name="qr_image"
                           class="form-control-file @error('qr_image') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp">

                    @error('qr_image')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="form-group">
                    <label>Status Metode Pembayaran</label>
                    <select name="status" class="form-control" required>
                        <option value="active"
                            {{ old('status', $paymentMethod->status) == 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="inactive"
                            {{ old('status', $paymentMethod->status) == 'inactive' ? 'selected' : '' }}>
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
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
