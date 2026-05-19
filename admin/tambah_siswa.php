<?php

session_start();

include '../config/koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    $sql = "INSERT INTO siswa
            (nama, alamat, no_hp)
            VALUES
            (:nama, :alamat, :no_hp)";

    $parse = oci_parse($conn, $sql);

    oci_bind_by_name($parse, ":nama", $nama);
    oci_bind_by_name($parse, ":alamat", $alamat);
    oci_bind_by_name($parse, ":no_hp", $no_hp);

    oci_execute($parse);

    header("Location: siswa.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Tambah Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
          
    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 border-0 shadow rounded-4">

        <h3 class="mb-4">Tambah Siswa</h3>

        <form method="POST">

            <div class="mb-3">

                <label>Nama</label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Alamat</label>

                <textarea name="alamat"
                          class="form-control"
                          required></textarea>

            </div>

            <div class="mb-3">

                <label>No HP</label>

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