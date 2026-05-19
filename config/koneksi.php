<?php

$conn = oci_connect(
    "lesapp",
    "12345",
    "localhost:1521/freepdb1"
);

if (!$conn) {

    $e = oci_error();

    die($e['message']);
}

