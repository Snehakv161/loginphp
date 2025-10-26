<?php
$title=$_POST['title'];
$edition=$_POST['edition'];
$servername="localhost";
$username="root";
$password="";
$dbname="kk";
$conn=mysqli_connect($servername,$username,$password,$dbname);
if(!$conn){
die("connection failed".mysqli_connect_error($conn));
}
$sql="SELECT * FROM ok WHERE name='$title' AND roll='$edition'";
$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
echo"success";
while($row=mysqli_fetch_assoc($result)){
echo "name= ".$row["name"]."<br>"."rollno= ".$row["roll"];}}
else{
echo "zero result";
}