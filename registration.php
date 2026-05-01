<?php
session_start();
if (isset($_SESSION["user"])){
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style2.css"> 
</head>

<body>
    <div class="container">
        <?php
        if (isset($_POST["submit"])){
            $name=$_POST["name"];
            $skin_type=$_POST["skin_type"];
            $email=$_POST["email"];
            $password=$_POST["password"];
            $errors=array();
            $passwordHash=password_hash($password, PASSWORD_DEFAULT);
            if (empty($name) OR empty($skin_type) OR empty($email) OR empty($password)){
               array_push($errors,"All fields are required");
            }
            if (!filter_var($email,FILTER_VALIDATE_EMAIL)){
               array_push($errors,"Email is not valid");
            }
            if (strlen($password)<8){
                array_push($errors,"Password must be at least 8 characters long");
            }
            require_once "database.php";
            $sql="SELECT * FROM user WHERE email='$email'";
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
                $sql="INSERT INTO user (name, skin_type, email, password) VALUES (?,?,?,?)";
                $stmt=mysqli_stmt_init($conn);
                $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
                if($prepareStmt){
                    mysqli_stmt_bind_param($stmt,"ssss",$name,$skin_type,$email,$passwordHash);
                    mysqli_stmt_execute($stmt);
                    echo "<div class='alert alert-success'>You are registered successfully.</div>";
                }
                else{
                    die("Something went wrong");
                }
            }

        }
        ?>
        <form action="registration.php" method="post">
            <center><h2>Registration</h2></center><br>
            <div class="form-group">
                <input type="text" class="form-control" name="name" placeholder="Name">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="skin_type" placeholder="Skin_type">
            </div>
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Password">
            </div>
            <div class="form-group">
                <input type="submit" class="btn" value="Register" name="submit">
            </div>
        </form>
        <div>
            <p>Already registered <a href="login.php">Login Here</a></p>
        </div>
</body>
</html>