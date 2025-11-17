<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #eef2f7; }
        .card { border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .header-title {
            background: linear-gradient(135deg, #f6c23e, #fd7e14);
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
        <h3 class="m-0"><i class="bi bi-pencil"></i> Edit Buku</h3>
    </div>

    <a href="/buku" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>

    <div class="card p-4">

        <form action="/buku/update/<?= $book['id'] ?>" method="POST">

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" value="<?= $book['judul'] ?>">
                </div>

                <div class="col-md-6">
                    <label>Penulis</label>
                    <input type="text" name="penulis" class="form-control" value="<?= $book['penulis'] ?>">
                </div>

                <div class="col-md-4">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" value="<?= $book['penerbit'] ?>">
                </div>

                <div class="col-md-4">
                    <label>Tahun</label>
                    <input type="number" name="tahun" class="form-control" value="<?= $book['tahun'] ?>">
                </div>

                <div class="col-md-4">
                    <label>Halaman</label>
                    <input type="number" name="halaman" class="form-control" value="<?= $book['halaman'] ?>">
                </div>

                <div class="col-md-6">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="<?= $book['kategori'] ?>">
                </div>

                <div class="col-md-6">
                    <label>ISBN</label>
                    <input type="text" name="isbn" class="form-control" value="<?= $book['isbn'] ?>">
                </div>

                <div class="col-md-6">
                    <label>Status</label>
                    <select class="form-select" name="status">
                        <option value="Tersedia" <?= $book['status']=="Tersedia"?"selected":"" ?>>Tersedia</option>
                        <option value="Dipinjam" <?= $book['status']=="Dipinjam"?"selected":"" ?>>Dipinjam</option>
                    </select>
                </div>

            </div>

            <button class="btn btn-warning mt-4">
                <i class="bi bi-pencil-square"></i> Update Buku
            </button>

        </form>

    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
