<?php

class Connection{
    private $conn;
    private $user = 'root';//username mysql
    private $password = '';//password mysql
    private $host = 'localhost';//tp server
    private $dbname = 'indonesian_news';//nama database 

    
    public function __construct()
    {
        $this->conn = mysqli_connect($this->host,$this->user,$this->password,$this->dbname);
        // if($this->conn->connect_error):
        //     die('gagal terkoneksi');
        // else:
        //     echo 'terhubung ke database'.$this->dbname;
        // endif;
    }
    public function getConnection(){
        return $this->conn;
    }
}

// $teskoneksi = new Connection();
// $teskoneksi->getConnection();

?>