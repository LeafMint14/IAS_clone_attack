<?php
session_start();
include '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/config/database.php';
include '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/models/User.php';
include '/xampp/htdocs/IAS_bank_cloen_attack/project_attack/models/Admin.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Initialize databases
$database = new Database();
$user_db = $database->getConnection("mybank_demo");
$admin_db = $database->getConnection("mybank_admin");

// Initialize models
$user = new User($user_db);
$admin = new Admin($admin_db);

// Get all users
$users = $user->readAll();

// Get all admins (for super admin only)
$admins = null;
if($_SESSION['admin_role'] === 'super_admin') {
    $admins = $admin->readAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MyBank</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-blue-800">MyBank Admin</div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-700">
                    Welcome, <?php echo htmlspecialchars($_SESSION['admin_first_name']); ?>
                    <span class="bg-<?php echo $_SESSION['admin_role'] === 'super_admin' ? 'purple' : 'blue'; ?>-100 text-<?php echo $_SESSION['admin_role'] === 'super_admin' ? 'purple' : 'blue'; ?>-800 text-xs font-medium px-2.5 py-0.5 rounded">
                        <?php echo ucfirst(str_replace('_', ' ', $_SESSION['admin_role'])); ?>
                    </span>
                </span>
                <a href="index.php" class="text-gray-700 hover:text-blue-600">Main Site</a>
                <a href="admin_logout.php" class="text-gray-700 hover:text-blue-600">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto p-6">
        <?php if(isset($_SESSION['admin_message'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?php echo $_SESSION['admin_message']; unset($_SESSION['admin_message']); ?>
            </div>
        <?php endif; ?>

        <!-- User Management Section -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">User Management</h2>
                <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded">
                    Total Users: <?php echo $users->rowCount(); ?>
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="py-3 px-4 text-left">ID</th>
                            <th class="py-3 px-4 text-left">Username</th>
                            <th class="py-3 px-4 text-left">Email</th>
                            <th class="py-3 px-4 text-left">Name</th>
                            <th class="py-3 px-4 text-left">Created</th>
                            <th class="py-3 px-4 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $users->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-4"><?php echo $row['id']; ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($row['username']); ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($row['email']); ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                            <td class="py-3 px-4"><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                            <td class="py-3 px-4">
                                <button onclick="deleteUser(<?php echo $row['id']; ?>)" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin Management Section (Super Admin Only) -->
        <?php if($_SESSION['admin_role'] === 'super_admin'): ?>
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Admin Management</h2>
                <button onclick="openAddAdminModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                    Add Admin
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700">
                            <th class="py-3 px-4 text-left">ID</th>
                            <th class="py-3 px-4 text-left">Username</th>
                            <th class="py-3 px-4 text-left">Email</th>
                            <th class="py-3 px-4 text-left">Name</th>
                            <th class="py-3 px-4 text-left">Role</th>
                            <th class="py-3 px-4 text-left">Status</th>
                            <th class="py-3 px-4 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($admin_row = $admins->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-4"><?php echo $admin_row['id']; ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($admin_row['username']); ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($admin_row['email']); ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($admin_row['first_name'] . ' ' . $admin_row['last_name']); ?></td>
                            <td class="py-3 px-4">
                                <span class="bg-<?php echo $admin_row['role'] === 'super_admin' ? 'purple' : 'blue'; ?>-100 text-<?php echo $admin_row['role'] === 'super_admin' ? 'purple' : 'blue'; ?>-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                    <?php echo ucfirst(str_replace('_', ' ', $admin_row['role'])); ?>
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="bg-<?php echo $admin_row['is_active'] ? 'green' : 'red'; ?>-100 text-<?php echo $admin_row['is_active'] ? 'green' : 'red'; ?>-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                    <?php echo $admin_row['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 space-x-2">
                                <button onclick="editAdmin(<?php echo $admin_row['id']; ?>)" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                    Edit
                                </button>
                                <?php if($admin_row['id'] != $_SESSION['admin_id']): ?>
                                <button onclick="deleteAdmin(<?php echo $admin_row['id']; ?>)" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                    Delete
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Add Admin Modal (Super Admin Only) -->
    <?php if($_SESSION['admin_role'] === 'super_admin'): ?>
    <div id="addAdminModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold mb-4">Add New Admin</h3>
            <form id="addAdminForm" action="api/admin_create.php" method="POST">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2">First Name</label>
                        <input type="text" name="first_name" class="w-full px-3 py-2 border rounded" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Last Name</label>
                        <input type="text" name="last_name" class="w-full px-3 py-2 border rounded" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Username</label>
                    <input type="text" name="username" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Role</label>
                    <select name="role" class="w-full px-3 py-2 border rounded" required>
                        <option value="admin">Admin</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeAddAdminModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Create</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script>
        function deleteUser(userId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `api/user_delete.php?id=${userId}`;
                }
            });
        }

        function deleteAdmin(adminId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This admin account will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `api/admin_delete.php?id=${adminId}`;
                }
            });
        }

        function openAddAdminModal() {
            document.getElementById('addAdminModal').classList.remove('hidden');
            document.getElementById('addAdminModal').classList.add('flex');
        }

        function closeAddAdminModal() {
            document.getElementById('addAdminModal').classList.add('hidden');
            document.getElementById('addAdminModal').classList.remove('flex');
        }

        function editAdmin(adminId) {
            // Implement edit functionality
            alert('Edit functionality for admin ID: ' + adminId);
        }

        // Handle add admin form submission
        document.getElementById('addAdminForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('api/admin_create.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    Swal.fire('Success!', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Error!', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error!', 'An error occurred.', 'error');
            });
        });
    </script>
</body>
</html>