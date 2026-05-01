<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_ID'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_ID'];

// On form submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $skin_type = $_POST['skin_type'];
    $stmt = $conn->prepare("UPDATE user SET name = ?, skin_type = ? WHERE ID = ?");
    $stmt->bind_param("ssi", $name, $skin_type, $user_id);
    $stmt->execute();
    header("Location: profile.php");
    exit();
}

// Fetch user
$stmt = $conn->prepare("SELECT name, skin_type FROM user WHERE ID = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style12.css">
</head>
<body>
    <form method="POST" enctype="multipart/form-data">
        <h2>Edit Profile</h2>
        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br><br>

        <label>Skin Type:</label><br>
        <select name="skin_type" required>
            <option value="">Select</option>
            <?php
            $types = ["oily", "dry", "combination", "sensitive", "normal", "acne-prone"];
            foreach ($types as $type) {
                $selected = ($user['skin_type'] == $type) ? "selected" : "";
                echo "<option value='$type' $selected>" . ucfirst($type) . "</option>";
            }
            ?>
        </select><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>