<?php include 'views/header.php'; ?>

<div class="form-container" style="max-width: 400px; margin: 0 auto; padding: 20px;">
    <h2>📝 Create an Account</h2>

    <?php if (isset($error_msg) && $error_msg): ?>
        <div style="background-color: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            ⚠️ <?= htmlspecialchars($error_msg) ?>
        </div>
    <?php endif; ?>

    <form action="index.php?action=register" method="post" enctype="multipart/form-data">
            <div style="margin-bottom: 15px;">
            <label for="email">E-mail Address:</label><br>
            <input type="email" name="email" id="email" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="login">Username (Login):</label><br>
            <input type="text" name="login" id="login" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="pass1">Password:</label><br>
            <input type="password" name="pass1" id="pass1" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="pass2">Repeat Password:</label><br>
            <input type="password" name="pass2" id="pass2" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="profile_file">Profile Photo (JPG/PNG):</label><br>
            <input type="file" name="profile_file" id="profile_file" required accept="image/png, image/jpeg">
        </div>

        <input type="submit" value="Register Now" style="cursor: pointer; padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 5px;">
    </form>
</div>

<?php include 'views/footer.php'; ?>