<?php 
$sever = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "addmission1"; 
$con = mysqli_connect(hostname : $sever, username : $username, password : $password,database :  $dbname); 
if(!$con) 
{ 
echo "not connected"; 
} 
// start 
if($submit   = isset($_POST['submit'])); 
{ 
$first_name = ($_POST['fi']); 
$last_name  = ($_POST['li']); 
$password = ($_POST['pw']); 
$contact_no = ($_POST['co']); 
$area = ($_POST['ar']); 
} 
$sql = "INSERT INTO student(first_name ,last_name,password,contact_no,area) VALUES 
('$first_name', '$last_name', '$password', 
'$contact_no','$area')"; 
$result = mysqli_query(mysql : $con , query : $sql); 
if($result) 
{ 
echo "data submited"; 
} 
else 
{ 
    echo "query faild....!"; 
} 

mysqli_close($con);  
?>