<?php

$conn = oci_connect(
    "system",
    "120707",
    "localhost:1521/FREEPDB1"
);

if (!$conn) {

    $e = oci_error();

    die($e['message']);
}

echo "Berhasil connect ke Oracle";

?>