<aside class="w-72 bg-[#DDEBFA] h-screen flex flex-col p-6 shadow-sm border-r border-white/20">
    <div class="flex items-center gap-3 px-2 mb-10">
        <img src="assets/logo.png" alt="Logo" class="w-10 h-10 object-contain">
        <span class="text-xl font-bold text-gray-900 tracking-tight">Inventory</span>
    </div>

    <nav class="flex-1 space-y-1">
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>

        <a href="dashboard.php" 
           class="flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all group <?= ($current_page == 'dashboard.php') ? 'bg-[#0073E6] text-white shadow-lg shadow-blue-200' : 'text-[#64748B] hover:bg-white/40' ?>">
            <i class="fa-solid fa-grid-2 text-base"></i>
            <span class="font-bold text-sm">Dashboard</span>
        </a>

        <a href="products.php" 
           class="flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all group <?= ($current_page == 'products.php') ? 'bg-[#0073E6] text-white shadow-lg shadow-blue-200' : 'text-[#64748B] hover:bg-white/40' ?>">
            <i class="fa-solid fa-box-archive text-base"></i>
            <span class="font-bold text-sm">Items</span>
        </a>

        <a href="categories.php" 
           class="flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all group <?= ($current_page == 'categories.php') ? 'bg-[#0073E6] text-white shadow-lg shadow-blue-200' : 'text-[#64748B] hover:bg-white/40' ?>">
            <i class="fa-solid fa-tags text-base"></i>
            <span class="font-bold text-sm">Categories</span>
        </a>

        <a href="sales.php" 
           class="flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all group <?= ($current_page == 'sales.php') ? 'bg-[#0073E6] text-white shadow-lg shadow-blue-200' : 'text-[#64748B] hover:bg-white/40' ?>">
            <i class="fa-solid fa-chart-line text-base"></i>
            <span class="font-bold text-sm">Sales Records</span>
        </a>

        <div class="space-y-1">
            <button onclick="toggleReportMenu()" 
               class="w-full flex items-center justify-between px-5 py-3.5 rounded-2xl transition-all group <?= ($current_page == 'reports.php') ? 'bg-[#0073E6] text-white shadow-lg shadow-blue-200' : 'text-[#64748B] hover:bg-white/40' ?>">
                <div class="flex items-center gap-4">
                    <i class="fa-solid fa-file-invoice text-base"></i>
                    <span class="font-bold text-sm">Reports</span>
                </div>
                <i id="reportArrow" class="fa-solid fa-chevron-down text-[10px] transition-transform <?= ($current_page == 'reports.php') ? 'rotate-180' : '' ?>"></i>
            </button>
            
            <div id="reportSubMenu" class="<?= ($current_page == 'reports.php') ? '' : 'hidden' ?> pl-12 space-y-1 mt-1">
                <a href="reports.php?range=daily" class="block py-2 text-xs font-bold <?= (isset($_GET['range']) && $_GET['range'] == 'daily') ? 'text-[#0073E6]' : 'text-[#64748B] hover:text-[#0073E6]' ?>">Daily Report</a>
                <a href="reports.php?range=weekly" class="block py-2 text-xs font-bold <?= (isset($_GET['range']) && $_GET['range'] == 'weekly') ? 'text-[#0073E6]' : 'text-[#64748B] hover:text-[#0073E6]' ?>">Weekly Report</a>
                <a href="reports.php?range=monthly" class="block py-2 text-xs font-bold <?= (isset($_GET['range']) && $_GET['range'] == 'monthly') ? 'text-[#0073E6]' : 'text-[#64748B] hover:text-[#0073E6]' ?>">Monthly Report</a>
            </div>
        </div>
    </nav>
</aside>

<script>
function toggleReportMenu() {
    const menu = document.getElementById('reportSubMenu');
    const arrow = document.getElementById('reportArrow');
    menu.classList.toggle('hidden');
    arrow.classList.toggle('rotate-180');
}
</script>