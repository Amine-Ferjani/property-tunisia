<?php
class DAO{
    static function DBConnection(){
        try{
            $host ="localhost";
            $user ="root";
            $password ="";
            $dataBaseName="rent_sell_platform";
            $db = new PDO ("mysql:host=$host;dbname=$dataBaseName",$user,$password);
            return $db;
        }catch(PDOException $e){
            echo "something went wrong" . $e->getMessage();
            exit();
        }
    }





}



