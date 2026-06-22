<?php
require_once '../../config/connection.php';
require_once '../../config/sql.php';
$process = $_POST['process'];
$totaldata = $_POST['n'];
$idborrow = $_POST['idborrow'];
$idlibrarian = $_POST['idlibrarian'];

$oborrow = new Borrow();

for ($i = 1; $i <= $totaldata; $i++) {
   $amount = $_POST['amount' . $i];
   $idbook = $_POST['idbook' . $i];
   $status  = $_POST['status' . $i];
   $reason  = $_POST['reason' . $i];

   $oborrow->editBorrowDetail($idborrow, $idbook, $amount, $status, $reason);
}

if ($process == "finished") {
   $status = "borrowed";
} else {
   $status = "canceled";
}
$oborrow->editBorrow($idborrow, $status, $idlibrarian);

echo '<script> alert("Transaction successfully!!") </script>';

echo '<meta http-equiv="refresh" content="0; url=../index.php?menu=borrow">';
