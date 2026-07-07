<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Adib Showroom</title>
    <style>
        body { background-color: #ffffff; color: #333; font-family: sans-serif; }
        .navbar { border-bottom: 3px solid #e60012; }
        .hero-section {
            width: 100%; height: 450px;
            background-image: url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=2000');
            background-size: cover; background-position: center;
            display: flex; align-items: center; position: relative;
        }
        .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255, 255, 255, 0.5); }
        .hero-content { position: relative; z-index: 1; padding-left: 10%; }
        
        .rounded-4 { border-radius: 20px !important; }
        .card { transition: 0.3s; }
        .card:hover { transform: translateY(-10px); }
        .btn-rounded { border-radius: 50px; }
        /* Tombol Merah WhatsApp */
        .btn-wa { background-color: #e60012; color: white; }
        .btn-wa:hover { background-color: #cc000f; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">ADIB <span class="text-danger">SHOWROOM</span></a>
        <a href="/logout" class="btn btn-outline-danger btn-sm rounded-pill">Logout</a>
    </div>
</nav>

<header class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content col-md-5">
        <h1 class="fw-bold display-4 text-dark">The Power of Dreams</h1>
        <p class="lead text-dark">Dapatkan penawaran terbaik untuk mobil impian Anda.</p>
        <button class="btn btn-danger btn-lg px-4 rounded-pill">LIHAT KOLEKSI</button>
    </div>
</header>

<div class="container my-5">
    <h2 class="text-center mb-5 fw-bold">Daftar Kendaraan</h2>
    <div class="row">
        <?php foreach($kendaraan as $item): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="/uploads/<?= $item['foto'] ?>" class="card-img-top" height="220" style="object-fit: cover;">
                <div class="modal-body p-4">
                    <h5 class="card-title fw-bold"><?= $item['nama'] ?></h5>
                    <p class="text-danger fw-bold fs-5">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                    
                    <button class="btn btn-danger w-100 btn-rounded mb-2" data-bs-toggle="modal" data-bs-target="#detailModal<?= $item['id'] ?>">Lihat Detail</button>
                    
                    <?php if(session()->get('role') == 'admin'): ?>
                        <a href="/admin/hapus/<?= $item['id'] ?>" class="btn btn-outline-danger w-100 btn-rounded" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="modal fade" id="detailModal<?= $item['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <img src="/uploads/<?= $item['foto'] ?>" class="img-fluid w-100 h-100" style="border-radius: 20px 0 0 20px; object-fit: cover;">
                        </div>
                        <div class="col-md-6">
                            <div class="p-5">
                                <h2 class="fw-bold"><?= $item['nama'] ?></h2>
                                <p class="text-danger fs-3 fw-bold mb-3">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                                <p class="text-muted"><?= $item['deskripsi'] ?></p>
                                
                                <div class="d-grid gap-2 mt-4">
                                    <a href="https://wa.me/6281234567890?text=Halo, saya tertarik dengan mobil <?= $item['nama'] ?>" 
                                       target="_blank" class="btn btn-wa btn-lg btn-rounded">
                                       Pesan via WhatsApp
                                    </a>
                                    <button type="button" class="btn btn-light btn-lg btn-rounded" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>