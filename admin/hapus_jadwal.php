<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$sql = "DELETE FROM jadwal
        WHERE id_jadwal = :id";

$parse = oci_parse($conn, $sql);

oci_bind_by_name($parse, ":id", $id);

$result = oci_execute($parse, OCI_COMMIT_ON_SUCCESS);

if($result){

    header("Location: jadwal.php");
    exit;

}else{

    $e = oci_error($parse);

    echo $e['message'];
}

?>