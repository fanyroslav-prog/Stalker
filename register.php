<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
    if ($username !== '') {
        $_SESSION['registration_success'] = true;
        $_SESSION['stalker_name'] = $username;
    }
    header('Location: ../index.php');
    exit;
}
?>
