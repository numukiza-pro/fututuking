<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
            <div class="btn btn-white" id="time_here"></div>
     <script>
            let time_here=document.getElementById('time_here');
            setInterval(() => {
                let date=new Date();
                let h=date.getHours();
                let m=date.getMinutes();
                let s=date.getSeconds();

                h=h>10?+h:h;
                m=m>10?+m:m;
                s=s>10?+s:s;

                time_here.textContent=h+":"+m+":"+s;
                
            }, 1000);
        </script>
</body>
</html>