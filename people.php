<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <link rel="stylesheet" href="./css/bootstrap.min.css">
   <link rel="stylesheet" href="./css/bootstrap-icons-1.9.0/bootstrap-icons.css">
   <style>
    *{
        user-select: none;
    }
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

    <div class="container" style="max-width: 30%;">
  <div class="text-center" mt-5 mb-4>
    <h2>seaching name</h2>
</div>
    <input type="search" name="input" id="live_search" class="form-control" aotocomplete="off" placeholder="search......." >
  </div>
  <div class="text-center"><i class="bi-circle">
  </i></div>
  <div class="container-fluid mt-4 mb-5" style="max-width: 90%;"> 
    <div class="table-responsive">
    <table class="table table-striped table-hover table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th class="text-center">#</th>
                <th>Name</th>
                <th>District</th>
                <th>School</th>
                <th class="text-center">Gender</th>
                
            </tr>
        </thead>
        <tbody>
        
        </tbody>
    </table>
    </div>
   
  </div>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
   <script type="text/javascript">
    $(document).ready(function(){
        $("#live_search").keyup(function(){
            var input=$(this).val();
            //alert(input);
            if(input != ""){
                $.ajax({
                    url:"liveseacrch.php",
                    method:"POST",
                    data:{input:input},
                    success:function(data){
                        $("tbody").html(data);
                    }
                });
            }else{
                $("tbody").css("display","block");
            }
        });
    });
   </script>
</body>
</html>