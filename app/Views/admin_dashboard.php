<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Admin Dashboard - Honda Showroom</title>
    <style>
        body { background-color: #f8f9fa; color: #333; }
        .navbar { border-bottom: 3px solid #e60012; }
        .card-table { border-radius: 25px; overflow: hidden; border: none; }
        .btn-rounded { border-radius: 50px; }
        .table thead { background-color: #333; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white py-3 mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">ADMIN <span class="text-danger">PANEL</span></a>
        <div class="d-flex">
            <a href="/logout" class="btn btn-danger btn-sm rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Manajemen Kendaraan</h3>
        <button class="btn btn-danger btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Kendaraan</button>
    </div>

    <div class="card card-table shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="text-center">
                    <tr>
                        <th class="py-3">FOTO</th>
                        <th>NAMA KENDARAAN</th>
                        <th>HARGA</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php foreach($kendaraan as $item): ?>
                    <tr>
                        <td class="py-3"><img src="/uploads/<?= $item['foto'] ?>" width="100" class="rounded-3" style="object-fit: cover; height: 60px;"></td>
                        <td class="fw-bold"><?= $item['nama'] ?></td>
                        <td class="text-danger fw-bold">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td>
                            <a href="/admin/hapus/<?= $item['id'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Kendaraan -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="/admin/tambah" method="post" enctype="multipart/form-data" class="modal-content rounded-4 border-0 p-4">
            <h4 class="fw-bold mb-3">Tambah Kendaraan</h4>
            <input type="text" name="nama" class="form-control mb-3 rounded-pill" placeholder="Nama Mobil" required>
            <input type="number" name="harga" class="form-control mb-3 rounded-pill" placeholder="Harga" required>
            <textarea name="deskripsi" class="form-control mb-3 rounded-4" placeholder="Deskripsi" rows="3"></textarea>
            <div class="mb-3">
                <label class="small text-muted ms-2">Foto Mobil</label>
                <input type="file" name="foto" class="form-control rounded-pill" required>
            </div>
            <button type="submit" class="btn btn-danger w-100 rounded-pill mt-2">SIMPAN DATA</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>