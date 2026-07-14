<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LabQR Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="wrapper">

    <!-- Sidebar -->

    <div class="sidebar">

        <h2>LabQR</h2>

        <ul>

            <li><a href="#">🏠 Dashboard</a></li>

            <li><a href="data_sampel.phps">🧪 Data Sampel</a></li>

            <li><a href="#">🔬 Data Uji Kepekaan</a></li>

            <li><a href="qr_barcode.php">📱 QR-Barcode</a></li>

            <li><a href="#">📋 Riwayat Input</a></li>

            <li><a href="#">🚪 Logout</a></li>

        </ul>

    </div>

    <!-- Content -->

    <div class="content">

        <h1>Dashboard Admin</h1>

        <div class="row mt-4">

            <div class="col-md-3">

                <div class="card blue">

                    <h4>Jumlah Sampel Uji</h4>

                    <h2>10</h2>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card green">

                    <h4>Data Uji Kepekaan</h4>

                    <h2>25</h2>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card yellow">

                    <h4>QR-Barcode Aktif</h4>

                    <h2>5</h2>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card orange">

                    <h4>Riwayat Input Data</h4>

                    <ul>

                        <li>Data 1 - 12 Jan 2026</li>

                        <li>Data 2 - 12 Jan 2026</li>

                        <li>Data 3 - 13 Jan 2026</li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>