<?php
session_start();
header('Content-Type: application/json');

// Check if super admin is logged in
if(!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'super_admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied. Super admin only.']);
    exit();
}

include '../config/database.php';
include '../models/Admin.php';

if($_POST){
    $database = new Database();
    $db = $database->getConnection("mybank_admin");
    
    $admin = new Admin($db);
    
    $admin->first_name = $_POST['first_name'];
    $admin->last_name = $_POST['last_name'];
    $admin->username = $_POST['username'];
    $admin->email = $_POST['email'];
    $admin->password = $_POST['password'];
    $admin->role = $_POST['role'];
    
    // Check if email already exists
    if($admin->emailExists()){
        echo json_encode(['success' => false, 'message' => 'Email already registered.']);
        exit();
    }
    
    // Check if username already exists
    if($admin->usernameExists()){
        echo json_encode(['success' => false, 'message' => 'Username already taken.']);
        exit();
    }
    
    // Create admin
    if($admin->create()){
        echo json_encode(['success' => true, 'message' => 'Admin created successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create admin.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>