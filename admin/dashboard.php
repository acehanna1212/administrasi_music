<?php

session_start();

include '../config/koneksi.php';

// cek login
if(!isset($_SESSION['email'])){

    header("Location: ../auth/login.php");
    exit;
}

// cek role
if($_SESSION['role'] != 'admin'){

    echo "Akses ditolak";
    exit;
}


// =======================
// TOTAL SISWA
// =======================

$q_siswa = oci_parse($conn,
"SELECT COUNT(*) AS TOTAL FROM siswa");

oci_execute($q_siswa);

$d_siswa = oci_fetch_array($q_siswa, OCI_ASSOC);

$total_siswa = $d_siswa['TOTAL'];


// =======================
// TOTAL INSTRUKTUR
// =======================

$q_instruktur = oci_parse($conn,
"SELECT COUNT(*) AS TOTAL FROM instruktur");

oci_execute($q_instruktur);

$d_instruktur = oci_fetch_array($q_instruktur, OCI_ASSOC);

$total_instruktur = $d_instruktur['TOTAL'];


// =======================
// TOTAL JADWAL
// =======================

$q_jadwal = oci_parse($conn,
"SELECT COUNT(*) AS TOTAL FROM jadwal");

oci_execute($q_jadwal);

$d_jadwal = oci_fetch_array($q_jadwal, OCI_ASSOC);

$total_jadwal = $d_jadwal['TOTAL'];


// =======================
// TOTAL PEMBAYARAN
// =======================
$q_pembayaran = oci_parse($conn,
"SELECT COUNT(*) AS TOTAL

 FROM pembayaran p

 JOIN siswa s
 ON p.id_siswa = s.id_siswa");

oci_execute($q_pembayaran);

$d_pembayaran = oci_fetch_array($q_pembayaran, OCI_ASSOC);

$total_pembayaran = $d_pembayaran['TOTAL'];

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- CSS LOCAL -->
    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>ADMIN BASE</h2>

    <div class="menu">

        <a href="siswa.php">
            <i class="fa fa-users"></i>
            Data Siswa
        </a>

        <a href="instruktur.php">
            <i class="fa fa-user-tie"></i>
            Instruktur
        </a>
        
        <a href="jadwal.php">
            <i class="fa fa-calendar"></i>
            Jadwal
        </a>

        <a href="pembayaran.php">
            <i class="fa fa-wallet"></i>
            Pembayaran
        </a>

        <a href="../auth/logout.php">
        <i class="fa fa-wallet"></i>
        Logout
        </a>

</div>

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

        <h4>
            WELCOME 
        </h4>

        <div class="profile">

            <img src="../assets/images/logo.jpg"
                 alt="profile">

        </div>

    </div>

    <!-- CARD -->
    <div class="row g-4">

        <div class="col-md-3">

            <div class="card-box bg-blue">

                <i class="fa fa-users"></i>

                <h2><?= $total_siswa; ?></h2>

                <p>Total Siswa</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg-green">

                <i class="fa fa-user-tie"></i>

                <h2><?= $total_instruktur; ?></h2>

                <p>Total Instruktur</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg-orange">

                <i class="fa fa-calendar"></i>

                <h2><?= $total_jadwal; ?></h2>

                <p>Jadwal Hari Ini</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card-box bg-red">

                <i class="fa fa-wallet"></i>

                <h2><?= $total_pembayaran; ?></h2>

                <p>Pembayaran</p>

            </div>

        </div>

    </div>

</div>

</body>
</html>
