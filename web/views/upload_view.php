<?php 
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?action=login");
    exit;
}

include 'views/header.php'; 
?>

<section id="upload-section" style="max-width: 600px; margin: 0 auto; padding: 20px;">
    
    <h2>Upload a Photo 📷</h2>
    <p>Share your best card game moments! (Max 1MB, PNG/JPG only)</p>
    
    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] === 'success'): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #c3e6cb;">
                ✅ Upload successful! Your photo is now in the gallery.
            </div>
        <?php elseif ($_GET['status'] === 'error'): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">
                ❌ Error: <?= htmlspecialchars($_GET['msg'] ?? 'Unknown error') ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="index.php?action=upload_file" method="POST" enctype="multipart/form-data" style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px; border: 1px solid #444;">
        
        <div class="form-row" style="margin-bottom: 15px;">
            <label for="title" style="display:block; margin-bottom: 5px;">Photo Title:</label>
            <input type="text" id="title" name="title" placeholder="e.g. Royal Flush" required 
                   style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
        </div>

        <div class="form-row" style="margin-bottom: 15px;">
            <label for="author" style="display:block; margin-bottom: 5px;">Author (You):</label>
            <input type="text" id="author" name="author" 
                   value="<?= htmlspecialchars($_SESSION['login'] ?? 'User') ?>" 
                   readonly 
                   style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #555; background-color: #333; color: #ccc; cursor: not-allowed;">
        </div>

        <div class="form-row" style="margin-bottom: 20px;">
            <label for="photo" style="display:block; margin-bottom: 5px;">Select Image:</label>
            <input type="file" id="photo" name="photo" accept="image/png, image/jpeg" required
                   style="width: 100%; padding: 10px; background: #fff; border-radius: 5px; color: #333;">
            <small style="display:block; color: #aaa; margin-top: 5px;">* Only .jpg or .png files under 1MB</small>
        </div>

        <button type="submit" style="background-color: #4CAF50; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px;">
            Upload to Gallery
        </button>
    </form>
</section>

<?php include 'views/footer.php'; ?>