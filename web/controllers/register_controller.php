<?php
$error_msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $login = $_POST['login'] ?? '';
    $pass1 = $_POST['pass1'] ?? '';
    $pass2 = $_POST['pass2'] ?? '';
    $file  = $_FILES['profile_file'] ?? null;

    if ($pass1 !== $pass2) {
        $error_msg = "Passwords don't match.";
    } elseif (empty($email) || empty($login) || empty($pass1) || empty($file['name'])) {
        $error_msg = "All fields are obligatory.";
    } else {
        $res = registerUser($email, $login, $pass1, $file);
        
        if ($res['ok']) {
            header("Location: index.php?action=login&status=registered");
            exit;
        } else {
            $error_msg = $res['msg'];
        }
    }
}

include 'views/register_view.php';
?>