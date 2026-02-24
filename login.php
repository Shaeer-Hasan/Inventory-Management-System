<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - Inventory Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<?php include 'includes/success_modal.php'; ?>
<script>
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('login') === 'success') {
        const modal = document.getElementById('successModal');
        modal.classList.remove('hidden');
        setTimeout(() => {
            window.location.href = 'dashboard.php';
        }, 2500);
    }
</script>
<body class="bg-gray-50 h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-6xl h-[600px] rounded-3xl shadow-sm flex overflow-hidden">
        <div class="hidden md:flex md:w-1/2 bg-[#F0F7FF] m-4 rounded-2xl items-center justify-center">
            </div>
        <div class="w-full md:w-1/2 flex flex-col justify-center px-12 lg:px-20">
            <div class="mb-8">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold italic">I</div>
                    <span class="text-xl font-bold text-gray-800">Inventory</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Welcome 👋</h1>
                <p class="text-gray-400 mt-2">Please login here</p>
            </div>
            <form action="login_action.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-xs font-medium text-blue-500 mb-1">Email Address</label>
                    <input type="email" name="email" placeholder="mathewwest@ienetworksolutions.com" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all">
                </div>
                <div class="relative">
                    <label class="block text-xs font-medium text-blue-500 mb-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••••••••" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all">
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-gray-600 cursor-pointer">
                        <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        Remember Me
                    </label>
                    <a href="#" class="text-blue-500 hover:underline">Forgot Password?</a>
                </div>
                <button type="submit" name="login_btn" 
                    class="w-full bg-[#0073E6] text-white font-semibold py-3 rounded-xl hover:bg-blue-700 transition-colors shadow-lg shadow-blue-200">
                    Login
                </button>
            </form>
            <p class="text-center mt-8 text-sm text-gray-500">
                Don't have an account? <a href="signup.php" class="text-blue-500 font-semibold">Sign Up</a>
            </p>
        </div>
    </div>
<?php include 'includes/success_modal.php'; ?>
<?php if (isset($_GET['login']) && $_GET['login'] == 'success'): ?>
    <script>
        showSuccessModal();
    </script>
<?php endif; ?>
</body>
</html>