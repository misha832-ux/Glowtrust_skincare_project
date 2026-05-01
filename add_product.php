<?php
include("database.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $skin_type = $conn->real_escape_string($_POST['skin_type']);
    $target_dir = "uploads/";
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $unique_name = uniqid() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $unique_name;

    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed = ["jpg", "jpeg", "png", "gif"];
    
    if (in_array($imageFileType, $allowed)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO products (name, type, skin_type, image_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $type, $skin_type, $target_file);
            if ($stmt->execute()) {
                echo "<p style='color:green;'>Product added successfully!</p>";
                echo "<a href='admin_dashboard.php'>Go back to dashboard</a>";
            } else {
                echo "<p style='color:red;'>Error adding product to database.</p>";
            }
            $stmt->close();
        } else {
            echo "<p style='color:red;'>Failed to upload image.</p>";
        }
    } else {
        echo "<p style='color:red;'>Only JPG, JPEG, PNG, and GIF files are allowed.</p>";
    }
}
?>