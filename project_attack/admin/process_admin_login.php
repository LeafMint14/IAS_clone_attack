<?php
session_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/config/database.php';
include '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/models/Admin.php';

if($_POST){
    try {
        $database = new Database();
        $db = $database->getConnection("mybank_admin");
        
        $admin = new Admin($db);
        
        $admin->email = trim($_POST['email']);
        $password = $_POST['password'];
        
        // Debug logging
        error_log("=== ADMIN LOGIN ATTEMPT ===");
        error_log("Email: " . $admin->email);
        error_log("Password length: " . strlen($password));
        
        if($admin->emailExists()){
            error_log("Admin found in database");
            error_log("Admin ID: " . $admin->id);
            error_log("Admin username: " . $admin->username);
            error_log("Stored password hash: " . $admin->password);
            error_log("Stored hash length: " . strlen($admin->password));
            error_log("Admin active status: " . ($admin->is_active ? 'Yes' : 'No'));
            
            // Test password verification
            $password_verified = password_verify($password, $admin->password);
            error_log("Password verification result: " . ($password_verified ? "SUCCESS" : "FAILED"));
            
            if($password_verified){
                if($admin->is_active) {
                    $_SESSION['admin_id'] = $admin->id;
                    $_SESSION['admin_username'] = $admin->username;
                    $_SESSION['admin_first_name'] = $admin->first_name;
                    $_SESSION['admin_last_name'] = $admin->last_name;
                    $_SESSION['admin_role'] = $admin->role;
                    $_SESSION['admin_email'] = $admin->email;
                    
                    error_log("✅ LOGIN SUCCESSFUL for admin ID: " . $admin->id);
                    header("Location: admin_dashboard.php");
                    exit();
                } else {
                    $_SESSION['admin_error'] = "Account is deactivated. Please contact super admin.";
                    header("Location: admin_login.php");
                    exit();
                }
            } else {
                // Detailed password debugging
                error_log("❌ PASSWORD VERIFICATION FAILED");
                
                // Check what the actual hash looks like
                $hash_info = password_get_info($admin->password);
                error_log("Hash algorithm: " . ($hash_info['algoName'] ?? 'Unknown'));
                
                // Test if it's a bcrypt hash
                $is_bcrypt = preg_match('/^\$2[ayb]\$[0-9]{2}\$[A-Za-z0-9\.\/]{53}$/', $admin->password);
                error_log("Is valid bcrypt hash: " . ($is_bcrypt ? 'Yes' : 'No'));
                
                $_SESSION['admin_error'] = "Invalid password. Please check your password and try again.";
                header("Location: admin_login.php");
                exit();
            }
        } else {
            error_log("❌ ADMIN NOT FOUND with email: " . $admin->email);
            $_SESSION['admin_error'] = "Admin account not found.";
            header("Location: admin_login.php");
            exit();
        }
    } catch (Exception $e) {
        error_log("❌ LOGIN ERROR: " . $e->getMessage());
        $_SESSION['admin_error'] = "System error: " . $e->getMessage();
        header("Location: admin_login.php");
        exit();
    }
}
?>