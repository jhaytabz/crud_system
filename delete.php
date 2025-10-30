<?php
include_once 'db.php';
$conn = connection();

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(isset($_POST['delete'])){
        $id = $_POST['id'];
        $sql = "DELETE FROM students WHERE id = '$id'";
        if(mysqli_query($conn, $sql)){
            echo "successfully deleted";
            header("Location: index.php");
            exit();
        }else {
            echo "theres an error deleting this file";
        }
    }else {
        echo "please try again later";
    }
}



?>