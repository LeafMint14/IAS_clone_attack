<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Services Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .page-section {
            display: none;
            animation: fadeIn 0.5s;
        }
        .page-section.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Header Navigation -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-blue-800">MyBank</div>
            
            <div class="space-x-4">
                <a href="#" class="nav-link text-gray-700 hover:text-blue-600" data-page="home">Home</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</span>
                    <a href="logout.php" class="text-gray-700 hover:text-blue-600">Logout</a>
                <?php elseif(isset($_SESSION['admin_id'])): ?>
                    <span class="text-gray-700">Admin: <?php echo htmlspecialchars($_SESSION['admin_first_name']); ?></span>
                    <a href="admin_dashboard.php" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                    <a href="admin_logout.php" class="text-gray-700 hover:text-blue-600">Logout</a>
                <?php else: ?>
                    <a href="#" class="nav-link text-gray-700 hover:text-blue-600" data-page="login">Login</a>
                    <a href="#" class="nav-link text-gray-700 hover:text-blue-600" data-page="register">Register</a>
                    <!-- <a href="\project_attack\admin\admin_login.php" class="text-gray-700 hover:text-blue-600">Admin Login</a> -->
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="container mx-auto p-6">

        <!-- Home/Landing Page -->
        <section id="home" class="page-section active">
            <!-- Hero Section -->
            <div class="bg-blue-700 rounded-lg shadow-lg overflow-hidden text-white p-8 md:p-12 mb-8">
                <div class="md:flex items-center">
                    <div class="md:w-1/2">
                        <h1 class="text-3xl md:text-5xl font-bold mb-4">Welcome Cashback Offer</h1>
                        <p class="text-lg md:text-xl mb-6">Get up to P5,000 cashback on your new Elite Card!</p>
                        <a href="#" class="bg-yellow-400 text-blue-800 font-bold py-3 px-6 rounded-lg hover:bg-yellow-300 transition duration-300">
                            Apply Now
                        </a>
                        <p class="text-sm mt-4 opacity-80">Promo runs until December 31, 2025.</p>
                    </div>
                    <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
                        <div class="bg-gradient-to-br from-gray-700 to-gray-900 w-80 h-48 rounded-xl shadow-2xl flex flex-col justify-between p-6">
                            <div>
                                <span class="text-sm font-light">MyBank</span>
                                <span class="text-sm font-light float-right">ELITE</span>
                            </div>
                            <div class="text-2xl font-mono tracking-widest">
                                4000 1234 5678 9010
                            </div>
                            <div class="flex justify-between items-end">
                                <div>
                                    <span class="text-xs">Cardholder Name</span>
                                    <div class="text-lg">
                                        <?php echo isset($_SESSION['first_name']) ? htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']) : 'J. DELA CRUZ'; ?>
                                    </div>
                                </div>
                                <div class="text-xs">12/28</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Promo Details Section -->
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">How to Qualify</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                        <div class="text-3xl font-bold text-blue-600 mb-2">1. Apply</div>
                        <p class="text-gray-700">Apply for a BDO Elite Credit Card from the official website.</p>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                        <div class="text-3xl font-bold text-blue-600 mb-2">2. Get Approved</div>
                        <p class="text-gray-700">Your application must be approved within the promo period.</p>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                        <div class="text-3xl font-bold text-blue-600 mb-2">3. Spend</div>
                        <p class="text-gray-700">Meet the minimum spend requirement within 90 days from card receipt.</p>
                    </div>
                </div>
                
                <div class="mt-8 text-center">
                    <a href="#" class="text-blue-600 hover:underline">View full terms and conditions</a>
                </div>
            </div>
        </section>

        <?php if(!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
            <!-- Include login and register sections only if not logged in -->
            <?php include 'login.php'; ?>
            <?php include 'register.php'; ?>
        <?php endif; ?>

    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12 py-8">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; 2025 MyBank. All rights reserved. This is a fictional website for demonstration purposes.</p>
            <p class="text-sm text-gray-400 mt-2">Not affiliated with BDO or any real financial institution.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = document.querySelectorAll('.nav-link');
            const pageSections = document.querySelectorAll('.page-section');

            function showPage(pageId) {
                pageSections.forEach(section => {
                    section.classList.remove('active');
                });
                
                const targetPage = document.getElementById(pageId);
                if (targetPage) {
                    targetPage.classList.add('active');
                }
            }

            navLinks.forEach(link => {
                link.addEventListener('click', (event) => {
                    event.preventDefault();
                    const pageId = link.getAttribute('data-page');
                    showPage(pageId);
                });
            });

            showPage('home');
        });
    </script>

</body>
</html>