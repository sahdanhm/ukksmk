<?php
require_once "../../config/connection.php";
require_once "../../config/sql.php";

$id = $_GET['id'];
$dt = new Tools() ;
$dt->deleteData('librarian',$id) ;
echo '<meta http-equiv="refresh" content="0; url=../index.php?menu=librarians">';
