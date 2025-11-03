<?php
session_start();
include 'config/database.php';
include 'models/User.php';

if($_POST){
    $database = new Database();
    $db = $database->getConnection();
    
    $user = new User($db);
    
    $user->first_name = $_POST['first_name'];
    $user->last_name = $_POST['last_name'];
    $user->username = $_POST['username'];
    $user->email = $_POST['email'];
    $user->password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate passwords match
    if($user->password !== $confirm_password){
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: index.php");
        exit();
    }
    
    // Check if email already exists
    if($user->emailExists()){
        $_SESSION['error'] = "Email already registered.";
        header("Location: index.php");
        exit();
    }
    
    // Check if username already exists
    if($user->usernameExists()){
        $_SESSION['error'] = "Username already taken.";
        header("Location: index.php");
        exit();
    }
    
    // Create user
    if($user->create()){
        $_SESSION['success'] = "Registration successful! Please log in.";
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: index.php");
        exit();
    }
}
?>