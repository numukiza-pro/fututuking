   <?php
 if(isset($_POST['input'])){
    $input=$_POST['input'];
    $conn=mysqli_connect("localhost","root","","futureking");
    $sql="SELECT * FROM student WHERE name LIKE '%$input%' OR district LIKE '%$input%' OR school LIKE '%$input%' OR gender   LIKE '%$input%'";
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0){?>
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
        <?php
        while($row=mysqli_fetch_assoc($result)){
            echo "<tr>
            <td class='text-center'>".$row['id']."</td>
            <td>".$row['name']."</td>
            <td>".$row['district']."</td>
            <td>".$row['school']."</td>
            <td class='text-center'>".$row['gender']."</td>
            </tr>";
        }
        ?>
        </tbody>
    <?php
    } else {
        echo "<tr><td colspan='5' class='text-center'>no data found</td></tr>";
    }
}

                
    ?>