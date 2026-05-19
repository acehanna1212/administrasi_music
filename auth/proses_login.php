<?php

session_start();

include '../config/koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

// ======================
// CEK USER
// ======================
$sql = "SELECT * FROM users
        WHERE email = :email";

$parse = oci_parse($conn, $sql);

oci_bind_by_name($parse, ":email", $email);

oci_execute($parse);

$data = oci_fetch_array($parse, OCI_ASSOC);

// ======================
// JIKA USER DITEMUKAN
// ======================
if($data){

    // cek password
    if(password_verify($password, $data['PASSWORD'])){

        // SESSION LOGIN
        $_SESSION['login'] = true;
        $_SESSION['email'] = $data['EMAIL'];
        $_SESSION['role'] = $data['ROLE'];

        // ======================
        // LOGIN ADMIN
        // ======================
        if($data['ROLE'] == 'admin'){

            header("Location: ../admin/dashboard.php");
            exit;
        }

        // ======================
        // LOGIN SISWA
        // ======================
        elseif($data['ROLE'] == 'siswa'){

            header("Location: ../siswa/dashboard.php");
            exit;
        }

    } else {

        echo "Password salah";
    }

} else {

    echo "Email tidak ditemukan";
}

?>