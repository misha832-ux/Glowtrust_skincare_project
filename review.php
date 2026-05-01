<?php
session_start();
include 'database.php';

$product_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_ID'] ?? null;
$stmt = $conn->prepare("SELECT * FROM products WHERE P_ID = ?");
$stmt->bind_param('i', $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();


$stmt = $conn->prepare("SELECT r.rating, r.comment, r.date, u.name 
                        FROM review r JOIN user u ON r.user_ID = u.ID 
                        WHERE r.P_id = ? ORDER BY r.date DESC");
$stmt->bind_param('i', $product_id);
$stmt->execute();
$reviews = $stmt->get_result();


$stmt = $conn->prepare("SELECT AVG(rating) AS avg_rating FROM review WHERE P_id = ?");
$stmt->bind_param('i', $product_id);
$stmt->execute();
$avg = $stmt->get_result()->fetch_assoc()['avg_rating'] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $product['name']; ?> - Reviews</title>
    <link rel="stylesheet" href="style10.css">
</head>
<body>
    <h1><?php echo $product['name']; ?> - Product Reviews</h1>
    <p><strong>Type:</strong> <?php echo $product['type']; ?></p>
    <p><strong>Skin Type:</strong> <?php echo $product['skin_type']; ?></p>

    <h3>Average Rating: <?php echo $avg ? round($avg, 1) : 'No ratings yet'; ?>/5</h3>

    <h3>Customer Reviews</h3>
    <?php if ($reviews->num_rows > 0): ?>
        <?php while ($r = $reviews->fetch_assoc()): ?>
            <div class="review">
                <strong><?php echo htmlspecialchars($r['name']); ?></strong> rated <?php echo $r['rating']; ?>/5
                <p><?php echo nl2br(htmlspecialchars($r['comment'])); ?></p>
                <small>Reviewed on <?php echo $r['date']; ?></small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No reviews yet. Be the first to review!</p>
    <?php endif; ?>

    <?php if ($user_id): ?>
        <h3>Leave a Review</h3>
        <form method="POST">
            <label>Rating:
                <select name="rating" required>
                    <option value="1">1 - Poor</option>
                    <option value="2">2 - Fair</option>
                    <option value="3">3 - Good</option>
                    <option value="4">4 - Very Good</option>
                    <option value="5">5 - Excellent</option>
                </select>
            </label><br><br>
            <label>Comment:<br>
                <textarea name="comment" required></textarea>
            </label><br><br>
            <button type="submit">Submit Review</button>
        </form>
    <?php else: ?>
        <p><a href="login.php">Login</a> to leave a review.</p>
    <?php endif; ?>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && $user_id) {
    $rating = (int) $_POST['rating'];
    $comment = htmlspecialchars(trim($_POST['comment']));

    if ($rating && $comment) {
        $stmt = $conn->prepare("INSERT INTO review (rating, comment, user_ID, P_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isii", $rating, $comment, $user_id, $product_id);
        $stmt->execute();
        header("Location: review.php?id=$product_id");
        exit;
    }
}
?>
</body>
</html>