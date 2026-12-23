<?php
session_start();
require_once '../model/Auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: login.php');
    exit;
}

$auth       = new Auth();
$idPengguna = $auth->login(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');

if ($idPengguna) {
    session_regenerate_id(true);
    $_SESSION['login'] = $idPengguna;
    $_SESSION['email'] = trim($_POST['email']);
    header('location: dashboard.php');
    exit;
}

header('location: login.php?gagal=1');
exit;