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

    <meta charset="UTF-8">

    <title>Data Jadwal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="sidebar">

    <h2>ADMIN BASE</h2>

    <div class="menu">

        <a href="dashboard.php">

            <i class="fa-solid fa-house"></i>

            <span>Dashboard</span>

        </a>

        <a href="jadwal.php">

            <i class="fa-solid fa-calendar"></i>

            <span>Jadwal</span>

        </a>

    </div>

</div>

<div class="main">

    <div class="topbar">

        <h4>Data Jadwal</h4>

        <a href="tambah_jadwal.php"
           class="btn-save text-decoration-none">

            + Tambah Jadwal

        </a>

    </div>

    <div class="card p-4 border-0 shadow-sm rounded-4">

        <table class="table table-hover">

            <thead>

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

                    <td><?= $no++; ?></td>

                    <td><?= $row['NAMA_SISWA']; ?></td>

                    <td><?= $row['NAMA_INSTRUKTUR']; ?></td>

                    <td><?= $row['INSTRUMENT']; ?></td>

                    <td><?= $row['TANGGAL']; ?></td>

                    <td><?= $row['JAM']; ?></td>

                    <td>

                        <td>

    <a href="edit_jadwal.php?id=<?= $row['ID_JADWAL']; ?>"
       class="btn btn-warning btn-sm">

        Edit

    </a>

    <a href="hapus_jadwal.php?id=<?= $row['ID_JADWAL']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin menghapus jadwal ini?')">

        Hapus

    </a>

</td>
                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>