<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_ID'])) {
    header("Location: login.php");
    exit();
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

if ($search) {
    $sql = "SELECT * FROM products 
            WHERE name LIKE '%$search%' 
               OR type LIKE '%$search%' 
               OR skin_type LIKE '%$search%' 
            ORDER BY type, name";
} 
else {
    $sql = "SELECT * FROM products ORDER BY type, name";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>All Products</title>
    <link rel="stylesheet" href="style8.css">
</head>
<body>

<header>
    <h1>Skincare Products</h1>
    <form method="GET" action="" style="text-align:center; margin: 20px;">
        <input type="text" name="search" placeholder="Search by name or type" value="<?php echo htmlspecialchars($search); ?>" />
        <button type="submit">Search</button>
    </form>
</header>

<div class="product-list">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="product-card">
                <a href="review.php?id=<?php echo $row['P_ID']; ?>">
                <img src="<?php echo $row['image_path']; ?>" alt="<?php echo $row['name']; ?>">
                <h3><?php echo $row['name']; ?></h3></a>
                <p><strong>Type:</strong> <?php echo ucfirst($row['type']); ?></p>
                <p><strong>Skin Type:</strong> <?php echo ucfirst($row['skin_type']); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No products found.</p>
    <?php endif; ?>
</div>

</body>
</html>