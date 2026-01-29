<?php
class UserDAO {
        static function authenticateUser(PDO $pdo,string $email,string $password):mixed{
        $stmt = $pdo->prepare("select * from users where email=:email ");
        $stmt->execute(['email'=>$email]);
        $user=$stmt->fetch();
        if($user && password_verify($password,$user['password'])){
            return $user;
        }else{
                return false;
        }
        

    }
    static function addUser(PDO $pdo,string $email,string $idNumber,string $phone ,string $firstName,
                            string $lastName,string $password):bool{
        try{
            $pdo->beginTransaction();
            $sql="insert into Users(email,phone,password) values(:email,:phone,:password)";
            $stmt=$pdo->prepare($sql);
            $stmt->execute([
                'email'=>$email,
                'phone'=>$phone,
                'password'=>$password
            ]);

            $userId = $pdo->lastInsertId();

            $sql="insert into Clients(id,userId,firstName,lastName) values
            (:idNumber,:userId,:firstName,:lastName)";
            $stmt=$pdo->prepare($sql);
            $stmt->execute([
                'idNumber'=>$idNumber,
                'userId'=>$userId,
                'firstName'=>$firstName,
                'lastName'=>$lastName
            ]);

            $pdo->commit();
            return true;
        }catch(PDOException $e){
            echo "something went wrong" . $e->getMessage();
            $pdo->rollback();
            return false;
        }

    }



}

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