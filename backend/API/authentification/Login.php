<?php 
require_once "../../DAO/DAO.php";
require_once "../../DAO/UserDAO.php";
$email =$_POST['email'];
$password =$_POST['password'];
$pdo=DAO::DBConnection();
$test =UserDAO::authenticateUser($pdo,$email,$password);
if($test!=NULL){
    //take the user to the desired page selon son role
}
else{
    echo "invalid email or password";
}

