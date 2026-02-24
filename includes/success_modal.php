<div id="successModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden">
    <div class="bg-white rounded-[40px] p-10 shadow-2xl max-w-[420px] w-full mx-4 text-center transform transition-all duration-300 scale-100"> 
        <div class="flex justify-center mb-6">
            <div class="text-7xl animate-bounce">
                🎉
            </div>
        </div>
        <h2 class="text-[28px] font-bold text-gray-900 leading-tight mb-3">
            Login Successfully
        </h2>
        <p class="text-gray-500 text-base mb-10 px-4">
            Your login has been verified. Welcome back to the system!
        </p>
        <div class="px-2">
            <button onclick="window.location.href='dashboard.php'" 
                    class="w-full bg-[#0073E6] text-white font-bold py-4 rounded-2xl hover:bg-blue-700 active:scale-[0.98] transition-all shadow-lg shadow-blue-200 text-lg">
                Back to Dashboard
            </button>
        </div>
    </div>
</div>
<script>
    function showSuccessModal() {
        const modal = document.getElementById('successModal');
        modal.classList.remove('hidden');
    }
</script>