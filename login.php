<html>
<head>
<style>
body {
background-color:powderblue;}
.error{color:red;}
</style>
</head>
<body>
<?php
$titleErr=$editionErr="";
$title=$edition="";
$titleflag=0;



if(empty($_POST["edition"])){
$editionErr="edition is required";}
else{
$edition=$_POST["edition"];
if(!preg_match("/^[0-9]+$/",$edition)){
$editionErr="only digits allowed";
}
}

if(empty($_POST["title"])){
$titleErr="title is required";}
else{
$title=$_POST["title"];
if(!preg_match("/^[A-z]+$/",$title)){
$titleErr="only letters allowed";
}
else
$titleflag=1;
}
?>

<h2>library books</h2>
<span class="error">*required field</span>
<br><br><br>
<form method="POST" action="">

name:<input type="text" name="title">
<span class="error">*<?php echo $titleErr;?></span><br><br>

roll:<input type="number" name="edition">
<span class="error">*<?php echo $editionErr;?></span><br><br>


<br><br><br>
<input type="submit" name="submit" value="submit">
</form>


<?php
if( $titleflag==1){
$servername="localhost";
$username="root";
$password="";
$dbname="kk";
$conn=mysqli_connect($servername,$username,$password,$dbname);
if(!$conn){
die("connection failed".mysqli_connect_error($conn));
}
$sql="INSERT INTO ok(name,roll)VALUES('$title',$edition)";
if(mysqli_query($conn,$sql)){
echo "data inserted successfully";}
else{
echo "error inserting data:".mysqli_error($conn);
}}
else {
echo "incorrect data,so not stored to database";
}
?>



</body>
</html>


