<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $district = $_POST['district'];
    $school = $_POST['school'];
    $gender = $_POST['gender'];

    $conn = mysqli_connect('localhost','root','','futureking');

    $sql = "INSERT INTO student(name,district,school,gender) VALUES ('$name','$district','$school','$gender')";
    $result = mysqli_query($conn,$sql);
    if($result==true){
        header("location: people.php");
    }
}
?>