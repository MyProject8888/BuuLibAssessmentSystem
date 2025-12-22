<!-- Share Dialog Partial (Tailwind/Flowbite style) -->
<div id="shareDialog" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
    <div class="bg-white dark:bg-gray-800 rounded-base shadow-lg w-full max-w-lg p-6 mx-4">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">แชร์แบบประเมิน</h3>
            <button id="shareCloseBtn" class="text-gray-500 hover:text-gray-700 dark:text-gray-300" aria-label="close">✕</button>
        </div>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">ลิงก์แบบประเมิน</label>
            <div class="flex gap-2">
                <input id="shareUrlInput" type="text" readonly class="flex-1 block w-full rounded-lg border border-gray-200 dark:border-gray-700 px-3 py-2 bg-gray-50 dark:bg-gray-900 text-sm text-gray-800 dark:text-gray-100" />
                <button id="copyShareUrl" class="inline-flex items-center px-4 py-2 bg-brand text-white rounded-base text-sm">คัดลอก</button>
            </div>
        </div>

        <div class="mt-4 text-center">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">QR Code</label>
            <div id="shareQr" class="inline-block p-4 bg-white dark:bg-gray-900 rounded-lg"></div>
        </div>

        <div class="mt-6 text-right">
            <button id="shareDoneBtn" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-base text-sm">ปิด</button>
        </div>
    </div>
</div>

<!-- QRCode.js library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    (function(){
        const dialog = document.getElementById('shareDialog');
        const closeBtn = document.getElementById('shareCloseBtn');
        const doneBtn = document.getElementById('shareDoneBtn');
        const urlInput = document.getElementById('shareUrlInput');
        const copyBtn = document.getElementById('copyShareUrl');
        const qrContainer = document.getElementById('shareQr');
        let qr = null;

        function showShare(url){
            if(!dialog) return;
            urlInput.value = url;
            // generate QR
            qrContainer.innerHTML = '';
            try{ qr = new QRCode(qrContainer, { text: url, width: 180, height: 180 }); }catch(e){ console.error(e); }
            dialog.classList.remove('hidden');
            dialog.classList.add('flex');
        }

        function hideShare(){
            if(!dialog) return;
            dialog.classList.add('hidden');
            dialog.classList.remove('flex');
            qrContainer.innerHTML = '';
        }

        // copy
        if(copyBtn){
            copyBtn.addEventListener('click', function(){
                urlInput.select();
                try{ document.execCommand('copy'); }catch(e){ navigator.clipboard && navigator.clipboard.writeText(urlInput.value); }
            });
        }

        [closeBtn, doneBtn].forEach(b=>{ if(b) b.addEventListener('click', hideShare); });

        // Expose global helper for list page to call
        window.showShareDialog = showShare;
    })();
</script>
