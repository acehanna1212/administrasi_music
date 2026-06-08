<?php

session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['email'])){

    header("Location: ../auth/login.php");
    exit;
}

// JOIN pembayaran + siswa
$sql = "SELECT
            p.id_pembayaran,
            s.nama AS nama_siswa,
            p.jumlah,
            TO_CHAR(p.tanggal_bayar, 'DD-MM-YYYY') AS tanggal_bayar,
            p.status

        FROM pembayaran p

        JOIN siswa s
        ON p.id_siswa = s.id_siswa

        ORDER BY p.id_pembayaran DESC";

$parse = oci_parse($conn, $sql);

oci_execute($parse);

$no = 1;

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Data Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
          
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet"
          href="../assets/css/style.css">

            <style>

.main{
    margin-left:0 !important;
    width:100% !important;
    padding:100px 30px 30px !important;
}

.topbar{
    left:0 !important;
    width:100% !important;
}
</style>
</head>
<body>

<div class="main">

    <div class="topbar">
 <a href="dashboard.php" class="home-btn">
        <i class="fa-solid fa-house"></i>
    </a>
        <h4>Data Pembayaran</h4>

        <a href="tambah_pembayaran.php"
           class="btn-save">

            + Tambah Pembayaran

        </a>

    </div>

    <div class="card p-4 border-0 shadow-sm rounded-4">

        <table class="table table-hover">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Siswa</th>
                    <th>Jumlah</th>
                    <th>Tanggal Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row = oci_fetch_array($parse, OCI_ASSOC)) { ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $row['NAMA_SISWA']; ?></td>

                    <td>Rp <?= number_format($row['JUMLAH']); ?></td>

                    <td><?= $row['TANGGAL_BAYAR']; ?></td>

                    <td>

                        <?php if($row['STATUS'] == 'Lunas') { ?>

                            <span class="badge bg-success">

                                Lunas

                            </span>

                        <?php } else { ?>

                            <span class="badge bg-danger">

                                Belum Lunas

                            </span>

                        <?php } ?>

                    </td>

                    <td>

                        <a href="edit_pembayaran.php?id=<?= $row['ID_PEMBAYARAN']; ?>"
                           class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="hapus_pembayaran.php?id=<?= $row['ID_PEMBAYARAN']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus pembayaran?')">

                            Hapus

                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>