<?php
session_start();

include '../config/koneksi.php';

// cek login admin
if(!isset($_SESSION['email'])){
    header("Location: ../auth/login.php");
    exit;
}

// ambil semua jadwal (admin view)
$sql = "SELECT
            j.id_jadwal,
            s.nama AS nama_siswa,
            i.nama AS nama_instruktur,
            j.instrument,
            TO_CHAR(j.tanggal,'DD-MM-YYYY') AS tanggal,
            j.jam

        FROM jadwal j

        JOIN siswa s
        ON j.id_siswa = s.id_siswa

        JOIN instruktur i
        ON j.id_instruktur = i.id_instruktur

        ORDER BY j.id_jadwal DESC";

$parse = oci_parse($conn, $sql);

oci_execute($parse);

$no = 1;
?>


<!DOCTYPE html>
<html lang="en">
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">

    <title>Data Jadwal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet"
          href="../assets/css/style.css">

  <style>
/* KHUSUS HALAMAN JADWAL */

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

        <h4>Data Jadwal</h4>

        <a href="tambah_jadwal.php"
           class="btn-save">
            + Tambah Jadwal
        </a>

    </div>
<div class="card p-4 border-0 shadow-sm rounded-4">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Instruktur</th>
                    <th>Instrument</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

            <?php while($row = oci_fetch_array($parse, OCI_ASSOC)) { ?>

                <tr>

                    <td data-label="No">
                        <?= $no++; ?>
                    </td>

                    <td data-label="Siswa">
                        <?= $row['NAMA_SISWA']; ?>
                    </td>

                    <td data-label="Instruktur">
                        <?= $row['NAMA_INSTRUKTUR']; ?>
                    </td>

                    <td data-label="Instrument">
                        <?= $row['INSTRUMENT']; ?>
                    </td>

                    <td data-label="Tanggal">
                        <?= $row['TANGGAL']; ?>
                    </td>

                    <td data-label="Jam">
                        <?= $row['JAM']; ?>
                    </td>

                    <td data-label="">

                        <div class="btn-action">

                            <a href="edit_jadwal.php?id=<?= $row['ID_JADWAL']; ?>"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>

                            <a href="hapus_jadwal.php?id=<?= $row['ID_JADWAL']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                               Hapus
                            </a>

                        </div>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>