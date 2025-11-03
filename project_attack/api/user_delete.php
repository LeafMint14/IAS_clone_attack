<?php
session_start();

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit();
}

include '../config/database.php';
include '../models/User.php';

if(isset($_GET['id'])){
    $database = new Database();
    $db = $database->getConnection("mybank_demo");
    
    $user = new User($db);
    $user->id = $_GET['id'];
    
    if($user->delete()){
        $_SESSION['admin_message'] = "User deleted successfully.";
    } else {
        $_SESSION['admin_message'] = "Failed to delete user.";
    }
}

header("Location: ../admin_dashboard.php");
exit();
?>