<?php
require 'vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;

$id = "";
$nama = "";
$keterangan = "";
$qrImage = "";

if (isset($_POST['generate'])) {

    $id = trim($_POST['id']);
    $nama = trim($_POST['nama']);
    $keterangan = trim($_POST['keterangan']);

    // Data yang disimpan pada QR Code
    $data = "ID Sampel : ".$id."\n";
    $data .= "Nama Sampel : ".$nama."\n";
    $data .= "Keterangan : ".$keterangan;

    $result = Builder::create()
        ->data($data)
        ->size(300)
        ->margin(10)
        ->build();

    $qrImage = base64_encode($result->getString());
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Generate QR Code Sampel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="card shadow qr-card">

    <a href="index.php" class="close-btn" title="Kembali ke Dashboard">
        <i class="bi bi-x-lg"></i>
    </a>

    <div class="text-center mb-4">

        <h2 class="fw-bold text-primary">
            Generate QR Code
        </h2>

        <p class="text-secondary mb-0">
            Laboratory Information System
        </p>

    </div>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">ID Sampel</label>
            <input
                type="text"
                name="id"
                class="form-control"
                required
                value="<?= htmlspecialchars($id) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Sampel</label>
            <input
                type="text"
                name="nama"
                class="form-control"
                required
                value="<?= htmlspecialchars($nama) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan Sampel</label>
            <textarea
                name="keterangan"
                class="form-control"
                rows="3"
                required><?= htmlspecialchars($keterangan) ?></textarea>
        </div>

        <div class="d-flex gap-2">

            <button
                type="submit"
                name="generate"
                class="btn btn-success">
                Generate QR Code
            </button>

            <a
                href="qr_barcode.php"
                class="btn btn-secondary">
                Reset
            </a>

        </div>

    </form>

    <?php if($qrImage!=""){ ?>

    <div class="qrcode">

        <hr>

        <h5>QR Code Berhasil Dibuat</h5>

        <img src="data:image/png;base64,<?= $qrImage ?>">

        <table class="table table-bordered mt-4">

            <tr>
                <th width="200">ID Sampel</th>
                <td><?= htmlspecialchars($id) ?></td>
            </tr>

            <tr>
                <th>Nama Sampel</th>
                <td><?= htmlspecialchars($nama) ?></td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td><?= htmlspecialchars($keterangan) ?></td>
            </tr>

        </table>

    </div>

    <?php } ?>

</div>

</div>

</body>

</html>