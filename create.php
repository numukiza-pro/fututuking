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
    </div>
   <div class="container bg-success w-50 ">
    <form action="create1.php" method="post">
        <h2 class="text-end" ><i class="bi-people-fill"></i>add new students</h2><hr>
      <input type="text" name="name" id="" class="form-control" aotocomplete="off" placeholder="Enter your name">
      <input type="text" name="district" id="" class="form-control mt-3" aotocomplete="off" placeholder="Enter your district">
      <input type="text" name="school" id="" class="form-control mt-3" aotocomplete="off" placeholder="Enter school name">
      <input type="radio" name="gender" id="" class="form-check-input mt-3" value="male">
      <label for="" class="form-check-label mt-3">Male</label><br>
      <input type="radio" name="gender" id="" class="form-check-input mt-3" value="female">
      <label for="" class="form-check-label mt-3">Female</label><br>
      <input type="checkbox" name="remember" id="" class="mt-3 ">Remender me<br>
      <input type="submit" name="submit" id="" class="container btn btn-secondary mb-3 mt-3">
    </form>

   </div>
</body>
</html>