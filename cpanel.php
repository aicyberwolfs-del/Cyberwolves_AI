<?php
  $insert = false;
  $server = "localhost";
  $username = "root";
  $password = "";

  $con =  mysqli_connect($server, $username, $password, "courses");
  
  if(!$con){
    die("connection to the database failed due to" .mysqli_connect_error());
  }



if($_SERVER['REQUEST_METHOD']=== 'POST'){
  if(empty($_POST['course'])){
    echo "Course name is required"; 
  } elseif(empty($_POST['price'])){
    echo "Price is required";
  } elseif(empty($_POST['descp'])){
    echo "Description is required";
  } else{
    

  $course = $_POST['course'];
  $price = $_POST['price'];
  $descp = $_POST['descp'];
  $sql = "INSERT INTO `courses`.`courses` (`course`,`price`,`descp`, `dt`) VALUES ('$course', '$price','$descp', current_timestamp());";
  

  if($con ->query($sql) == true){
    $insert = true;
  }
  else{
    echo "Error: $sql <br> $conn->error";
  } 
  }
}
  
  $sql1 = "SELECT * FROM courses";
  $result = $con ->query($sql1); 


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CPanel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Control Panel</h1> <br>
    <h2>Add the course details</h2><br>
    <?php if($insert): ?>
    <p class="submitP">
        Thanks for submitting your form
    </p>
    <?php endif; ?>
    <form action="cpanel.php" method="post">
        <input type="text" name="course" id="course" placeholder="Enter the course">
        <input type="text" name="price" id="price" placeholder="Enter the price">
        <textarea name="descp" id="descp" cols="30" rows="10" placeholder="Enter course detail"></textarea>        
        <button class="btn">Submit</button>
    </form>

    <div class="content">
        <table>
            <tr>
                <th>Course</th>
                <th>Price</th>
                <th>Description</th>
            </tr>
            
            <?php 
             if($result && mysqli_num_rows($result)>0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>";
                    echo "<td>" . $row['course'] . "</td>";
                    echo "<td>" . $row['price'] . "</td>";
                    echo "<td>" . $row['descp'] . "</td>";
                    echo "</tr>";
                }
             } else {
                echo "<tr><td colspan='3'>No courses found</td></tr>";
             }
             ?>   
           
        </table>
    </div>
</body>
</html>