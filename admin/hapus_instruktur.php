<?php

include '../config/koneksi.php';

// ambil id
$id = $_GET['id'];

// query delete
$sql = "DELETE FROM instruktur
        WHERE id_instruktur = :id";

$parse = oci_parse($conn, $sql);

oci_bind_by_name($parse, ":id", $id);

$result = oci_execute($parse, OCI_COMMIT_ON_SUCCESS);

if($result){

    header("Location: instruktur.php");
    exit;

}else{

    $e = oci_error($parse);

    echo $e['message'];
}

?>