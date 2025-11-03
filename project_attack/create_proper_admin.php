<?php
include '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/config/database.php';

$database = new Database();
$db = $database->getConnection("mybank_admin");

echo "<h2>Create Proper Admin Account</h2>";

// Admin account details
$admin_data = [
    'username' => 'superadmin',
    'email' => 'super@mybank.com', 
    'password' => 'password123', // Plain text password
    'role' => 'super_admin',
    'first_name' => 'Super',
    'last_name' => 'Admin'
];

// First, delete existing account if it exists
$delete_query = "DELETE FROM admins WHERE email = ?";
$delete_stmt = $db->prepare($delete_query);
$delete_stmt->execute([$admin_data['email']]);
echo "<p>Deleted existing account with email: " . $admin_data['email'] . "</p>";

// Hash the password properly
$hashed_password = password_hash($admin_data['password'], PASSWORD_DEFAULT);
echo "<p>Plain password: " . $admin_data['password'] . "</p>";
echo "<p>Hashed password: " . $hashed_password . "</p>";

// Insert new admin account
$query = "INSERT INTO admins (username, email, password, role, first_name, last_name, is_active) 
          VALUES (?, ?, ?, ?, ?, ?, 1)";
$stmt = $db->prepare($query);

if ($stmt->execute([
    $admin_data['username'],
    $admin_data['email'], 
    $hashed_password,
    $admin_data['role'],
    $admin_data['first_name'],
    $admin_data['last_name']
])) {
    echo "<p style='color: green; font-weight: bold;'>✅ New admin created successfully!</p>";
    echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>Login Credentials:</h3>";
    echo "<p><strong>Email:</strong> " . $admin_data['email'] . "</p>";
    echo "<p><strong>Password:</strong> " . $admin_data['password'] . "</p>";
    echo "<p><strong>Role:</strong> " . $admin_data['role'] . "</p>";
    echo "</div>";
    
    // Verify the password works
    $verify_query = "SELECT password FROM admins WHERE email = ?";
    $verify_stmt = $db->prepare($verify_query);
    $verify_stmt->execute([$admin_data['email']]);
    $row = $verify_stmt->fetch(PDO::FETCH_ASSOC);
    
    $password_verified = password_verify($admin_data['password'], $row['password']);
    echo "<p style='color: " . ($password_verified ? "green" : "red") . ";'>";
    echo "Password verification: " . ($password_verified ? "✅ SUCCESS" : "❌ FAILED") . "</p>";
    
} else {
    echo "<p style='color: red;'>❌ Failed to create admin!</p>";
    echo "<p>Error: " . print_r($stmt->errorInfo(), true) . "</p>";
}

// Show all current admin accounts
echo "<h3>Current Admin Accounts:</h3>";
$select_query = "SELECT id, username, email, role, is_active FROM admins";
$select_stmt = $db->prepare($select_query);
$select_stmt->execute();

echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Active</th></tr>";

while ($row = $select_stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['username'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";
    echo "<td style='color: " . ($row['is_active'] ? "green" : "red") . ";'>" . 
         ($row['is_active'] ? 'Yes' : 'No') . "</td>";
    echo "</tr>";
}
echo "</table>";
?>