<?php
require_once '../../config/connection.php';
require_once '../../config/sql.php';
date_default_timezone_set('Asia/Jakarta');


$totaldata = $_POST['n'];
$idborrow = $_POST['idborrow'];
$idmember = $_POST['idmember'];
$idlibrarian = $_POST['idlibrarian'];
$fineovertime = $_POST['fineovertime'];
$status = 'finished';
$otool = new Tools();
$oreturn = new ReturnBook();
$oborrow = new Borrow();
$returndate = date("Y-m-d H:i:s");
$idreturn = $otool->autoId('returnbook', 'R');

for ($i = 1; $i <= $totaldata; $i++) {
   $idbook = $_POST['idbook' . $i];
   $borrowamount = $_POST['borrowamount' . $i];
   $returnamount = $_POST['returnamount' . $i];
   $note  = $_POST['note' . $i];
   $finebook  = $_POST['finebook' . $i];

   $oreturn->inputReturnDetail($idreturn, $idbook, $borrowamount, $returnamount, $note, $finebook);
}

$oreturn->inputReturn($idreturn, $returndate, $finebook, $fineovertime, $idborrow, $idmember, $idlibrarian, $status);

$status = "returned";

$oborrow->editBorrow($idborrow, $status, $idlibrarian);

echo '<script type ="text/JavaScript"> alert("Return book is success") </script>';
?>
<meta http-equiv="refresh" content="0; url=../index.php?menu=return">