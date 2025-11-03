<?php
include '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/config/database.php';

$database = new Database();
$db = $database->getConnection("mybank_admin");

echo "<h2>Password Debug</h2>";

// Replace with the email you're using to login
$test_email = "super@mybank.com";
$test_password = "password123"; // The password you're trying

$query = "SELECT * FROM admins WHERE email = ?";
$stmt = $db->prepare($query);
$stmt->execute([$test_email]);

if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<h3>Account Found:</h3>";
    echo "<pre>" . print_r($row, true) . "</pre>";
    
    echo "<h3>Password Analysis:</h3>";
    echo "Input password: '" . $test_password . "'<br>";
    echo "Password length: " . strlen($test_password) . "<br>";
    echo "Stored hash: " . $row['password'] . "<br>";
    echo "Hash length: " . strlen($row['password']) . "<br>";
    
    // Test password verification
    $password_match = password_verify($test_password, $row['password']);
    echo "Password matches: <span style='color: " . ($password_match ? "green" : "red") . ";'>" . 
         ($password_match ? "YES" : "NO") . "</span><br>";
    
    // Check hash info
    if (!$password_match) {
        echo "<h3>Hash Analysis:</h3>";
        $hash_info = password_get_info($row['password']);
        echo "Hash algorithm: " . ($hash_info['algo'] ?? 'Unknown') . "<br>";
        echo "Algorithm name: " . ($hash_info['algoname'] ?? 'Unknown') . "<br>";
        
        // Let's try to create a new hash with the same password
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "New hash of same password: " . $new_hash . "<br>";
        echo "New hash matches stored: " . (password_verify($test_password, $new_hash) ? "YES" : "NO") . "<br>";
    }
} else {
    echo "<h3 style='color: red;'>No account found with email: " . $test_email . "</h3>";
}
?>