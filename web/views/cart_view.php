<?php include 'views/header.php'; ?>

<section id="cart">
    <h2>🛒 Saved Photos</h2>

    <?php if (empty($savedPhotos)): ?>
        <p>You haven't saved any photos yet.</p>
        <div class="cart-actions">
            <a href="index.php?action=gallery" class="btn-continue">Go back to Gallery</a>
        </div>
    <?php else: ?>

        <form action="index.php?action=cart_action" method="POST">
            
            <table>
                <thead>
                    <tr>
                        <th>Remove</th>
                        <th>Photo</th>
                        <th>Title</th>
                        <th>Quantity (Prints)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($savedPhotos as $photo): ?>
                        <?php 
                            $data = (array)$photo;
                            $id = (string)$data['_id'];
                            $currentQty = $_SESSION['cart'][$id] ?? 1;
                        ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="remove_ids[]" value="<?= $id ?>">
                            </td>
                            <td>
                                <img src="images/thumbnails/<?= htmlspecialchars($data['filename']) ?>" alt="Thumbnail" class="cart-thumb">
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($data['title']) ?></strong>
                            </td>
                            <td>
                                <input type="number" name="quantities[<?= $id ?>]" value="<?= $currentQty ?>" min="1" class="qty-input">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-actions">
                <button type="submit" name="update_cart" value="1" class="btn-remove">
                    🗑️ Remove selected / Update Qty
                </button>
                
                <a href="index.php?action=gallery" class="btn-continue">Continue Browsing</a>
            </div>
            
            <p class="cart-note">
                * Changing the quantity number and clicking the red button will save the new quantity.
            </p>

        </form>

    <?php endif; ?>
</section>

<?php include 'views/footer.php'; ?>