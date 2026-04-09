<?php
session_start();
require 'db.php';

// FR2: Lấy dữ liệu cho các phần theo Wireframe
$categories = $pdo->query("SELECT * FROM type LIMIT 6")->fetchAll();
$popular_restaurants = $pdo->query("SELECT * FROM restaurant LIMIT 3")->fetchAll();
$nearby_dishes = $pdo->query("SELECT m.*, r.name as res_name FROM menuitem m JOIN restaurant r ON m.restaurant_id = r.restaurant_id WHERE m.status = 'available' LIMIT 4")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Foodies - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="logo"><h1>FOODIES</h1></div>
        <nav class="main-nav">
            <a href="index.php" class="active">Browse</a>
            <a href="#">Offers</a>
            <a href="#">Fast Delivery</a>
            <a href="#">Become a Partner</a>
        </nav>
        <div class="account-settings">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="btn-login">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login/Register</a>
            <?php endif; ?>
            <span class="icons">👤 🛒 ⚙️</span>
        </div>
    </header>

    <main class="container">
        <!-- Section: Categories cards[cite: 5] -->
        <section class="section-container">
            <h3 class="section-title">Categories cards</h3>
            <div class="category-grid">
                <?php foreach($categories as $cat): ?>
                <div class="category-card">
                    <div class="placeholder-icon">🍲</div>
                    <p><?php echo $cat['type_name']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Section: Popular Nearby Restaurants[cite: 5] -->
        <section class="section-container">
            <h3 class="section-title">Popular Nearby Restaurants</h3>
            <div class="filter-bar">
                <select><option>Rating ⌄</option></select>
                <select><option>Price ⌄</option></select>
                <select><option>Time ⌄</option></select>
                <select><option>Distance ⌄</option></select>
            </div>
            
            <div class="restaurant-grid">
                <?php foreach($popular_restaurants as $res): ?>
                <div class="restaurant-card">
                    <div class="res-image-box">IMAGE</div>
                    <div class="res-details">
                        <h4><?php echo $res['name']; ?></h4>
                        <div class="rating">⭐⭐⭐⭐⭐ (1 count)</div>
                        <div class="delivery-info">🕒 Delivery Time</div>
                        <p class="description"><?php echo substr($res['description'], 0, 80); ?>...</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Section: Nearby Dishes[cite: 5] -->
        <section class="section-container">
            <h3 class="section-title">Nearby Dishes</h3>
            <div class="dish-grid">
                <?php foreach($nearby_dishes as $dish): ?>
                <div class="dish-card-sketch">
                    <div class="dish-image-box">DISH</div>
                    <h4><?php echo $dish['name']; ?></h4>
                    <p class="dish-price">$<?php echo number_format($dish['price']/1000, 2); ?></p>
                </div>
                <?php endforeach; ?>
                <div class="next-arrow"> ❯ </div>
            </div>
        </section>
    </main>

    <!-- Footer: Full-width footer (5 columns)[cite: 5] -->
    <footer class="wireframe-footer">
        <div class="container footer-columns">
            <div class="f-col">
                <h4>About Foodies</h4>
                <a href="#">About Foodies</a>
                <a href="#">Our Missions</a>
                <a href="#">Feedbox Information</a>
            </div>
            <div class="f-col">
                <h4>Support</h4>
                <a href="#">Contact Us</a>
                <a href="#">Customer Support</a>
                <a href="#">Content Loans</a>
            </div>
            <div class="f-col">
                <h4>Legal</h4>
                <a href="#">Contact Us</a>
                <a href="#">Legal Coverings</a>
                <a href="#">Report a Partner</a>
            </div>
            <div class="f-col">
                <h4>Explore</h4>
                <a href="#">About</a>
                <a href="#">Legal</a>
                <a href="#">Privacy Policy</a>
            </div>
            <div class="f-col social-col">
                <h4>Social Media</h4>
                <div class="social-circles">
                    <span>ⓕ</span> <span>ⓣ</span> <span>ⓘ</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>