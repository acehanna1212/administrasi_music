<?php
session_start();

include '../config/koneksi.php';

// ambil siswa
$siswa = oci_parse($conn, "SELECT * FROM siswa");
oci_execute($siswa);

// ambil instruktur
$instruktur = oci_parse($conn, "SELECT * FROM instruktur");
oci_execute($instruktur);

// simpan jadwal
if(isset($_POST['simpan'])){

    $id_siswa = $_POST['id_siswa'];
    $id_instruktur = $_POST['id_instruktur'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $instrument = $_POST['instrument'];

    // VALIDASI SEDERHANA
    if(empty($id_siswa) || empty($id_instruktur) || empty($tanggal) || empty($jam) || empty($instrument)){
        echo "Data tidak boleh kosong!";
        exit;
    }

    $sql = "INSERT INTO jadwal
            (id_jadwal,
             id_siswa,
             id_instruktur,
             instrument,
             tanggal,
             jam)

            VALUES
            (jadwal_seq.NEXTVAL,
             :id_siswa,
             :id_instruktur,
             :instrument,
             TO_DATE(:tanggal,'YYYY-MM-DD'),
             :jam)";

    $parse = oci_parse($conn, $sql);

    oci_bind_by_name($parse, ":id_siswa", $id_siswa);
    oci_bind_by_name($parse, ":id_instruktur", $id_instruktur);
    oci_bind_by_name($parse, ":instrument", $instrument);
    oci_bind_by_name($parse, ":tanggal", $tanggal);
    oci_bind_by_name($parse, ":jam", $jam);

    oci_execute($parse, OCI_COMMIT_ON_SUCCESS);

    header("Location: jadwal.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Tambah Jadwal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>
<body>

<div class="main">

    <div class="form-container">

        <h2 class="form-title">

            Tambah Jadwal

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

                    <option value="">
                        -- Pilih Siswa --
                    </option>

                    <?php while($s = oci_fetch_array($siswa, OCI_ASSOC)) { ?>

                        <option value="<?= $s['ID_SISWA']; ?>">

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
                        class="form-control"
                        required>

                    <option value="">
                        -- Pilih Instruktur --
                    </option>

                    <?php while($i = oci_fetch_array($instruktur, OCI_ASSOC)) { ?>

                        <option value="<?= $i['ID_INSTRUKTUR']; ?>">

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
                       required>

            </div>

            <!-- TANGGAL -->
            <div class="mb-3">

                <label class="form-label">
                    Tanggal
                </label>

                <input type="date"
                       name="tanggal"
                       class="form-control"
                       required>

            </div>

            <!-- JAM -->
            <div class="mb-4">

                <label class="form-label">
                    Jam
                </label>

                <input type="time"
                       name="jam"
                       class="form-control"
                       required>

            </div>

            <button type="submit"
                    name="simpan"
                    class="btn-save">

                Simpan Jadwal

            </button>

        </form>

    </div>

</div>

</body>
</html>