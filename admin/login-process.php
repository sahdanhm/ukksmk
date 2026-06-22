<?php
session_start();
require_once '../config/koneksi.php';
require_once '../config/sql.php';

$username = $_POST['username'];
$password = $_POST['password'];

$dt = new Librarian();
foreach ($dt->cekLogin($username, $password) as $tampil) {
    $jumlah_data = $tampil['jumlah'];
}

if ($jumlah_data < 1) {
    header("location:login.php?info=gagal");
} else {
    $dt = new Librarian();
    foreach ($dt->tampilPetugasLogin($username, $password) as $tampil) {
        $_SESSION['id_petugas'] = $tampil['id'];
        $_SESSION['nm_petugas'] = $tampil['name'];
        $_SESSION['username'] = $tampil['username'];
        $_SESSION['password'] = $tampil['password'];
        $_SESSION['status'] = "login";
        header("location:index.php");
    }
}
