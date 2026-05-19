<?php

session_start();

include '../config/koneksi.php';

// cek login
if(!isset($_SESSION['email'])){

    header("Location: ../auth/login.php");
    exit;
}

// ambil id
$id = $_GET['id'];

// ambil data instruktur
$sql = "SELECT * FROM instruktur
        WHERE id_instruktur = :id";

$parse = oci_parse($conn, $sql);

oci_bind_by_name($parse, ":id", $id);

oci_execute($parse);

$data = oci_fetch_array($parse, OCI_ASSOC);

// update data
if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $instrument = $_POST['instrument'];
    $no_hp = $_POST['no_hp'];

    $update = "UPDATE instruktur
               SET nama = :nama,
                   instrument = :instrument,
                   no_hp = :no_hp
               WHERE id_instruktur = :id";

    $stmt = oci_parse($conn, $update);

    oci_bind_by_name($stmt, ":nama", $nama);
    oci_bind_by_name($stmt, ":instrument", $instrument);
    oci_bind_by_name($stmt, ":no_hp", $no_hp);
    oci_bind_by_name($stmt, ":id", $id);

    $result = oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

    if($result){

        header("Location: instruktur.php");
        exit;

    }else{

        $e = oci_error($stmt);

        echo $e['message'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Instruktur</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="main">

    <div class="form-container">

        <h2 class="form-title">

            Edit Instruktur

        </h2>

        <form method="POST">

            <!-- NAMA -->
            <div class="mb-3">

                <label class="form-label">
                    Nama
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       value="<?= $data['NAMA']; ?>"
                       required>

            </div>

            <!-- INSTRUMENT -->
            <div class="mb-3">

                <label class="form-label">
                    Instrument
                </label>

                <input type="text"
                       name="instrument"
                       class="form-control"
                       value="<?= $data['INSTRUMENT']; ?>"
                       required>

            </div>

            <!-- NO HP -->
            <div class="mb-4">

                <label class="form-label">
                    No HP
                </label>

                <input type="text"
                       name="no_hp"
                       class="form-control"
                       value="<?= $data['NO_HP']; ?>"
                       required>

            </div>

            <!-- BUTTON -->
            <div class="d-flex gap-3">

                <button type="submit"
                        name="update"
                        class="btn-save">

                    Update

                </button>

                <a href="instruktur.php"
                   class="btn-back text-decoration-none">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>