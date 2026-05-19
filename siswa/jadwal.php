<?php

session_start();

include '../config/koneksi.php';

// =====================
// CEK LOGIN
// =====================
if(!isset($_SESSION['email'])){

    header("Location: ../auth/login.php");
    exit;
}

// =====================
// QUERY SEMUA JADWAL
// =====================
$sql = "SELECT
            j.id_jadwal,
            s.nama AS nama_siswa,
            i.nama AS nama_instruktur,
            j.instrument,
            TO_CHAR(j.tanggal, 'DD-MM-YYYY') AS tanggal,
            j.jam

        FROM jadwal j

        JOIN siswa s
        ON j.id_siswa = s.id_siswa

        JOIN instruktur i
        ON j.id_instruktur = i.id_instruktur

        ORDER BY j.tanggal ASC";

$parse = oci_parse($conn, $sql);

oci_execute($parse);

$no = 1;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Jadwal Les</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet">

<style>

body{

    font-family:'Poppins', sans-serif;
    background:#f1f5f9;

}

.card-jadwal{

    background:white;

    border-radius:25px;

    padding:35px;

    box-shadow:0 10px 30px rgba(0,0,0,0.08);

}

h2{

    font-weight:700;
    color:#0f172a;

}

.table{

    margin-top:25px;

}

.btn-kembali{

    display:inline-block;

    margin-top:20px;

    padding:12px 20px;

    background:#2563eb;

    color:white;

    text-decoration:none;

    border-radius:12px;

    font-weight:600;

    transition:0.3s;

}

.btn-kembali:hover{

    background:#1d4ed8;

    color:white;

}

</style>

</head>

<body>

<div class="container mt-5">

    <div class="card-jadwal">

        <h2>
            Jadwal Les Siswa
        </h2>

        <p>
            Berikut seluruh jadwal les siswa.
        </p>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Instruktur</th>
                        <th>Instrument</th>
                        <th>Tanggal</th>
                        <th>Jam</th>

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

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <a href="dashboard.php"
           class="btn-kembali">

            Kembali ke Dashboard

        </a>

    </div>

</div>

</body>
</html>