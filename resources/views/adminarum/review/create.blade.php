<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Review</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.review.index') }}">Manajemen Review</a>
                        </li>
                        <li class="breadcrumb-item active">Tambah Review</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-primary">

                <div class="card-header">
                    <h3 class="card-title">Form Tambah Review</h3>
                </div>

                <form action="{{ route('adminarum.review.store') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        <div class="form-group">
                            <label>Nama Pelanggan</label>
                            <input type="text"
                                   name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Masukkan nama pelanggan"
                                   value="{{ old('nama') }}">

                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Keterangan Review</label>
                            <textarea name="keterangan"
                                      rows="5"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Masukkan keterangan review">{{ old('keterangan') }}</textarea>

                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Rating</label>
                            <select name="rating"
                                    class="form-control @error('rating') is-invalid @enderror">
                                <option value="">Pilih Rating</option>

                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}"
                                        {{ old('rating') == $i ? 'selected' : '' }}>
                                        {{ $i }} Bintang
                                    </option>
                                @endfor
                            </select>

                            @error('rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Review
                        </button>

                        <a href="{{ route('adminarum.review.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </section>
</div>