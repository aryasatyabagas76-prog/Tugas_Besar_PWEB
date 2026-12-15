<?php
session_start();
require_once 'Connection.php';

class Auth extends Connection
{
    private $conn;
    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function login($email, $password)
    {
        $stmt = $this->conn->prepare("SELECT id_pengguna, password FROM auth WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['login'] = $row['id_pengguna'];
                return $row['id_pengguna'];
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}


// $teslogin = new Auth();
// echo $teslogin->login('bagas@gmail.com','112233');


