<?php
include("database.php");
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['admin_username']; ?>!</h2>
    <p>This is your dashboard.</p>
    <a href="admin_logout.php">Logout</a>
</body>
</html>

<?php
if (isset($_GET['delete_review'])) {
    $review_id = (int)$_GET['delete_review'];
    $stmt = $conn->prepare("DELETE FROM review WHERE review_ID = ?");
    $stmt->bind_param('i', $review_id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_dashboard.php");
    exit;
}


$review_sql = "SELECT review.review_ID, review.rating, review.comment, review.date, user.name AS user_name, products.name AS product_name 
               FROM review 
               JOIN user ON review.user_id = user.ID 
               JOIN products ON review.P_id = products.P_ID 
               ORDER BY review.date DESC";
$reviews = $conn->query($review_sql);

$wishlist_sql = "SELECT wishlist.name, wishlist.P_name, wishlist.wish, user.name AS user_name 
                 FROM wishlist 
                 JOIN user ON wishlist.user_ID = user.ID";
$wishlist = $conn->query($wishlist_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style_admin.css"> 
</head>
<body>
    <h1>Admin Panel</h1>
    <section>
        <h2>Manage Reviews</h2>
        <?php if ($reviews->num_rows > 0): ?>
            <?php while ($r = $reviews->fetch_assoc()): ?>
                <div style="border:1px solid #ccc; padding:10px; margin:10px;">
                    <p><strong>User:</strong> <?php echo htmlspecialchars($r['user_name']); ?></p>
                    <p><strong>Product:</strong> <?php echo htmlspecialchars($r['product_name']); ?></p>
                    <p><strong>Rating:</strong> <?php echo $r['rating']; ?>/5</p>
                    <p><?php echo nl2br(htmlspecialchars($r['comment'])); ?></p>
                    <p><em>Date:</em> <?php echo $r['date']; ?></p>
                    <a href="?delete_review=<?php echo $r['review_ID']; ?>" onclick="return confirm('Are you sure you want to delete this review?');">Delete</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No reviews found.</p>
        <?php endif; ?>
    </section>

    <section>
        <h2>User Wishlist</h2>
        <?php if ($wishlist->num_rows > 0): ?>
            <table border="1" cellpadding="8">
                <tr>
                    <th>User</th>
                    <th>Product Name</th>
                    <th>Wish</th>
                </tr>
                <?php while ($w = $wishlist->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($w['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($w['P_name']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($w['wish'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No wishlist entries found.</p>
        <?php endif; ?>
    </section>

    <section>
        <h2>Add New Product</h2>
        <form action="add_product.php" method="POST" enctype="multipart/form-data">
            <label>Product Name:</label><br>
            <input type="text" name="name" required><br><br>

            <label>Type:</label><br>
            <input type="text" name="type" required><br><br>

            <label>Skin Type:</label><br>
            <input type="text" name="skin_type" required><br><br>

            <label>Product Image:</label><br>
            <input type="file" name="image" accept="image/*" required><br><br>

            <button type="submit">Add Product</button>
        </form>
    </section>
</body>
</html>