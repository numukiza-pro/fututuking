<?php
if(isset($_POST['signin'])){
    $name = $_POST['name'];
    $password = $_POST['password'];


    $conn = mysqli_connect('localhost','root','','futureking');

    $sql = "INSERT INTO signin(name,password) VALUES ('$name','$password')";
    $result = mysqli_query($conn,$sql);
    if($result==true){
        header("location: signin2.php");
    }
}
?>