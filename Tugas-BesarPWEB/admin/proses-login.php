<?php
require_once('../model/Auth.php');

$auth = new Auth();

if($_SERVER['REQUEST_METHOD']=='POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $login = $auth->login($email, $password);
    if($login){
        header('location: dashboard.php');
    }else{
    ?>
        <script>
            alert('invalid login!');
        </script>
        <meta http-equiv="refresh" content="0; url=login.php">
    <?php
    }
}
else{
    header('location: login.php');
}