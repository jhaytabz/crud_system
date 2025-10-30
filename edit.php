<?php
include_once 'db.php';
$conn = connection();

$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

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
        <a id="edit_link" href="index.php">Back</a>
    <br><br>
    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
    ADD STUDENT FORM: <br><br>
    FIRSNAME:
    <input type="text" name="firstname" id="" value="<?php echo $row['firstname']; ?>"><br><br>
    LASTNAME:
    <input type="text" name="lastname" id="" value="<?php echo $row['lastname']; ?>"><br><br>
       AGE:
     <select name="age" id="">
        <option value=""></option>
        <option value="16" <?php echo ($row['age'] == "16")? 'selected' : ' '; ?> >16</option>
        <option value="17" <?php echo ($row['age'] == "17")? 'selected' : ' '; ?> >17</option>
        <option value="18" <?php echo ($row['age'] == "18")? 'selected' : ' '; ?> >18</option>
        <option value="19" <?php echo ($row['age'] == "19")? 'selected' : ' '; ?> >19</option>
        <option value="20" <?php echo ($row['age'] == "20")? 'selected' : ' '; ?> >20</option>
        <option value="21" <?php echo ($row['age'] == "21")? 'selected' : ' '; ?> >21</option>
        <option value="22" <?php echo ($row['age'] == "22")? 'selected' : ' '; ?> >22</option>
        <option value="23" <?php echo ($row['age'] == "23")? 'selected' : ' '; ?> >23</option>
        <option value="24" <?php echo ($row['age'] == "24")? 'selected' : ' '; ?> >24</option>
        <option value="25" <?php echo ($row['age'] == "25")? 'selected' : ' '; ?> >25</option>
    </select><br><br>
    Gender:
    <select name="gender" id="">
        <option value=""></option>
        <option value="male"<?php echo ($row['gender'] == "male")? 'selected' : ' ';?>>MALE</option>
        <option value="female"<?php echo ($row['gender'] == "female")? 'selected' : ' ';?>>FEMALE</option>
    </select>
    <br><br>
 
   
    SECTION:
     <select name="section" id="">
        <option value=""></option>
        <option value="I" <?php echo ($row['section'] == "I")? 'selected' : ' '; ?> >I</option>
        <option value="II" <?php echo ($row['section'] == "II")? 'selected' : ' '; ?> >II</option>
        <option value="III" <?php echo ($row['section'] == "III")? 'selected' : ' '; ?> >III</option>
        <option value="IV" <?php echo ($row['section'] == "IV")? 'selected' : ' '; ?> >IV</option>
        <option value="V" <?php echo ($row['section'] == "V")? 'selected' : ' '; ?> >V</option>
        <option value="VI" <?php echo ($row['section'] == "VI")? 'selected' : ' '; ?> >VI</option>
    </select>
    <br><br>
    <input type="submit" name="submit" value="UPDATE" >
    </form>
</body>
</html>

<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(isset($_POST['submit'])){
        $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
        $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
        $age = mysqli_real_escape_string($conn, $_POST['age']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $section = mysqli_real_escape_string($conn, $_POST['section']);
       
        $sql = " UPDATE students SET firstname = '$firstname', lastname = 
        '$lastname', age = '$age', gender = '$gender', section = '$section' WHERE id = '$id' ";
        if(mysqli_query($conn, $sql)){
            echo "Successfull inserted";
            header("Location: index.php");
            exit();
        }else {
            echo "sorry we cant update theres an error";
        }
    }else {
        echo "please try again later";
    }
}



?>