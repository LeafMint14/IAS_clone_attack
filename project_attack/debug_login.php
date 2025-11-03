<?php
session_start();
echo "<h2>Debug Admin Login</h2>";

// Check if files exist
$database_file = '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/config/database.php';
$admin_model_file = '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/models/Admin.php';

echo "<h3>File Check:</h3>";
echo "Database file exists: " . (file_exists($database_file) ? "YES" : "NO") . "<br>";
echo "Admin model file exists: " . (file_exists($admin_model_file) ? "YES" : "NO") . "<br>";

if (file_exists($database_file)) {
    include $database_file;
    
    try {
        $database = new Database();
        $db = $database->getConnection("mybank_admin");
        
        echo "<p style='color: green;'>Database connection successful!</p>";
        
        // Check if admins table exists and has data
        $query = "SHOW TABLES LIKE 'admins'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>Admins table exists</p>";
            
            // Get all admin accounts
            $query = "SELECT id, username, email, role, is_active FROM admins";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            echo "<h3>Admin Accounts in Database:</h3>";
            echo "<table border='1' cellpadding='8'>";
            echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Active</th></tr>";
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['username'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['role'] . "</td>";
                echo "<td>" . ($row['is_active'] ? 'Yes' : 'No') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: red;'>Admins table does NOT exist</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Database Error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>Database config file not found at: " . $database_file . "</p>";
}

echo "<hr>";
echo "<h3>Test Login Form:</h3>";
?>
<form action="process_admin_login.php" method="POST">
    <label>Email: </label>
    <input type="email" name="email" placeholder="Enter admin email" required><br><br>
    <label>Password: </label>
    <input type="password" name="password" placeholder="Enter password" required><br><br>
    <button type="submit">Test Login</button>
</form>