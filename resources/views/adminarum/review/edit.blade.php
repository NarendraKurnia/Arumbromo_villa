<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Detail Review</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.review.index') }}">Manajemen Review</a>
                        </li>
                        <li class="breadcrumb-item active">Detail Review</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-info">

                <div class="card-header">
                    <h3 class="card-title">Informasi Review Pelanggan</h3>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <tr>
                            <th width="25%">ID Review</th>
                            <td>{{ $review->id_review }}</td>
                        </tr>

                        <tr>
                            <th>Nama Pelanggan</th>
                            <td>{{ $review->nama }}</td>
                        </tr>

                        <tr>
                            <th>Keterangan Review</th>
                            <td>{{ $review->keterangan }}</td>
                        </tr>

                        <tr>
                            <th>Rating</th>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="fas fa-star text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor

                                <strong>({{ $review->rating }}/5)</strong>
                            </td>
                        </tr>

                        <tr>
                            <th>Tanggal Review</th>
                            <td>
                                {{ date('d-m-Y H:i:s', strtotime($review->created_at)) }}
                            </td>
                        </tr>

                    </table>

                </div>

                <div class="card-footer">

                    <a href="{{ route('adminarum.review.edit', $review->id_review) }}"
                       class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Review
                    </a>

                    <a href="{{ route('adminarum.review.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </div>

        </div>
    </section>
</div>