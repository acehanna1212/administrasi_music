<?php

session_start();

include '../config/koneksi.php';

// =====================
// CEK LOGIN
// =====================
if(!isset($_SESSION['email'])) {

    header("Location: ../auth/login.php");
    exit;
}

// =====================
// CARI NAMA SISWA
// =====================
$nama = '';

if(isset($_GET['nama'])){

    $nama = $_GET['nama'];
}

// =====================
// QUERY JADWAL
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

        WHERE LOWER(s.nama)
        LIKE LOWER(:nama)

        ORDER BY j.id_jadwal DESC";

$parse = oci_parse($conn, $sql);

$cari = "%".$nama."%";

oci_bind_by_name($parse, ":nama", $cari);

oci_execute($parse);

$no = 1;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Siswa</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{

    font-family:'Poppins', sans-serif;
    background:#f1f5f9;

}

.dashboard-card{

    background:white;

    border-radius:25px;

    padding:40px;

    box-shadow:0 10px 30px rgba(0,0,0,0.08);

}

.dashboard-card h2{

    font-weight:700;
    color:#0f172a;

    text-align:center;

}

.dashboard-card p{

    color:#64748b;

    text-align:center;

}

.form-control{

    border-radius:12px;
    padding:14px;

}

.btn-jadwal{

    display:inline-flex;

    align-items:center;

    gap:10px;

    padding:14px 25px;

    background:linear-gradient(135deg,#2563eb,#1d4ed8);

    color:white;

    text-decoration:none;

    border:none;

    border-radius:14px;

    font-weight:600;

    margin-top:15px;

    box-shadow:0 10px 20px rgba(37,99,235,0.3);

    transition:0.3s;

}

.btn-jadwal:hover{

    transform:translateY(-4px);

    box-shadow:0 15px 30px rgba(37,99,235,0.4);

    color:white;

}

.btn-logout{

    display:inline-block;

    margin-top:20px;

    color:#ef4444;

    text-decoration:none;

    font-weight:500;

}

.table{

    margin-top:30px;

}

</style>

</head>

<body>

<div class="container mt-5">

    <div class="dashboard-card">

        <h2>
            WELCOME
        </h2>

        <p>
            search your name
        </p>

        <!-- FORM CARI -->
        <form method="GET">

            <input type="text"
                   name="nama"
                   class="form-control"
                   placeholder="Masukkan nama anda..."
                   value="<?= $nama; ?>">

            <button type="submit"
                    class="btn-jadwal">

                <i class="fa fa-search"></i>

                search

            </button>

        </form>

        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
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

                        <td><?= $row['NAMA_INSTRUKTUR']; ?></td>

                        <td><?= $row['INSTRUMENT']; ?></td>

                        <td><?= $row['TANGGAL']; ?></td>

                        <td><?= $row['JAM']; ?></td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <!-- LOGOUT -->
        <a href="../auth/logout.php" class="btn-logout">

            Logout

        </a>

    </div>

</div>

</body>
</html>