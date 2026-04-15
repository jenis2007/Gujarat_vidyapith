<?php

$conn = mysqli_connect("localhost","root","","contactdb");

if(!$conn){
    die("Connection Failed");
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contact(name,email,message) 
VALUES('$name','$email','$message')";

if(mysqli_query($conn,$sql)){
    echo "Message Sent Successfully";
}else{
    echo "Error";
}

mysqli_close($conn);

?>