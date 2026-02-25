<?php
require_once 'business.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?action=login");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $title = $_POST['title'] ?? '';
    $author = $_SESSION['login'] ?? 'Anonymous'; 
    $file = $_FILES['photo'] ?? null;

    if ($file && $title) {
        $result = uploadImage($file); 

        if ($result['ok']) {
            $filename = $result['filename'];
            saveToDB($title, $author, $filename); 

            $redirectUrl = "index.php?action=upload&status=success";
        } else {
            $errorMsg = urlencode($result['msg']);
            $redirectUrl = "index.php?action=upload&status=error&msg=$errorMsg";
        }
    } else {
        $redirectUrl = "index.php?action=upload&status=error&msg=Missing fields";
    }

    header("Location: $redirectUrl");
    exit;
}
?>