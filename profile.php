<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_ID'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_ID'];

// Fetch user info
$stmt = $conn->prepare("SELECT name, email, skin_type FROM user WHERE ID = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Fetch wishlist
$wish_stmt = $conn->prepare("SELECT P_name, wish FROM wishlist WHERE user_ID = ?");
$wish_stmt->bind_param("i", $user_id);
$wish_stmt->execute();
$wishlist = $wish_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Profile</title>
    <link rel="stylesheet" href="style11.css">
</head>
<body>
    <h1>Your Profile</h1>

    <div class="profile-info">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Skin Type:</strong> <?php echo htmlspecialchars($user['skin_type']); ?></p>
        <a href="edit_profile.php">Edit Profile</a>
    </div>

    <h3>Your Wishlist</h3>
    <?php if ($wishlist->num_rows > 0): ?>
        <ul>
            <?php while ($wish = $wishlist->fetch_assoc()): ?>
                <li><strong><?php echo htmlspecialchars($wish['P_name']); ?>:</strong> <?php echo htmlspecialchars($wish['wish']); ?></li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No items in wishlist.</p>
    <?php endif; ?>
</body>
</html>