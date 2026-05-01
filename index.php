<?php
session_start();
if (!isset($_SESSION["user"])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowTrust: Trusted skincare reviews and recommendations</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <header>
        <h1>GlowTrust: Trusted skincare reviews and recommendations</h1>
        <nav>
            <ul>
                <li><a href="#user">User</a></li>
                <li><a href="#recommendation">Recommendation</a></li>
                <li><a href="#products">Products</a></li>
                <!--<li><a href="#reviews">Reviews</a></li>-->
                <li><a href="#wishlist">Wishlist</a></li>
                <li><a href="#routine">Routine</a></li>
                <li><a href="#survey">Survey</a></li>
            </ul>
        </nav>
    </header>
    
    <section id="user">
        <a href="profile.php"><h2>User Account and personalization</h2></a>
        <p>.</p>
    </section>
    
    <section id="recommendation">
        <a href="recommendation.php"><h2>User Recommendation</h2></a>
        <p>Find the best skincare products tailored for your skin.</p>
    </section>
    
    <section id="product">
        <a href="pro.php"><h2>Product Search & Filtering</h2></a>
        <p>Browse and filter skincare products based on your needs.</p>
    </section>
    
    <!--<section id="reviews">
        <a href="rev1.php"><h2>Product Reviews</h2></a>
        <p>See what others are saying and leave your own reviews.</p>
    </section>-->
    
    <section id="wishlist">
        <a href="wishlist.php"><h2>Wishlist</h2></a>
        <p>Save your favorite products for later.</p>
    </section>
    
    <section id="routine">
        <h2>Personalized Daily Skin Care Routine</h2>
        <p>Read expert skincare tips and advice.</p>
    </section>

    <section id="survey">
        <a href="survey.php"><h2>User Satisfaction Survey</h2></a>
        <p>Give your valueable opinion for our website.</p>
    </section>

    <!--<section id="admin">
        <h2>Admin Panel</h2>
        <p>Read expert skincare tips and advice.</p>
    </section>-->
    
    <center><a href="logout.php" class="btn btn-warning"><input type="submit" name="logout" value="Logout"></a></center>

    <footer>
        <p>&copy; 2025 Skincare Hub. All rights reserved.</p>
    </footer>
</body>
</html>
