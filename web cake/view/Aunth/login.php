<?php 
    require "../../Controller/aunthController.php";
    require "../../Config/conn.php";
    $studentController = new HomeController();
    $studentController->login();
?>