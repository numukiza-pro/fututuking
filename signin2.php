<?php
if(isset($_POST['signin'])){
    $name = $_POST['name'];
    $password = $_POST['password'];


    $conn = mysqli_connect('localhost','root','','futureking');

    $sql = "SELECT * FROM signin where name='$name' and password='$password'";
    $result = mysqli_query($conn,$sql);
    $return=mysqli_num_rows($result);
    if($return==FALSE){
        echo"<script>alert('incorrect password')</script>";
    }
    else{
        header("location: index.php");
    }
}
?>