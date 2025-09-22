<?php
include 'koneksi.php';

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $conn->real_escape_string($_POST["nama"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $keluhan = $conn->real_escape_string($_POST["keluhan"]);

    $sql = "INSERT INTO keluhan (nama, email, keluhan) VALUES ('$nama', '$email', '$keluhan')";
    if ($conn->query($sql) === TRUE) {
        $pesan = "<div class='alert alert-success'>Keluhan berhasil dikirim!</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Keluhan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
        }
        .hero-img {
            background: url('https://kpb.pertamina.com/storage/images/about-us/comp-profile/header.jpg') center center/cover no-repeat;
            min-height: 300px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-overlay {
            background: rgba(0,0,0,0.5);
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #fff;
            text-align: center;
        }
        .hero-title {
            font-size: 3rem;
            font-weight: 700;
        }
        footer {
            background: #f8f9fa;
            padding: 20px 0;
            text-align: center;
            margin-top: 40px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-img mb-4">
        <div class="hero-overlay">
            <h1 class="hero-title mb-6">Form Keluhan Stakeholder dan Masyarakat</h1>
            <p class="lead">Sampaikan keluhan Anda, kami siap membantu!</p>
        </div>
    </section>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-lg-7 col-md-9">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                <h2 class="mb-4 text-center fw-bold" style="letter-spacing:1px;">
                    Form Keluhan
                </h2>
                <?php echo $pesan; ?>
                <form method="post" action="">
                    <div class="mb-4">
                        <label for="nama" class="form-label fw-semibold">Nama Pelapor</label>
                        <input type="text" id="nama" name="nama" class="form-control rounded-pill px-4 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label for="alamat" class="form-label fw-semibold">Alamat Pelapor</label>
                        <input type="text" id="alamat" name="alamat" class="form-control rounded-pill px-4 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label for="telepon" class="form-label fw-semibold">Telepon</label>
                        <input type="text" id="telepon" name="telepon" class="form-control rounded-pill px-4 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label for="bentuk_laporan" class="form-label fw-semibold">Bentuk Laporan</label>
                        <textarea id="bentuk_laporan" name="bentuk_laporan" rows="4" class="form-control rounded-4 px-4 py-2" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow">
                        Kirim Keluhan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    .card {
        background: rgba(255,255,255,0.97);
        border-radius: 1.5rem;
    }
    .form-label {
        font-size: 1.05rem;
        color: #222;
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.15rem rgba(13,110,253,.15);
    }
    .btn-primary {
        background: linear-gradient(90deg, #d32f2f 60%, #e7353f 100%);
        border: none;
        transition: 0.2s;
    }
    .btn-primary:hover {
        background: linear-gradient(90deg, #e7353f 0%, #d32f2f 100%);
        box-shadow: 0 4px 16px rgba(13,110,253,.15);
    }
</style>

<!-- Footer -->
    <footer>
        &copy; <?php echo date('Y'); ?> Commrel Pertamina RU V. All rights reserved.
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>