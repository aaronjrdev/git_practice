<?php
require_once __DIR__ . "/../model/user.php";
require_once __DIR__ . "/../../core/database.php";


class userController{
    public function index(){
        $db = new Database();
        $userModel = new User($db);
        $users =$userModel->getAllUser();

        echo "<pre>";
        print_r($users);
        echo "</pre>";
    }
}



?>