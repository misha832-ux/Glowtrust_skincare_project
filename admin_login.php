<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            font-family: Arial;
            background: #e0e0e0;
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
        }
        .login-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 300px;
        }
        .login-form h2 {
            text-align: center;
        }
        .login-form input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        .login-form button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            cursor: pointer;
        }
        .login-form button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <form class="login-form" action="admin_login.php" method="POST">
        <h2>Admin Login</h2>
        <input type="text" name="admin_name" placeholder="Username or Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
        <!--<div>
           <p>Not registered yet? <a href="admin_reg.php">Register Here</a></p>
        </div>-->
    </form>
</body>
</html>

<?php
include("database.php");
session_start();

if (isset($_POST['login'])) {
    $username_or_email = trim($_POST['admin_name']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE admin_name=? OR email=?");
    $stmt->bind_param("ss", $username_or_email, $username_or_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['A_ID'];
            $_SESSION['admin_username'] = $admin['admin_name'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No admin found with that username or email.";
    }
}
?>