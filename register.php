<?php
if(isset($_SESSION)){
    session_start();
}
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
    <a href="login.php">Login</a>
    <br><br>
    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
      Register Form: <br><br>
      Username:
      <input type="text" name="username" id="" required><br><br>
      Password:
      <input type="password" name="password" id="" required><br><br>
      Confirm Password:
      <input type="password" name="confirm" id="" required><br><br>
      <input type="submit" name="submit" value="Register">

    </form>
    
</body>
</html>

<?php
  
   if($_SERVER['REQUEST_METHOD'] == "POST"){
      if(isset($_POST['submit'])){
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = $_POST['password'];
        $confirm = mysqli_real_escape_string($conn, $_POST['confirm']);
       $hash = password_hash($password, PASSWORD_DEFAULT);
         if($password === $confirm){
        $sql = "INSERT INTO users (username, password) VALUES 
         ('$username','$hash')";
            if(mysqli_query($conn, $sql)){
                echo "successful inserted data";
                header("Location: login.php");
                exit();
            }else {
                echo "sorry there an error";
            }

         }else {
            echo "password missmatch";
         }
      }else {
        echo "please update your browser";
      }
   }


?>