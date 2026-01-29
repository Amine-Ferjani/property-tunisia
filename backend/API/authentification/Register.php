<?php

require_once "../../DAO/DAO.php";
require_once "../../DAO/UserDAO.php";

$email =$_POST['email'];
$idNumber=$_POST['idNumber'];
$phone=$_POST['phone'];
$firstName=$_POST['firstName'];
$lastName=$_POST['lastName'];
$password=$_POST['password'];
$confirmPassword=$_POST['confirmPassword'];


//verification des champs
if(empty($idNumber) || empty($phone) || empty($firstName) || empty($lastName) || empty($password)){
    echo "all fields are required";
    exit();
}
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "invalid email format";
    exit();
}
if($password !== $confirmPassword){
    echo "passwords do not match";
    exit();
}


//insertion dans la base 
$password=password_hash($password,PASSWORD_DEFAULT);
$pdo=DAO::DBConnection();
$test=UserDAO::addUser($pdo,$email,$idNumber,$phone,$firstName,$lastName,$password);
if($test){
    echo "client registered successfully";
}
else{
    echo "registration failed";
}



//my data base client design
/*create table Users(
    id int AUTO_INCREMENT primary key,
    email varchar(255) NOT NULL UNIQUE,
    phone varchar(20) NOT NULL,
    password varchar(255) NOT NULL
)ENGINE=InnoDB;
create table Clients(
    id varchar(20) primary key,
    userId int,
    firstName varchar(20) NOT NULL,
    lastName varchar(20) NOT NULL,
    FOREIGN KEY (userId) REFERENCES Users(id) ON DELETE CASCADE
);

*/ 