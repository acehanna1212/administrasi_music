<?php

session_start();

include '../config/koneksi.php';

$id = $_GET['id'];

// ======================
// AMBIL DATA JADWAL
// ======================
$sql = "SELECT * FROM jadwal
        WHERE id_jadwal = :id";

$parse = oci_parse($conn, $sql);

oci_bind_by_name($parse, ":id", $id);

oci_execute($parse);

$data = oci_fetch_array($parse, OCI_ASSOC);

// ======================
// DATA SISWA
// ======================
$siswa = oci_parse($conn, "SELECT * FROM siswa");

oci_execute($siswa);

// ======================
// DATA INSTRUKTUR
// ======================
$instruktur = oci_parse($conn, "SELECT * FROM instruktur");

oci_execute($instruktur);

// ======================
// UPDATE JADWAL
// ======================
if(isset($_POST['update'])){

    $id_siswa = $_POST['id_siswa'];
    $id_instruktur = $_POST['id_instruktur'];
    $instrument = $_POST['instrument'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];

    $update = "UPDATE jadwal
               SET id_siswa = :id_siswa,
                   id_instruktur = :id_instruktur,
                   instrument = :instrument,
                   tanggal = TO_DATE(:tanggal,'YYYY-MM-DD'),
                   jam = :jam
               WHERE id_jadwal = :id";

    $stmt = oci_parse($conn, $update);

    oci_bind_by_name($stmt, ":id_siswa", $id_siswa);
    oci_bind_by_name($stmt, ":id_instruktur", $id_instruktur);
    oci_bind_by_name($stmt, ":instrument", $instrument);
    oci_bind_by_name($stmt, ":tanggal", $tanggal);
    oci_bind_by_name($stmt, ":jam", $jam);
    oci_bind_by_name($stmt, ":id", $id);

    $result = oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

    // DEBUG ERROR
    if(!$result){

        $e = oci_error($stmt);

        echo "<pre>";
        print_r($e);
        echo "</pre>";

    } else {

        header("Location: jadwal.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Jadwal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="main">

    <div class="form-container">

        <h2 class="form-title">
            Edit Jadwal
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

            <!-- INSTRUKTUR -->
            <div class="mb-3">

                <label class="form-label">
                    Instruktur
                </label>

                <select name="id_instruktur"
                        class="form-control">

                    <?php while($i = oci_fetch_array($instruktur, OCI_ASSOC)) { ?>

                        <option value="<?= $i['ID_INSTRUKTUR']; ?>"
                        <?= ($data['ID_INSTRUKTUR'] == $i['ID_INSTRUKTUR']) ? 'selected' : ''; ?>>

                            <?= $i['NAMA']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <!-- INSTRUMENT -->
            <div class="mb-3">

                <label class="form-label">
                    Instrument
                </label>

                <input type="text"
                       name="instrument"
                       class="form-control"
                       value="<?= $data['INSTRUMENT']; ?>">

            </div>

            <!-- TANGGAL -->
            <div class="mb-3">

                <label class="form-label">
                    Tanggal
                </label>

                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="<?= date('Y-m-d', strtotime($data['TANGGAL'])); ?>">

            </div>

            <!-- JAM -->
            <div class="mb-4">

                <label class="form-label">
                    Jam
                </label>

                <input type="time"
                       name="jam"
                       class="form-control"
                       value="<?= substr($data['JAM'],0,5); ?>">

            </div>

            <button type="submit"
                    name="update"
                    class="btn-save">

                Update Jadwal

            </button>
            

        </form>

    </div>

</div>

</body>
</html>