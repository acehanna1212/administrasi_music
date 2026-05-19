<?php

session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['email'])){

    header("Location: ../auth/login.php");
    exit;
}

if(!isset($_GET['id'])){

    header("Location: siswa.php");
    exit;
}

$id = $_GET['id'];

// =======================
// HAPUS DATA JADWAL DULU
// =======================
$sql_jadwal = "DELETE FROM jadwal
               WHERE id_siswa = :id";

$parse_jadwal = oci_parse($conn, $sql_jadwal);

oci_bind_by_name($parse_jadwal, ":id", $id);

oci_execute($parse_jadwal, OCI_NO_AUTO_COMMIT);

// =======================
// HAPUS SISWA
// =======================
$sql_siswa = "DELETE FROM siswa
              WHERE id_siswa = :id";

$parse_siswa = oci_parse($conn, $sql_siswa);

oci_bind_by_name($parse_siswa, ":id", $id);

$result = oci_execute($parse_siswa, OCI_NO_AUTO_COMMIT);

// =======================
// COMMIT
// =======================
if($result){

    oci_commit($conn);

    header("Location: siswa.php");
    exit;

} else {

    oci_rollback($conn);

    $e = oci_error($parse_siswa);

    echo "<pre>";
    print_r($e);
    echo "</pre>";
}
?>