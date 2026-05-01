<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_ID'])) {
    //echo "Please log in to view recommendations.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_ID'];

$sql = "SELECT skin_type FROM user WHERE ID = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
$skin_type = $user['skin_type'];

$product_sql = "SELECT * FROM products 
                WHERE skin_type = '$skin_type' OR skin_type = 'all'";
$products = $conn->query($product_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recommended Products</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <h1>Recommended for <?php echo ucfirst($skin_type); ?> Skin</h1>
</header>

<div class="product-list">
    <?php if ($products->num_rows > 0): ?>
        <?php while($p = $products->fetch_assoc()): ?>
            <div class="product">
                <a href="product.php?id=<?php echo $p['P_ID']; ?>">
                    <img src="<?php echo $p['image_path']; ?>" alt="<?php echo $p['name']; ?>">
                    <p><?php echo $p['name']; ?></p>
                </a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No products found for your skin type.</p>
    <?php endif; ?>
</div>

</body>
</html>