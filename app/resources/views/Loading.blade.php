<div id="loading-overlay" class="fixed inset-0 z-[9999] hidden bg-gray-900/50 flex items-center justify-center backdrop-blur-sm">
    <div class=" p-6 rounded-lg  flex flex-col items-center">
        <img src="{{ asset('asset/video/loading3.gif') }}" alt="Loading..." class="w-40 h-40">
        <p class="mt-4 text-gray-700 font-semibold animate-pulse">กำลังประมวลผล...</p>
    </div>
</div>

<script>
    // Global function to show loading
    window.showLoading = function() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.classList.remove('hidden');
        }
    }

    // Global function to hide loading
    window.hideLoading = function() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.classList.add('hidden');
        }
    }
</script>
