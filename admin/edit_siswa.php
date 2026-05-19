<?php

session_start();

include '../config/koneksi.php';

// proteksi login
if(!isset($_SESSION['email'])){

    header("Location: ../auth/login.php");
    exit;
}

// ambil id
$id = $_GET['id'];

// query data siswa
$sql = "SELECT * FROM siswa
        WHERE id_siswa = :id";

$parse = oci_parse($conn, $sql);

oci_bind_by_name($parse, ":id", $id);

oci_execute($parse);

$data = oci_fetch_array($parse, OCI_ASSOC);

// update data
if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    $update = "UPDATE siswa
               SET nama = :nama,
                   alamat = :alamat,
                   no_hp = :no_hp
               WHERE id_siswa = :id";

    $stmt = oci_parse($conn, $update);

    oci_bind_by_name($stmt, ":nama", $nama);
    oci_bind_by_name($stmt, ":alamat", $alamat);
    oci_bind_by_name($stmt, ":no_hp", $no_hp);
    oci_bind_by_name($stmt, ":id", $id);

    oci_execute($stmt);

    header("Location: siswa.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Siswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="main">

    <div class="form-container">

        <h2 class="form-title">

            <i class="fa fa-user-edit"></i>
            Edit Siswa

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

            <!-- ALAMAT -->
            <div class="mb-3">

                <label class="form-label">

                    Alamat

                </label>

                <textarea name="alamat"
                          class="form-control"
                          rows="4"
                          required><?= $data['ALAMAT']; ?></textarea>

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

                    <i class="fa fa-save"></i>
                    Update Data

                </button>

                <a href="siswa.php"
                   class="btn-back text-decoration-none">

                    <i class="fa fa-arrow-left"></i>
                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>