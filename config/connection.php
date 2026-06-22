<?php
class DB
{
    private $host = 'localhost',
        $user = 'root',
        $pass = '',
        $db = 'ukk2024perpussyahdan';
    protected $conn;
    public function __construct(){
        $this->conn = mysqli_connect($this->host, $this->user, $this->pass, $this->db);
    }
}
