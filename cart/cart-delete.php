<?php
session_start();
require_once "../config/connection.php";
require_once "../config/sql.php";
$ocart = new Cart();
$id = $_GET['id'];
$ocart->deleteCart($id);
header('location:../index.php?page=cart&deleted=true');
