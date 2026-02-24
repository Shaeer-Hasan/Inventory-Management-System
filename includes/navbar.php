<header class="h-20 bg-white flex items-center justify-between px-10 border-b border-gray-50">
    <div class="hidden lg:flex items-center gap-4">
        <img src="assets/logo.png" alt="Logo" class="h-10 w-auto object-contain">
        
        <h2 class="text-xl font-bold text-black ">
            Hello, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?> 
            <i class="fa-solid fa-hand-peace text-yellow-400 ml-1"></i>
        </h2>
    </div>

    <div class="flex items-center gap-4">
        <div class="relative group">
            <!-- <span class="absolute inset-y-0 left-4 flex items-center text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
            <input type="text" placeholder="Search" 
                class="bg-[#F9FAFB] border-none rounded-full py-2.5 pl-11 pr-4 w-64 text-sm focus:ring-2 focus:ring-blue-100 transition-all outline-none"> -->
        </div>

        <button class="w-10 h-10 bg-[#F9FAFB] rounded-xl flex items-center justify-center text-gray-400 hover:text-[#0073E6] hover:bg-gray-100 transition-colors">
            <i class="fa-regular fa-bell text-lg"></i>
        </button>

        <div class="relative">
            <button onclick="toggleDropdown()" class="flex items-center gap-3 bg-[#F9FAFB] py-1.5 pl-1.5 pr-3 rounded-2xl border border-gray-100 hover:border-blue-200 transition-all outline-none">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name'] ?? 'User'); ?>&background=0073E6&color=fff" 
                     class="w-9 h-9 rounded-xl object-cover" alt="Profile">
                
                <div class="flex flex-col text-left">
                    <span class="text-xs font-bold text-gray-800 leading-tight">
                        <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                    </span>
                    <span class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter">Store Manager</span>
                </div>
                
                <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 ml-1"></i>
            </button>

            <div id="logoutDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-gray-100 hidden z-50 overflow-hidden">
                <div class="py-2">
                    <a href="logout.php" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors font-bold">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    function toggleDropdown() {
        const dropdown = document.getElementById('logoutDropdown');
        dropdown.classList.toggle('hidden');
    }

    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById('logoutDropdown');
        const trigger = dropdown.previousElementSibling;
        
        if (!trigger.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>