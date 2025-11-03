<!-- ================== -->
<!-- Login Page         -->
<!-- ================== -->
<section id="login" class="page-section">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-lg p-8 mt-12">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Log In</h2>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="text-center text-red-600 bg-red-100 p-3 rounded-md mb-6">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="text-center text-green-600 bg-green-100 p-3 rounded-md mb-6">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <form action="process_login.php" method="POST">
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="you@example.com" required>
            </div>
            <div class="mb-6">
                <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" id="password" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition duration-300">
                Log In
            </button>
            <p class="text-center text-gray-600 mt-6">
                Don't have an account? <a href="#" class="nav-link text-blue-600 hover:underline" data-page="register">Sign up here</a>
            </p>
        </form>
    </div>
</section>