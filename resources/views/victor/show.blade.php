<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Victor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: lightcoral">
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <a href="{{ route('victor.index') }}" class="btn btn-secondary mb-3">Kembali</a>
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h3 class="card-title">Detail Data</h3>
                        <div class="row">
                            <div class="col-md-4">
                                <img src="{{ asset('storage/victor/' . $victor->gambar) }}" class="img-fluid rounded" style="width: 100%; max-height: 300px; object-fit: cover;">
                            </div>
                            <div class="col-md-8">
                                <table class="table">
                                    <tr>
                                        <th>Nama</th>
                                        <td>{{ $victor->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th>Deskripsi</th>
                                        <td>{!! $victor->deskripsi !!}</td>
                                    </tr>
                                    <tr>
                                        <th>Harga</th>
                                        <td>Rp {{ number_format($victor->harga, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Stok</th>
                                        <td>{{ $victor->stok }}</td>
                                    </tr>
                                </table>
                                <a href="{{ route('victor.edit', $victor->id) }}" class="btn btn-primary me-2">Edit</a>
                                <a href="{{ route('victor.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
