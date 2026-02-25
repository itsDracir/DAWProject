<?php include 'views/header.php'; ?>

<div class="form-container" style="max-width: 400px; margin: 0 auto; padding: 20px; text-align: center;">

    <?php if (isset($_SESSION['user_id'])): ?>
        
        <div class="profile-card" style="border: 1px solid #ddd; padding: 20px; border-radius: 10px; background-color: rgba(255,255,255,0.1);">
            <h3>Welcome back, <?= htmlspecialchars($_SESSION['login']) ?>!</h3>
            
            <p>Your Profile Photo:</p>
            <div style="margin: 20px 0;">
                <img src="ProfilesFoto/<?= htmlspecialchars($_SESSION['profile_image']) ?>" 
                     alt="Profile Thumbnail" 
                     style="border-radius: 50%; border: 3px solid #4CAF50; max-width: 150px;">
            </div>
            
            <a href="index.php?action=logout" class="button" style="display: inline-block; padding: 10px 20px; background-color: #ff6b6b; color: white; text-decoration: none; border-radius: 5px;">
                🚪 Logout
            </a>
        </div>

    <?php else: ?>

        <h2>🔑 Login</h2>

        <?php if (isset($success_msg) && $success_msg): ?>
            <div style="background-color: #dff0d8; color: #3c763d; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                ✅ <?= htmlspecialchars($success_msg) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_msg) && $error_msg): ?>
            <div style="background-color: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                ⚠️ <?= htmlspecialchars($error_msg) ?>
            </div>
        <?php endif; ?>
        
        <form action="index.php?action=login" method="post" style="text-align: left;">
                <div style="margin-bottom: 15px;">
                <label for="login">Username:</label><br>
                <input type="text" name="login" id="login" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label for="pass">Password:</label><br>
                <input type="password" name="pass" id="pass" required style="width: 100%; padding: 8px;">
            </div>

            <div style="text-align: center;">
                <input type="submit" value="Log In" style="cursor: pointer; padding: 10px 20px; background-color: #2196F3; color: white; border: none; border-radius: 5px; width: 100%;">
            </div>
        </form>

        <p style="margin-top: 20px;">
            Don't have an account? <a href="index.php?action=register">Register here</a>
        </p>

    <?php endif; ?>

</div>

<?php include 'views/footer.php'; ?>