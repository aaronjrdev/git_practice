<?php
require_once '../config/config.php';

class User{

    protected $pdo;

    public function __construct(Database $db){
        $this->pdo = $db->getConnection();

    }

    public function getAllUser(){
       try{
            $stmt = $this->pdo->query("SELECT * FROM users ");
            while($row = $stmt->fetch()){
            echo $row['name'] . " " . $row['email'];
            echo "</br>" . "</br>";
        }
       }catch(PDOException $e){
            echo "Error: " . $e->getMessage();
            error_log("Error: " . $e->getMessage());
            return null;
       }
    }


}


?>