<?php
$totalItems = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $totalItems += (int)$qty;
    }
}
?>

<div class="cart-icon" style="float: right; margin-left: 20px; color: white;">
    <a href="index.php?action=cart" style="color: white; text-decoration: none; font-size: 1.2rem;">
        🛒 Saved Photos: <strong><?= $totalItems ?></strong>
    </a>
</div>