<?php
require_once "../config/connection.php";
require_once "../config/sql.php";
$otool = new Tools();
$ocart = new Cart();
$oborrow = new Borrow();

$idborrow = $oborrow->autoId('borrow', 'BR');
$idmember = $_GET['idmember'];
$idlibrarian = '-';
$borrowstatus = 'process';
$reason = '-';
$today = date('Y-m-d');
$returndate = date('Y-m-d', strtotime('+1 month', strtotime($today)));
$detailstatus = 'approved';
$reason = '-';
$oborrow->inputBorrow($idborrow, $returndate, $borrowstatus, $idmember, $idlibrarian);


foreach ($ocart->showCarts($idmember) as $data) {
    $oborrow->inputBorrowDetail($idborrow, $data['id_book'], $data['amount'], $detailstatus, $reason);
    $ocart->deleteCart($data['id']);
}

header('location:../index.php?page=cart&borrowed=true');
