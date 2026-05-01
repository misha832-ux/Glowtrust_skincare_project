<!DOCTYPE html>
<html>
<head>
    <title>Admin Registration</title>
    <style>
        body {
            font-family: Arial;
            background: #f0f0f0;
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
        }
        .register-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 300px;
        }
        .register-form h2 {
            text-align: center;
        }
        .register-form input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        .register-form button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            cursor: pointer;
        }
        .register-form button:hover {
            background: #218838;
        }
    </style>
</head>
<body>
   <?php
        
   if (isset($_POST["register"])){
            $admin_name=$_POST["admin_name"];
            $email=$_POST["email"];
            $password=$_POST["password"];
            $errors=array();
            $passwordHash=password_hash($password, PASSWORD_DEFAULT);
            if (empty($admin_name) OR empty($email) OR empty($password)){
               array_push($errors,"All fields are required");
            }
            if (!filter_var($email,FILTER_VALIDATE_EMAIL)){
               array_push($errors,"Email is not valid");
            }
            if (strlen($password)<8){
                array_push($errors,"Password must be at least 8 characters long");
            }
            require_once "database.php";
            $sql="SELECT * FROM admin WHERE email='$email'";
            $result=mysqli_query($conn, $sql);
            $rowCount=mysqli_num_rows($result);
            if ($rowCount>0){
                array_push($errors,"Email already exists");
            }
            if (count($errors)>0){
                foreach ($errors as $error){
                    echo "<div class='alert alert-danger'>$error</div>";
                }
            }
            else{
    
                $sql="INSERT INTO admin (admin_name, email, password) VALUES (?,?,?)";
                $stmt=mysqli_stmt_init($conn);
                $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
                if($prepareStmt){
                    mysqli_stmt_bind_param($stmt,"sss",$admin_name,$email,$passwordHash);
                    mysqli_stmt_execute($stmt);
                    echo "<div class='alert alert-success'>You are registered successfully.</div>";
                }
                else{
                    die("Something went wrong");
                }
            }

   }
   ?>
   <form class="register-form" action="admin_reg.php" method="POST">
        <h2>Admin Register</h2>
        <input type="text" name="admin_name" placeholder="Admin_name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
        <div>
            <p>Already registered! <a href="admin_login.php">Login Here</a></p>
        </div>
   </form>
</body>
</html>