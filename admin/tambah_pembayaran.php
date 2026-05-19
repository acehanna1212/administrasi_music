<?php

session_start();

include '../config/koneksi.php';

// ambil siswa
$siswa = oci_parse($conn, "SELECT * FROM siswa");

oci_execute($siswa);

// simpan pembayaran
if(isset($_POST['simpan'])){

    $id_siswa = $_POST['id_siswa'];
    $jumlah = $_POST['jumlah'];
    $tanggal_bayar = $_POST['tanggal_bayar'];
    $status = $_POST['status'];

    $sql = "INSERT INTO pembayaran
            (id_siswa,
             jumlah,
             tanggal_bayar,
             status)

            VALUES
            (:id_siswa,
             :jumlah,
             TO_DATE(:tanggal_bayar,'YYYY-MM-DD'),
             :status)";

    $parse = oci_parse($conn, $sql);

    oci_bind_by_name($parse, ":id_siswa", $id_siswa);
    oci_bind_by_name($parse, ":jumlah", $jumlah);
    oci_bind_by_name($parse, ":tanggal_bayar", $tanggal_bayar);
    oci_bind_by_name($parse, ":status", $status);

    $result = oci_execute($parse, OCI_COMMIT_ON_SUCCESS);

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

    <title>Tambah Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="main">

    <div class="form-container">

        <h2 class="form-title">

            Tambah Pembayaran

        </h2>

        <form method="POST">

            <!-- SISWA -->
            <div class="mb-3">

                <label class="form-label">
                    Siswa
                </label>

                <select name="id_siswa"
                        class="form-control"
                        required>

                    <?php while($s = oci_fetch_array($siswa, OCI_ASSOC)) { ?>

                        <option value="<?= $s['ID_SISWA']; ?>">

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
                       required>

            </div>

            <!-- TANGGAL -->
            <div class="mb-3">

                <label class="form-label">
                    Tanggal Bayar
                </label>

                <input type="date"
                       name="tanggal_bayar"
                       class="form-control"
                       required>

            </div>

            <!-- STATUS -->
            <div class="mb-4">

                <label class="form-label">
                    Status
                </label>

                <select name="status"
                        class="form-control">

                    <option value="Lunas">

                        Lunas

                    </option>

                    <option value="Belum Lunas">

                        Belum Lunas

                    </option>

                </select>

            </div>

            <button type="submit"
                    name="simpan"
                    class="btn-save">

                Simpan Pembayaran

            </button>

        </form>

    </div>

</div>

</body>
</html>