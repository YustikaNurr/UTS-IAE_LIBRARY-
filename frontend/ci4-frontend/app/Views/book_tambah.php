<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #eef2f7; }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .header-title {
            background: linear-gradient(135deg, #1cc88a, #36b9cc);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
    </style>
</head>

<body>

<div class="container my-5">

    <div class="header-title">
        <h3 class="m-0"><i class="bi bi-plus-circle"></i> Tambah Buku Baru</h3>
    </div>

    <a href="/buku" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="card p-4">
        <form action="/buku/simpan" method="POST">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Halaman</label>
                    <input type="number" name="halaman" class="form-control">
                </div>

                <div class="col-md-6">
                    <label> Kategori </label>
                    <input type="text" name="kategori" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>ISBN</label>
                    <input type="text" name="isbn" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Dipinjam">Dipinjam</option>
                    </select>
                </div>

            </div>

            <button class="btn btn-success mt-4">
                <i class="bi bi-check-circle"></i> Simpan Buku
            </button>

        </form>
    </div>

</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
