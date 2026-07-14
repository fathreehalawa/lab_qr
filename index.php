<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabQR | Laboratory Information System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            font-family:Arial, Helvetica, sans-serif;
            background:#f8f9fa;
        }

        .navbar{
            background:#0d6efd;
        }

        .navbar-brand,
        .nav-link{
            color:white !important;
        }

        .hero{
            height:90vh;
            display:flex;
            align-items:center;
            background:linear-gradient(rgba(13,110,253,.85), rgba(13,110,253,.85)),
            url("assets/img/usm.jpg");
            background-size:cover;
            background-position:center;
            color:white;
        }

        .hero h1{
            font-size:50px;
            font-weight:bold;
        }

        .hero p{
            font-size:20px;
            margin-top:20px;
        }

        .section{
            padding:70px 0;
        }

        .card{
            border:none;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        }

        footer{
            background:#212529;
            color:white;
            text-align:center;
            padding:20px;
        }
    </style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand fw-bold" href="#">LabQR</a>

<button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="#tentang">Tentang</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#fitur">Fitur</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#kontak">Kontak</a>
</li>

<li class="nav-item ms-3">

<a href="login.php" class="btn btn-light">

Login

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- Hero -->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-md-7">

<h1>LabQR</h1>

<h4>Laboratory Information System</h4>

<p>

Sistem Digital Berbasis QR-Barcode untuk Integrasi Data
Uji Kepekaan Antimikroba pada Laboratorium Mikrobiologi Pendidikan.

</p>

<a href="login.php" class="btn btn-warning btn-lg mt-3">

Login ke Sistem

</a>

</div>

<div class="col-md-5 text-center">

<img src="-"
width="300">

</div>

</div>

</div>

</section>

<!-- Tentang -->

<section id="tentang" class="section">

<div class="container">

<h2 class="text-center mb-5">

Tentang LabQR

</h2>

<p class="text-center">

LabQR merupakan sistem informasi laboratorium yang
dikembangkan untuk membantu pengelolaan data sampel,
hasil uji kepekaan antimikroba, serta integrasi QR-Barcode
dalam Laboratorium Mikrobiologi Pendidikan.

</p>

</div>

</section>

<!-- Fitur -->

<section id="fitur" class="section bg-light">

<div class="container">

<h2 class="text-center mb-5">

Fitur Utama

</h2>

<div class="row">

<div class="col-md-4">

<div class="card p-4 text-center">

<h4>🧪</h4>

<h5>Registrasi Sampel</h5>

<p>Mengelola data sampel laboratorium.</p>

</div>

</div>

<div class="col-md-4">

<div class="card p-4 text-center">

<h4>🔬</h4>

<h5>Uji Kepekaan</h5>

<p>Pencatatan hasil AST secara digital.</p>

</div>

</div>

<div class="col-md-4">

<div class="card p-4 text-center">

<h4>📱</h4>

<h5>QR Barcode</h5>

<p>Identifikasi sampel menggunakan QR Code.</p>

</div>

</div>

</div>

</div>

</section>

<!-- Kontak -->

<section id="kontak" class="section">

<div class="container text-center">

<h2>Kontak</h2>

<p>

Laboratorium Mikrobiologi<br>

Universitas Sari Mutiara Indonesia

</p>


</div>

</section>

<footer>

© 2026 LabQR - Laboratory Information System

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>