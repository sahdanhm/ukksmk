<?php
session_start();
require_once '../../config/connection.php';
require_once '../../config/sql.php';
$otool = new Tools();
$oborrow = new Borrow();

$idborrow = $oborrow->autoId('borrow','BR');
$idlibrarian = '-';
$idmember = $_SESSION['user']['id'];
$idbook = $_POST['idbook'];
$amount = 1;
$statusbr = 'process';
$statusbrd = 'approved';
$reason = '-';
$today = date('Y-m-d');
$returndate = date('Y-m-d', strtotime('+1 month', strtotime($today)));



// $idmember = $_SESSION['id'];
var_dump($idborrow);
$oborrow->inputBorrow($idborrow,$returndate,$statusbr,$idmember,$idlibrarian);
$oborrow->inputBorrowDetail($idborrow,$idbook,$amount,$statusbrd,$reason);
echo '<meta http-equiv="refresh" content="0; url=../../index.php?page=books&borrowed=true">';
