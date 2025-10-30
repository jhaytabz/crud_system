<?php
include_once 'db.php';
$conn = connection();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <br><br>
    <a id="edit_link" href="index.php">Back</a>
    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
    ADD STUDENT FORM: <br><br>
    FIRSNAME:
    <input type="text" name="firstname" id=""><br><br>
    LASTNAME:
    <input type="text" name="lastname" id=""><br><br>
    Gender:
    <select name="gender" id="">
        <option value=""></option>
        <option value="male">MALE</option>
        <option value="female">FEMALE</option>
    </select>
    <br><br>
    AGE:
     <select name="age" id="">
        <option value=""></option>
        <option value="16">16</option>
        <option value="17">17</option>
        <option value="18">18</option>
        <option value="19">19</option>
        <option value="20">20</option>
        <option value="21">21</option>
        <option value="22">22</option>
        <option value="23">23</option>
        <option value="24">24</option>
        <option value="25">25</option>
    </select>
    <br><br>
    SECTION:
     <select name="section" id="">
        <option value=""></option>
        <option value="I">I</option>
        <option value="II">II</option>
        <option value="III">III</option>
        <option value="IV">IV</option>
        <option value="V">V</option>
        <option value="VI">VI</option>
    </select>
    <br><br>
    <input type="submit" name="submit" value="ADD" >
    </form>
</body>
</html>

<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(isset($_POST['submit'])){
        $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
        $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $age = mysqli_real_escape_string($conn, $_POST['age']);
        $section = mysqli_real_escape_string($conn, $_POST['section']);

    $sql = "INSERT INTO students (firstname, lastname, gender, age, section)
         VALUES ('$firstname','$lastname','$gender','$age','$section')";
    if(mysqli_query($conn, $sql)){
        echo "Succecfully inserted";
        header("Location: index.php");
        exit();
    }else {
        echo "sorry theres an error";
    }

    }else {
        echo "please try again later";
    }
}



?>