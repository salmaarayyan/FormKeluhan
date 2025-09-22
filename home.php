<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang - Form Keluhan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #f8f9fa;
        }
        .navbar-brand {
            font-size: 0.85rem;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3), 0 1px 2px rgba(0,0,0,0.2);
        }
        .navbar-custom .nav-link,
        .navbar-custom .navbar-text {
            font-size: 0.85rem;
        }
        .navbar-custom {
            background: linear-gradient(90deg, #1A4EB6, #E7353F 100%);
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link,
        .navbar-custom .navbar-text {
            color: #fff;
        }
        .hero-section {
            position: relative;
            background: url('https://kpb.pertamina.com/storage/images/about-us/comp-profile/header.jpg') center center/cover no-repeat;
            min-height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3), 0 1px 2px rgba(0,0,0,0.2);
        }
        .hero-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            padding: 0 20px;
        }
        .hero-title {
            font-size: 2rem;
            font-weight: 700;
        }
        .hero-desc {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        .btn-custom {
            font-weight: 600;
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            border-radius: 30px;
        }
        .btn-danger {
            background: #d32f2f;
            border: none;
        }
        .btn-outline-light {
            border: 2px solid #fff;
            color: #fff;
        }
        .btn-outline-light:hover {
            background: #fff;
            color: #181c26;
        }
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            .hero-section {
                min-height: 300px;
            }
        }
        .icon-shadow {
            text-shadow: 0 2px 8px rgba(0,0,0,0.3), 0 1px 2px rgba(0,0,0,0.2);
        }
        footer {
            background: #f8f9fa;
            padding: 20px 0;
            text-align: center;
            color: #6c757d;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Commrel & CSR PT KPI RU V Balikpapan</a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="#" class="text-white fs-4"><i class="bi bi-whatsapp icon-shadow"></i></a>
                <a href="#" class="text-white fs-4"><i class="bi bi-instagram icon-shadow"></i></a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay">
            <div class="hero-title mb-3">Form Keluhan stakeholder dan masyarakat <br> Communication, Relation & CSR PT KPI RU V Balikpapan</div>
            <div class="hero-desc mb-4">
                Website ini dibuat untuk menampung keluhan, saran, dan masukan dari masyarakat atau stakeholder terkait layanan dan aktivitas PT KPI RU V Balikpapan. Setiap keluhan yang masuk akan kami proses dan tindak lanjuti sesuai prosedur yang berlaku.
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="form.php" class="btn btn-danger btn-custom">Isi Form Keluhan</a>
                <a href="#galeri" class="btn btn-outline-light btn-custom">Galeri Kegiatan</a>
            </div>
        </div>
    </section>

    <!-- Galeri Kegiatan -->
    <div class="container my-5" id="galeri">
        <h2 class="mb-4 text-center">Galeri Kegiatan</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="images/form1.jpg" class="card-img-top" alt="Kegiatan 1">
                    <div class="card-body text-center">
                        <h5 class="card-title"><b>Kegiatan Sosialisasi</b></h5>
                        <p class="card-text">Sosialisasi program pengelolaan sampah kepada masyarakat sekitar.</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="images/form2.jpg" class="card-img-top" alt="Kegiatan 2">
                    <div class="card-body text-center">
                        <h5 class="card-title"><b>Pemberdayaan Masyarakat</b></h5>
                        <p class="card-text">Kegiatan pemberdayaan mitra binaan PT KPI RU V Balikpapan melalui <i> urban farming.</i></p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="images/form3.jpg" class="card-img-top" alt="Kegiatan 3">
                    <div class="card-body text-center">
                        <h5 class="card-title"><b>Benchmarking</b></h5>
                        <p class="card-text">Kegiatan benchmarking untuk meningkatkan kualitas program TJSL PT KPI RU V Balikpapan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        &copy; <?php echo date('Y'); ?> Communication, Relation & CSR PT KPI RU V Balikpapan. All rights reserved.
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>