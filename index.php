<?php
if(!isset($_SESSION)){
    session_start();
}
include_once 'db.php';
$conn = connection();




$sql = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);


if(!isset($_SESSION['username'])){
    echo "Welcome Student";
}else {
    
    echo "WELCOME " . $_SESSION['username'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><br><br>
    <a id="edit_link" href="insert.php">ADD STUDENT</a>
    <br><br>
    <?php if(isset($_SESSION['username'])){   ?>
    <a id="edit_link" href="logout.php">logout</a>
    <?php } else { ?>
        <a id="edit_link" href="login.php">Login</a>
        <?php } ?>
    <center>
     <br><br>
     
     <h3>ADMIN PAGE</h3><br><br>
     <table>
        <tr>
            <th>ACTION</th>
            <th>Firstname</th>
            <th>Lastname</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Section</th>
        </tr>
         <?php do {  ?>
        <tr>
           
            <td>
                <form action="delete.php" method="post">
                <a id="edit_link" href="edit.php?id=<?php echo $row['id']; ?>">EDIT</a>
                

                <button type="submit" name="delete">DELETE</button>
                <input type="hidden" name="id" id="" 
                value="<?php echo $row['id']; ?>">
                </form>
            </td>
            <td>  <?php echo $row['firstname']; ?> </td>
            <td>  <?php echo $row['lastname']; ?> </td>
            <td>  <?php echo $row['age']; ?> </td>
            <td>  <?php echo $row['gender']; ?> </td>
            <td>  <?php echo $row['section']; ?> </td>

         
        </tr>
           <?php } while($row = mysqli_fetch_assoc($result)); ?>
     </table>
     </center>
</body>
</html>