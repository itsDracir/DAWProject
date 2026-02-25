<?php include 'views/header.php'; ?>

<section id="gallery" style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <h2>Community Gallery 🖼️</h2>
    <p>Check out the latest uploads from our players.</p>

    <form action="index.php?action=cart_action" method="POST">

        <?php if (empty($paginatedImages)): ?>
            <p>No images uploaded yet. Be the first!</p>
        <?php else: ?>
            
            <div style="margin-bottom: 20px; text-align: right;">
                <button type="submit" name="add_to_cart" value="1" 
                        style="background: #2196F3; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;">
                    💾 Remember selected
                </button>
            </div>

            <div class="gallery-grid" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
                <?php foreach ($paginatedImages as $image): ?>
                    <?php 
                        $imgData = (array)$image; 
                        $id = (string)$imgData['_id'];
                        $filename = $imgData['filename'] ?? 'default.png';
                        $title = htmlspecialchars($imgData['title'] ?? 'Untitled');
                        $author = htmlspecialchars($imgData['author'] ?? 'Unknown');

                        $isChecked = isset($_SESSION['cart'][$id]) ? 'checked' : '';
                    ?>
                    <div class="gallery-item" style="border: 1px solid #444; border-radius: 8px; overflow: hidden; width: 250px; background-color: #222;">
                        <a href="images/<?= $filename ?>" target="_blank" style="display: block;">
                            <img src="images/thumbnails/<?= $filename ?>" alt="<?= $title ?>" style="width: 100%; height: auto; display: block;">
                        </a>
                        
                        <div class="photo-info" style="padding: 10px; text-align: left;">
                            <strong style="color: #c6b3ff; display: block; margin-bottom: 5px;"><?= $title ?></strong>
                            <small style="color: #aaa;">by <?= $author ?></small>
                            
                            <div style="margin-top: 10px; border-top: 1px solid #444; padding-top: 10px;">
                                <label style="color: white; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                                    <input type="checkbox" name="selected_ids[]" value="<?= $id ?>" <?= $isChecked ?>>
                                    Select
                                </label>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="pagination" style="margin-top: 30px; text-align: center;">
                <?php if ($currentPage > 1): ?>
                    <a href="index.php?action=gallery&page=<?= $currentPage - 1 ?>" style="color: white; margin: 0 10px; text-decoration: none;">
                        &laquo; Previous
                    </a>
                <?php else: ?>
                    <span style="color: #555; margin: 0 10px;">&laquo; Previous</span>
                <?php endif; ?>

                <span style="font-weight: bold; margin: 0 10px;">
                    Page <?= $currentPage ?> of <?= $totalPages ?>
                </span>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="index.php?action=gallery&page=<?= $currentPage + 1 ?>" style="color: white; margin: 0 10px; text-decoration: none;">
                        Next &raquo;
                    </a>
                <?php else: ?>
                    <span style="color: #555; margin: 0 10px;">Next &raquo;</span>
                <?php endif; ?>
            </div>

        <?php endif; ?>
    </form>
    </section>

<?php include 'views/footer.php'; ?>