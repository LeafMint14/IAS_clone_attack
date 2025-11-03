<?php
include '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/config/database.php';

$database = new Database();
$db = $database->getConnection("mybank_admin");

echo "<h2>Quick Password Reset</h2>";

$email = "super@mybank.com";
$new_password = "password123";

// Properly hash the password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$query = "UPDATE admins SET password = ? WHERE email = ?";
$stmt = $db->prepare($query);

if ($stmt->execute([$hashed_password, $email])) {
    echo "<p style='color: green;'>✅ Password reset successful!</p>";
    echo "<p><strong>Email:</strong> " . $email . "</p>";
    echo "<p><strong>New Password:</strong> " . $new_password . "</p>";
    
    // Verify
    $verify_query = "SELECT password FROM admins WHERE email = ?";
    $verify_stmt = $db->prepare($verify_query);
    $verify_stmt->execute([$email]);
    $row = $verify_stmt->fetch(PDO::FETCH_ASSOC);
    
    $verified = password_verify($new_password, $row['password']);
    echo "<p style='color: " . ($verified ? "green" : "red") . ";'>";
    echo "Verification: " . ($verified ? "✅ SUCCESS" : "❌ FAILED") . "</p>";
    
    if ($verified) {
        echo "<p><a href='admin_login.php' style='color: blue;'>Click here to login</a></p>";
    }
} else {
    echo "<p style='color: red;'>❌ Password reset failed!</p>";
}
?>