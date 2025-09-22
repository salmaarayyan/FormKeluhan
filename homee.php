<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Commrel RU V Balikpapan - Form Keluhan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #f8f9fa;
            color: #181c26;
        }
        .navbar {
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .navbar-custom {
            background: linear-gradient(90deg, #1A4EB6 0%, #E7353F 100%);
        }
        .logo-bg {
            background: #f7f7f7;
            border-radius: 0 0 120px 0/0 0 120px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            min-width: 220px;
            min-height: 90px;
        }
        .navbar-brand {
            font-family: 'Poppins', Arial, sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: #fff !important;
            text-shadow: 0 2px 8px rgba(0,0,0,0.18);
            margin-left: 20px;
        }
        .navbar-custom .nav-link,
        .navbar-custom .navbar-text {
            font-family: 'Poppins', Arial, sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: #fff !important;
            text-shadow: 0 2px 8px rgba(0,0,0,0.18);
            transition: color 0.2s;
        }
        .navbar-custom .nav-link:hover {
            color: #ffd700 !important;
        }
        @media (max-width: 900px) {
            .logo-bg { min-height: 70px; min-width: 120px; }
            .navbar-nav { flex-wrap: nowrap !important; gap: 1.5rem !important; }
        }
        .hero-section {
            /* padding: 60px 0 40px 0;
            background: #f8f9fa; */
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
            /*font-size: 2.5rem;
            font-weight: 700;
            color: #1A4EB6;
            margin-bottom: 1rem;
            line-height: 1.2;*/
            font-size: 2rem;
            font-weight: 700;
        }
        .hero-desc {
            font-size: 1.2rem;
            /*color: #181c26;*/  
            margin-bottom: 2rem;
        }
        .btn-primary {
            background: #1A4EB6;
            border: none;
            font-weight: 600;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
        }
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #181c26;
            margin-bottom: 1.5rem;
        }
        .program-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 1.5rem 1rem;
            text-align: center;
        }
        .program-img {
            width: 100%;
            height: 120px;
            background: #e9ecef;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 2.5rem;
            color: #adb5bd;
        }
        .step-icon {
            font-size: 2rem;
            color: #1A4EB6;
            background: #e9ecef;
            border-radius: 12px;
            padding: 0.5rem 0.7rem;
            margin-bottom: 0.5rem;
        }
        .step-arrow {
            font-size: 1.5rem;
            color: #adb5bd;
            margin: 0 0.5rem;
        }
        .contact-icon {
            font-size: 1.2rem;
            color: #1A4EB6;
            margin-right: 0.5rem;
        }
        footer {
            background: #fff;
            padding: 20px 0;
            text-align: center;
            color: #6c757d;
            margin-top: 40px;
            font-size: 0.95rem;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom p-0">
        <div class="d-flex w-100 align-items-center">
            <!-- Logo Container Melengkung -->
            <div class="logo-bg d-flex align-items-center justify-content-center px-4 py-3">
                <img src="images/PTKPI.png" alt="Logo PT KPI" style="height:54px;">
            </div>
            <!-- Commrel -->
            <span class="navbar-brand ms-3 mb-0">
                    Commrel & CSR <br> <span style="font-weight: 500;">PT KPI RU V Balikpapan</span>
            </span>
            <!-- Menu Navbar -->
            <div class="flex-grow-1 d-flex justify-content-end pe-5">
                <ul class="navbar-nav flex-row flex-nowrap gap-3 ms-4">
                    <li class="nav-item"><a class="nav-link" href="#">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="form.php">Form Keluhan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section 
    <section class="hero">
        <div class="container"> 
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-title mb-3">Suara Anda,<br>Komitmen Kami</div>
                    <div class="hero-desc mb-4">
                        Kami hadir untuk mendengarkan aspirasi dan keluhan stakeholder.
                    </div>
                    <a href="form.php" class="btn btn-primary mb-3">Sampaikan Keluhan Sekarang</a>
                </div>
                <div class="col-lg-6">
                    <div class="program-img">
                        <img src="images/header.jpg" alt="Foto Kilang" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>
    </section>-->
    <section class="hero-section">
        <div class="hero-overlay">
            <div class="hero-title mb-3">Form Keluhan Stakeholder dan Masyarakat</div>
            <div class="hero-desc mb-4">
                Kami hadir untuk mendengarkan aspirasi dan keluhan stakeholder PT KPI RU V Balikpapan. <br> Setiap keluhan yang masuk akan kami proses dan tindak lanjuti sesuai prosedur yang berlaku.
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="form.php" class="btn btn-danger btn-custom">Sampaikan Keluhan Sekarang</a>
            </div>
        </div>
    </section>

    <!-- Tentang Kami -->
    <div class="container my-5">
        <div class="section-title">Tentang Kami</div>
        <div class="mb-3" style="font-size:1.08rem;">
            Commrel RU V Balikpapan berkomitmen untuk membangun hubungan baik dengan stakeholder melalui program sosial, lingkungan, dan keberlanjutan.
        </div>
        <a href="#" style="color:#1A4EB6;font-weight:500;text-decoration:none;">Baca Selengkapnya <i class="bi bi-arrow-right"></i></a>
    </div>

    <!-- Program -->
    <div class="container my-5">
        <div class="section-title">Program</div>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="program-card">
                    <div class="program-img"><i class="bi bi-image"></i></div>
                    <div class="fw-bold mb-1">Judul Program</div>
                    <div style="font-size:0.98rem;">Deskripsi singkat program</div>
                </div>
            </div>
            <div class="col">
                <div class="program-card">
                    <div class="program-img"><i class="bi bi-image"></i></div>
                    <div class="fw-bold mb-1">Judul Program</div>
                    <div style="font-size:0.98rem;">Deskripsi singkat program</div>
                </div>
            </div>
            <div class="col">
                <div class="program-card">
                    <div class="program-img"><i class="bi bi-image"></i></div>
                    <div class="fw-bold mb-1">Judul Program</div>
                    <div style="font-size:0.98rem;">Deskripsi singkat program</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagaimana Keluhan Ditangani -->
    <div class="container my-5">
        <div class="section-title">Bagaimana Keluhan Anda Ditangani?</div>
        <div class="d-flex flex-wrap align-items-center justify-content-center mb-3">
            <div class="text-center mx-2">
                <div class="step-icon"><i class="bi bi-file-earmark-text"></i></div>
                <div style="font-size:0.98rem;">1. Isi Form</div>
            </div>
            <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
            <div class="text-center mx-2">
                <div class="step-icon"><i class="bi bi-check2-circle"></i></div>
                <div style="font-size:0.98rem;">2. Verifikasi</div>
            </div>
            <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
            <div class="text-center mx-2">
                <div class="step-icon"><i class="bi bi-clipboard-check"></i></div>
                <div style="font-size:0.98rem;">3. Ditindaklanjuti</div>
            </div>
            <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
            <div class="text-center mx-2">
                <div class="step-icon"><i class="bi bi-chat-dots"></i></div>
                <div style="font-size:0.98rem;">4. Feedback</div>
            </div>
        </div>
    </div>

    <!-- Kontak -->
    <div class="container my-5">
        <div class="section-title">Kontak</div>
        <div class="d-flex flex-wrap gap-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-geo-alt contact-icon"></i>
                <span>Alamat Kantor</span>
            </div>
            <div class="d-flex align-items-center">
                <i class="bi bi-telephone contact-icon"></i>
                <span>Hotline</span>
            </div>
        </div>
    </div>

    <footer>
        &copy; <?php echo date('Y'); ?> Commrel RU V Balikpapan. All rights reserved.
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>