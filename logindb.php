<?php
$servername="localhost";
$username="root";
$password="";
$dbname="kk";
$conn=mysqli_connect($servername,$username,$password);
if(!$conn){
    die("error".mysqli_connect_error());
}
mysqli_query($conn,"CREATE DATABASE IF NOT EXISTS  kk");
$conn=mysqli_connect($servername,$username,$password,$dbname);
if(!$conn){
    die("error".mysqli_connect_error());
}
$sql="CREATE TABLE ok(id int auto_increment primary key ,name varchar(20),roll int)";
if(mysqli_query($conn,$sql)){
    echo"table created";
}else{
    echo"not created";
}


