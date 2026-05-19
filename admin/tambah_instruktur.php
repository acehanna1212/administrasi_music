<?php

session_start();

include '../config/koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $instrument = $_POST['instrument'];
    $no_hp = $_POST['no_hp'];

    $sql = "INSERT INTO instruktur
            (nama, instrument, no_hp)
            VALUES
            (:nama, :instrument, :no_hp)";

    $parse = oci_parse($conn, $sql);

    oci_bind_by_name($parse, ":nama", $nama);
    oci_bind_by_name($parse, ":instrument", $instrument);
    oci_bind_by_name($parse, ":no_hp", $no_hp);

    $result = oci_execute($parse, OCI_COMMIT_ON_SUCCESS);

    if($result){

        header("Location: instruktur.php");
        exit;

    }else{

        $e = oci_error($parse);

        echo $e['message'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Tambah Instruktur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="main">

    <div class="form-container">

        <h2 class="form-title">
            Tambah Instruktur
        </h2>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Nama
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Instrument
                </label>

                <input type="text"
                       name="instrument"
                       class="form-control"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    No HP
                </label>

                <input type="text"
                       name="no_hp"
                       class="form-control"
                       required>

            </div>

            <button type="submit"
                    name="simpan"
                    class="btn-save">

                Simpan

            </button>

        </form>

    </div>

</div>

</body>
</html>