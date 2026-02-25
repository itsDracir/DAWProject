<?php
require_once 'business.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $selectedIds = $_POST['selected_ids'] ?? [];
    
    foreach ($selectedIds as $id) {
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = 1;
        }
    }
    
    header("Location: index.php?action=gallery");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    
    if (isset($_POST['remove_ids'])) {
        foreach ($_POST['remove_ids'] as $idToRemove) {
            unset($_SESSION['cart'][$idToRemove]);
        }
    }

    if (isset($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $id => $qty) {
            if (isset($_SESSION['cart'][$id])) {
                $val = (int)$qty;
                $_SESSION['cart'][$id] = ($val > 0) ? $val : 1;
            }
        }
    }

    header("Location: index.php?action=cart");
    exit;
}


$cartIds = array_keys($_SESSION['cart']);
$savedPhotos = [];

if (!empty($cartIds)) {
    $savedPhotos = getPhotosByIds($cartIds);
}

include 'views/cart_view.php';
?>