<?php 
session_start();
require_once "../../config/connection.php";
require_once "../../config/sql.php";
$otool = new Tools();
$ocart = new Cart();

$idcart = $otool->autoId('cart','K');
$idbook = $_POST['idbook'];
$idmember = $_SESSION['user']['id'];

$ocart->inputCart($idcart, $idmember, $idbook,'1');
header('location:../../index.php?page=books&carted=true');