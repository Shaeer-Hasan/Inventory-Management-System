<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Inventory Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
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
                <p class="text-gray-400 mt-2">Please Sign Up here</p>
            </div>
            <form action="signup_action.php" method="POST" class="space-y-4">
    <div>
        <label class="block text-xs font-medium text-blue-500 mb-1">Full Name</label>
        <input type="text" name="user_name" placeholder="John Doe" 
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 outline-none" required>
    </div>
    <div>
        <label class="block text-xs font-medium text-blue-500 mb-1">Email Address</label>
        <input type="email" name="email" placeholder="john@example.com" 
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 outline-none" required>
    </div>
    <div>
        <label class="block text-xs font-medium text-blue-500 mb-1">Password</label>
        <input type="password" name="user_password" placeholder="••••••••" 
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 outline-none" required>
    </div>
    <button type="submit" name="signup_btn" 
        class="w-full bg-[#0073E6] text-white font-semibold py-3 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200">
        Create Account
    </button>
</form>
            <p class="text-center mt-8 text-sm text-gray-500">
                Already have an account? <a href="login.php" class="text-blue-500 font-semibold">Log In</a>
            </p>
        </div>
    </div>
</body>
</html>