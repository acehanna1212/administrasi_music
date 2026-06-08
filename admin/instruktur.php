<?php

session_start();

include '../config/koneksi.php';

// cek login
if(!isset($_SESSION['email'])){

    header("Location: ../auth/login.php");
    exit;
}

// query instruktur
$sql = "SELECT * FROM instruktur
        ORDER BY id_instruktur DESC";

$parse = oci_parse($conn, $sql);

$result = oci_execute($parse);

if(!$result){

    $e = oci_error($parse);

    echo $e['message'];
    exit;
}

$no = 1;

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Data Instruktur</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS -->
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
        <h4>Data Instruktur</h4>

        <a href="tambah_instruktur.php"
           class="btn-save">

            + Tambah Instruktur

        </a>

    </div>

    <!-- TABLE -->
    <div class="card p-4 border-0 shadow-sm rounded-4">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>

                    <th>No</th>
                    <th>Nama</th>
                    <th>Instrument</th>
                    <th>No HP</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row = oci_fetch_array($parse, OCI_ASSOC)) { ?>

                <tr>

                    <td data-label="No">
                    <?= $no++; ?>
                    </td>

                    <td data-label="Nama">
                        <?= $row['NAMA']; ?>
                    </td>

                    <td data-label="Instrument">
                        <?= isset($row['INSTRUMENT'])
                            ? $row['INSTRUMENT']
                            : '-'; ?>
                    </td>

                    <td data-label="No HP">
                        <?= $row['NO_HP']; ?>
                    </td>

<td data-label="">

    <div class="btn-action">

        <a href="edit_instruktur.php?id=<?= $row['ID_INSTRUKTUR']; ?>"
           class="btn btn-warning btn-sm">
           Edit
        </a>

        <a href="hapus_instruktur.php?id=<?= $row['ID_INSTRUKTUR']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin menghapus data?')">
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

</body>
</html>