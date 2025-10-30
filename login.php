<?php
 session_start();
include_once 'db.php';
$conn = connection();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <br><br>
        <a id="edit_link" href="index.php">Dashboard</a>
    <br><br>
   

    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
      Login Form: <br><br>
      Username:
      <input type="text" name="username" id="" required><br><br>
      Password:
      <input type="password" name="password" id="" required><br><br>
   
      <input type="submit" name="submit" value="Login">

    </form> <br><br>
      Don't Have An Account? Register: 
       <a href="register.php">Register</a>
</body>
</html>

<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(isset($_POST['submit'])){
        $username = mysqli_real_escape_string($conn, $_POST["username"]);
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) == 1){
            $user = mysqli_fetch_assoc($result);

            if(password_verify($password, $user["password"])){
                $_SESSION['username'] = $user['username'];
                header("Location: index.php");
                exit();
            }else {
                echo "Invalid Credentials";
            }
        }else {
            echo "invalid account";
        }


    }else {
        echo "no user found";
    }
}


?>