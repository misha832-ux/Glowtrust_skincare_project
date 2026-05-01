<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_ID'])) {
   //echo "You must be logged in to add to your wishlist.";
   header("Location: login.php");
   exit;
}

include("database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);
    $product = filter_input(INPUT_POST, "product", FILTER_SANITIZE_SPECIAL_CHARS);
    $description = filter_input(INPUT_POST, "description", FILTER_SANITIZE_SPECIAL_CHARS);
    $user_ID = $_SESSION['user_ID'];
    if ($name && $product && $description) {
        $stmt = $conn->prepare("INSERT INTO wishlist (name, P_name, wish, user_ID) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sssi', $name, $product, $description, $user_ID);
        $stmt->execute();
        $stmt->close();
        echo "<p style='color:green;text-align:center;'>Wish added successfully!</p>";
    } else {
        echo "<p style='color:red;text-align:center;'>Please fill in all fields.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist Form</title>
    <link rel="stylesheet" href="style4.css">
</head>
<body>
    <div class="wishlist-container">
        <h1>Your Wishlist</h1>
        <form action="#" method="POST">
            <div class="form-group">
                <label for="name">Your Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label for="product">Product Name:</label>
                <input type="text" id="product" name="product" placeholder="Enter product name" required>
            </div>

            <!--<div class="form-group">
                <label for="shop">Shop + Location:</label>
                <input type="text" id="shop" name="shop" placeholder="Enter shop and location" required>
            </div>-->

            <div class="form-group">
                <label for="description">Describe Your Wish:</label>
                <textarea id="description" name="description" placeholder="Describe why you wish for this product..." required></textarea>
            </div>

            <button type="submit">Add to Wishlist</button>
        </form>
    </div>
</body>
</html>