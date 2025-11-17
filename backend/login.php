<?php 

session_start();
require("connection.php");
if(isset($_POST['email']) and isset($_POST['password'])){
    echo $_POST['email'] . " ". $_POST['password'];
    $collection = $db->users;
    $findeOne = $collection->findOne([
    'email' => $_POST["email"],
    'password' => $_POST["password"]
    ]);
    if($findeOne){
        $_SESSION["_id"]=$findeOne["_id"];
        if($findeOne['type_salaire']== 'employer'){
            header('location:../Frontend/Employe/dashboard-employe.php');
        }else{
            header('location:../Frontend/RH/dashboard-rh.php');
        }
    }else{
        $Error = "password or email not correct";
        header('location:../Frontend/login.php?Error='.$Error);
    }
}else{
    header("location:../index.php");

}


?>