<?php

session_start();

include '../config/koneksi.php';

// cek login
if(!isset($_SESSION['email'])){

    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

// ambil data pembayaran
$sql = "SELECT * FROM pembayaran
        WHERE id_pembayaran = :id";

$parse = oci_parse($conn, $sql);

oci_bind_by_name($parse, ":id", $id);

oci_execute($parse);

$data = oci_fetch_array($parse, OCI_ASSOC);

// ambil data siswa
$siswa = oci_parse($conn, "SELECT * FROM siswa");

oci_execute($siswa);

// update pembayaran
if(isset($_POST['update'])){

    $id_siswa = $_POST['id_siswa'];
    $jumlah = $_POST['jumlah'];
    $tanggal_bayar = $_POST['tanggal_bayar'];
    $status = $_POST['status'];

    $update = "UPDATE pembayaran
               SET id_siswa = :id_siswa,
                   jumlah = :jumlah,
                   tanggal_bayar = TO_DATE(:tanggal_bayar,'YYYY-MM-DD'),
                   status = :status
               WHERE id_pembayaran = :id";

    $stmt = oci_parse($conn, $update);

    oci_bind_by_name($stmt, ":id_siswa", $id_siswa);
    oci_bind_by_name($stmt, ":jumlah", $jumlah);
    oci_bind_by_name($stmt, ":tanggal_bayar", $tanggal_bayar);
    oci_bind_by_name($stmt, ":status", $status);
    oci_bind_by_name($stmt, ":id", $id);

    $result = oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

    if($result){

        header("Location: pembayaran.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Edit Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="main">

    <div class="form-container">

        <h2 class="form-title">

            Edit Pembayaran

        </h2>

        <form method="POST">

            <!-- SISWA -->
            <div class="mb-3">

                <label class="form-label">
                    Siswa
                </label>

                <select name="id_siswa"
                        class="form-control">

                    <?php while($s = oci_fetch_array($siswa, OCI_ASSOC)) { ?>

                        <option value="<?= $s['ID_SISWA']; ?>"
                        <?= ($data['ID_SISWA'] == $s['ID_SISWA']) ? 'selected' : ''; ?>>

                            <?= $s['NAMA']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <!-- JUMLAH -->
            <div class="mb-3">

                <label class="form-label">
                    Jumlah
                </label>

                <input type="number"
                       name="jumlah"
                       class="form-control"
                       value="<?= $data['JUMLAH']; ?>">

            </div>

            <!-- TANGGAL -->
            <div class="mb-3">

                <label class="form-label">
                    Tanggal Bayar
                </label>

                <input type="date"
                       name="tanggal_bayar"
                       class="form-control">

            </div>

            <!-- STATUS -->
            <div class="mb-4">

                <label class="form-label">
                    Status
                </label>

                <select name="status"
                        class="form-control">

                    <option value="Lunas"
                    <?= ($data['STATUS'] == 'Lunas') ? 'selected' : ''; ?>>

                        Lunas

                    </option>

                    <option value="Belum Lunas"
                    <?= ($data['STATUS'] == 'Belum Lunas') ? 'selected' : ''; ?>>

                        Belum Lunas

                    </option>

                </select>

            </div>

            <button type="submit"
                    name="update"
                    class="btn-save">

                Update Pembayaran

            </button>

        </form>

    </div>

</div>

</body>
</html>