<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <link rel="stylesheet" href="./css/bootstrap.min.css">
   <link rel="stylesheet" href="./css/bootstrap-icons-1.9.0/bootstrap-icons.css">
   <style>
    #btn{
        width: 17%;
        height: 20vh;
        margin-top: 15%;
        word-spacing: 5px;

    }
    #icon{
        font-size: 50px;
    }
  
 
    
   </style>
</head>
<body>
    <div class="heading">
    <h2 class="text-center">future king system</h2>
    <div class="text-end">
        <a href="help.php" class="btn btn-white">help</a>
        <a href="signin.php" class="btn btn-white">sign in</a>
        <a href="signup.php" class="btn btn-white">sign up</a>
    </div><hr>
    <div class="text-end me-4">
    <a href="create.php" class="btn btn-link"><i class="bi-plus-circle-fill"></i>add new student</a>
    </div>
    </div>
        <h2 class="text-center"><i class="bi-star-fill" id="star"></i>kingbusiness.com</h2>
       
<div class="container-fluid text-center vh-100 bg-white">
    <div class="container-fluid bg-white vh-100" id="a">
    <a href="people.php" class="btn btn-primary" id="btn"><i class="bi-people" id="icon"></i>ALL STUDENT</a>
    <a href="student.php" class="btn btn-secondary" id="btn"><i class="bi-person-fill" id="icon"></i>STUDENT COME IN THIS M/W</a>
    <a href="#" class="btn btn-success" id="btn"><i class="bi-credit-card" id="icon"></i>PAYMENT</a>
    <a href="#" class="btn btn-dark" id="btn"><i class="bi-graph-up" id="icon"></i>TOTAL NUMBER</a>
    <a href="#" class="btn btn-danger" id="btn"><i class="bi-check-circle" id="icon"></i>ALL FINISHED TO PAY</a>
    </div>
</div>    
</body>
</html>