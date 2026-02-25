<?php
$error_msg = null;
$success_msg = null;

if (isset($_GET['status']) && $_GET['status'] === 'registered') {
    $success_msg = "Succesful register. Please log in.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $pass  = $_POST['pass'] ?? '';

    $res = loginUser($login, $pass);

    if ($res['ok']) {
        $_SESSION['user_id'] = $res['user_id'];
        $_SESSION['login'] = $res['login'];
        $_SESSION['profile_image'] = $res['profile_image'];
        
        header("Location: index.php?action=gallery");
        exit;
    } else {
        $error_msg = $res['msg'];
    }
}

include 'views/login_view.php';
?>