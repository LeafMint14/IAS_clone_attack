<?php
session_start();
include 'config/database.php';
include 'models/User.php';

if($_POST){
    $database = new Database();
    $db = $database->getConnection();
    
    $user = new User($db);
    
    $user->email = $_POST['email'];
    $password = $_POST['password'];
    
    if($user->emailExists()){
        if(password_verify($password, $user->password)){
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['first_name'] = $user->first_name;
            $_SESSION['last_name'] = $user->last_name;
            $_SESSION['email'] = $user->email;
            
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "Invalid password.";
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Email not found.";
        header("Location: index.php");
        exit();
    }
}
?>