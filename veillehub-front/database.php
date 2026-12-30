<?php
Class Connection{
    private $host = "127.0.0.1";
    private  $user = "root";
    private $port = "3307";
    private $password = "root";
    private $dbname = "tape_v2";
    public $pdo;
    public function conect(){
        $this->pdo = new PDO("mysql:host=$this->host;port=$this->port;dbname=$this->dbname;charset=utf8mb4", $this->user, $this->password);

     $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     return $this->pdo;
    }
}
$conecter = new Connection();
$pdo = $conecter->conect();
