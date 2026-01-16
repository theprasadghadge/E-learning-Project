<?php
$firstName = $_POST['Firstname'];
$lastName = $_POST['lastname'];
$Phone_no = $_POST['Phonenumber'];
$email = $_POST['email'];
$password =$_POST['password'];
$city = $_POST['city'];
$dbName="register_1";
//database connection
$con = new mysqli('localhost','root','','test');
if ($conn->connect_error){
        die('Connection Failed : '.$conn->connect_error);
}else{
   $stmt=$conn->prepare("insert into registration(firstName,lastName,phone_no,email,password,city)
   values(?,?,?,?,?,?)");
   $stmt->bind_param("ssisss", $firstName, $lastName, $Phone_no, $email, $password, $city);
   $stmt->execute();
   echo"Registration succesfully";
   $stmt ->close();
   $conn ->close();
}
?>