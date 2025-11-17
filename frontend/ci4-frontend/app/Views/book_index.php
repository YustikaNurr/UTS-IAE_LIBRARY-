<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2f5f9;
        }
        .header-box {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .table thead {
            background: #4e73df;
            color: white;
        }
        .btn-add {
            box-shadow: 0 4px 8px rgba(78,115,223,0.4);
        }
        .badge-status {
            padding: 6px 10px;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="container my-5">

    <div class="header-box mb-4 d-flex justify-content-between align-items-center">
        <h3 class="m-0"><i class="bi bi-journal-bookmark"></i> Daftar Buku</h3>
        <a href="/buku/tambah" class="btn btn-light btn-add">
            <i class="bi bi-plus-circle"></i> Tambah Buku
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Halaman</th>
                        <th>Kategori</th>
                        <th>ISBN</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($books as $row): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><strong><?= $row['judul'] ?></strong></td>
                        <td><?= $row['penulis'] ?></td>
                        <td><?= $row['penerbit'] ?></td>
                        <td><?= $row['tahun'] ?></td>
                        <td><?= $row['halaman'] ?></td>
                        <td><span class="badge text-bg-primary"><?= $row['kategori'] ?></span></td>
                        <td><?= $row['isbn'] ?></td>

                        <td>
                            <?php if ($row['status'] == "Tersedia"): ?>
                                <span class="badge bg-success badge-status">Tersedia</span>
                            <?php else: ?>
                                <span class="badge bg-danger badge-status">Dipinjam</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a href="/buku/edit/<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="/buku/hapus/<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

<!-- BOOTSTRAP ICON -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

</body>
</html>
