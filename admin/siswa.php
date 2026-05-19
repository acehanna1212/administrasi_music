<?php

session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['email'])){

    header("Location: ../auth/login.php");
    exit;
}

$sql = "SELECT * FROM siswa ORDER BY id_siswa DESC";

$parse = oci_parse($conn, $sql);

oci_execute($parse);

// NOMOR URUT
$no = 1;

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Data Siswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="sidebar">

    <h2>ADMIN BASE</h2>

    <div class="menu">

        <a href="dashboard.php">

            <i class="fa-solid fa-house"></i>

            Dashboard

        </a>

        <a href="siswa.php">

            <i class="fa-solid fa-users"></i>

            Data Siswa

        </a>

    </div>

</div>

<div class="main">

    <div class="topbar">

        <h4>Data Siswa</h4>

        <a href="tambah_siswa.php"
           class="btn-save text-decoration-none">

           + Tambah Siswa

        </a>

    </div>

    <div class="card p-4 border-0 shadow-sm rounded-4">

        <table class="table table-hover">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row = oci_fetch_array($parse, OCI_ASSOC)) { ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $row['NAMA']; ?></td>

                    <td><?= $row['ALAMAT']; ?></td>

                    <td><?= $row['NO_HP']; ?></td>

                    <td>

                        <a href="edit_siswa.php?id=<?= $row['ID_SISWA']; ?>"
                           class="btn btn-warning btn-sm">

                           Edit

                        </a>

                        <a href="hapus_siswa.php?id=<?= $row['ID_SISWA']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data?')">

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