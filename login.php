<?php
session_start();
if (isset($_SESSION["user"])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    if (isset($_POST["login"])){
       $email=$_POST["email"];
       $password=$_POST["password"];
       require_once "database.php";
       $sql="SELECT * FROM user WHERE email='$email'";
       $result=mysqli_query($conn, $sql);
       $user=mysqli_fetch_array($result, MYSQLI_ASSOC);
       if($user){
          if (password_verify($password,$user["password"])){
             //session_start();
             $_SESSION["user"]="yes";
             $_SESSION["user_ID"] = $user["ID"];
             header("Location: index.php");
             die();
          }
          else{
             echo "<div class='alert alert-danger'>Password does not match</div>";
          }
       }
       else{
          echo "<div class='alert alert-danger'>Email does not match</div>";
       }
    }
    ?>
    <form action="login.php" method="post">
       <div id="a1">
            <h1><i>GlowTrust: Trusted skincare reviews and recommendations</i></h1><br>
       </div>
       <div id="box1">
            <h2>Login</h2><br>
            <input type="email" name="email" placeholder="Enter Email"><br><br>
            <input type="password" name="password" placeholder="Enter Password"><br><br><br>
            <input type="submit" name="login" value="Login">
            <div>
               <p>Not registered yet?<a href="registration.php">Register Here</a></p>
            </div>
       </div>

    </form>
</body>
</html>