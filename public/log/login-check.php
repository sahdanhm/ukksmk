<?php
session_start();
if (isset($_POST["submit"])) {
    require_once "../../config/connection.php";
    require_once "../../config/sql.php";
    $password = $_POST["password"];
    $username = $_POST["username"];

    $table = 'member';
    $member = new Login();
    $datamember = $member->login($table, $username, $password);

    $table = 'librarian';
    $librarian = new Login();
    $datalibrarian = $librarian->login($table, $username, $password);
    if ($datalibrarian || $datamember) {
        if ($datamember) {
            $_SESSION['user'] = [
                'id' => $datamember['id'],
                'name' => $datamember['name'],
                'username' => $datamember['username']
            ];
            echo '<meta http-equiv="refresh" content="0; url=../../">';
        } else {
            $_SESSION['librarian'] = [
                'id' => $datalibrarian['id'],
                'name' => $datalibrarian['name'],
                'username' => $datalibrarian['username']
            ];
            echo '<meta http-equiv="refresh" content="0; url=../../admin/">';
        }
    } else {
        $_SESSION['loginfailed'] = 'Username or Password is incorrect';
        echo '<meta http-equiv="refresh" content="0; url=../../index.php?page=login">';
    }
}
