<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cards and Magic Tricks</title>
    <link rel="stylesheet" href="assets/css/style.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/dark-hive/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
</head>
<body>
    <noscript>
        <div class="noscript-overlay">
            <div class="noscript-content">
                <h2>⚠️ JavaScript Required</h2>
                <p>Please activate JavaScript to use this site.</p>
            </div>
        </div>
    </noscript>

    <header>
        <h1>Card Games</h1>
        <p>Learn simple games to play with your friends!</p>
        
        <nav>
            <a href="index.php?action=home">🏠 Home</a>
            <a href="index.php?action=gallery">🖼️ Gallery</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?action=upload">📷 Upload Photo</a>
                
                <div class="user-profile-display">
                    <?php $profileImg = $_SESSION['profile_image'] ?? 'default.png'; ?>
                    <img src="ProfilesFoto/<?= htmlspecialchars($profileImg) ?>" alt="Profile" class="user-mini-thumb">
                    <span>Hello, <?= htmlspecialchars($_SESSION['login']) ?></span>
                </div>
                
                <a href="index.php?action=logout" class="logout-link">🚪 Logout</a>
                
                <?php include 'views/partial_cart_icon.php'; ?>

            <?php else: ?>
                <a href="index.php?action=login">🔑 Login</a>
                <a href="index.php?action=register">📝 Register</a>
            <?php endif; ?>
        </nav>

        <button id="theme-toggle">☀️ Light Mode</button>
    </header>

    <main>