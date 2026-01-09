{{--
/**
 * ===========================================================================================
 * ไฟล์: ShareDialog.blade.php
 * ===========================================================================================
 * คืออะไร: หน้าต่างแชร์ลิงก์แบบสอบถาม (Modal Dialog)
 * 
 * ทำไมต้องมี: ให้ผู้สร้างแบบสอบถามสามารถแชร์ลิงก์ให้ผู้ตอบได้ง่าย
 *              รองรับทั้งคัดลอก URL และ QR Code
 * 
 * มาจากไหน: ถูกเรียกใช้ (include) ใน List-survey.blade.php
 *            และเปิดผ่านฟังก์ชัน window.showShareDialog(url)
 * 
 * ส่วนประกอบ:
 *    - shareUrlInput: ช่อง input แสดง URL
 *    - copyShareUrl: ปุ่มคัดลอก URL
 *    - shareQr: พื้นที่แสดง QR Code
 *    - ปุ่มปิด (X และ "ปิดหน้าต่าง")
 * 
 * การใช้งาน:
 *    - จาก List-survey: กดปุ่มแชร์ที่การ์ดแบบสอบถาม
 *    - JavaScript เรียก window.showShareDialog(url)
 *    - Modal แสดง URL และสร้าง QR Code
 */
--}}

{{-- ===========================================================================================
     ส่วนที่ 1: Modal Container - กรอบหน้าต่างลอย
     ===========================================================================================
     คืออะไร: พื้นหลังมืดและกล่องหน้าต่าง
     ทำไมซ่อนโดย default: แสดงเมื่อกดปุ่มแชร์เท่านั้น
--}}
<!-- Share Dialog Partial (Tailwind/Flowbite style) -->
<div id="shareDialog" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-full max-h-full">
    <div class="relative w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700 transform transition-all">
            {{-- ===========================================================================================
                 ส่วนที่ 2: Modal Header - หัว Modal
                 =========================================================================================== --}}
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                    แชร์แบบประเมิน
                </h3>
                {{-- ปุ่มปิด (X) มุมขวาบน --}}
                <button id="shareCloseBtn" type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            
            {{-- ===========================================================================================
                 ส่วนที่ 3: Modal Body - เนื้อหาหลัก
                 =========================================================================================== --}}
            <div class="p-4 md:p-5 space-y-4">
                {{-- ส่วน URL และปุ่มคัดลอก --}}
                <div>
                    <label for="shareUrlInput" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ลิงก์แบบประเมิน</label>
                    <div class="flex items-center gap-2">
                        <div class="relative w-full">
                            {{-- ไอคอนลิงก์ --}}
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5.953 7.467 6.094-2.612m.096 8.114L5.857 9.676m.305-1.192a2.581 2.581 0 1 1-5.162 0 2.581 2.581 0 0 1 5.162 0ZM17 3.84a2.581 2.581 0 1 1-5.162 0 2.581 2.581 0 0 1 5.162 0Zm0 10.322a2.581 2.581 0 1 1-5.162 0 2.581 2.581 0 0 1 5.162 0Z"/>
                                </svg>
                            </div>
                            {{-- ช่อง input แสดง URL (อ่านอย่างเดียว) --}}
                            <input type="text" id="shareUrlInput" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" readonly>
                        </div>
                        {{-- ปุ่มคัดลอก URL --}}
                        <button id="copyShareUrl" class="text-white bg-brand hover:bg-brand-strong focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 whitespace-nowrap transition-colors">
                            คัดลอก
                        </button>
                    </div>
                </div>
                
                {{-- ส่วน QR Code - สร้างโดย JavaScript --}}
                <div class="flex flex-col items-center justify-center mt-4">
                    <span class="mb-2 text-sm font-medium text-gray-900 dark:text-white">QR Code</span>
                    <div class="p-3 bg-white rounded-lg border border-gray-200 dark:border-gray-600 shadow-sm">
                        {{-- shareQr: JavaScript จะสร้าง QR Code canvas ที่นี่ --}}
                        <div id="shareQr"></div>
                    </div>
                </div>
            </div>
            
            {{-- ===========================================================================================
                 ส่วนที่ 4: Modal Footer - ปุ่มปิดด้านล่าง
                 =========================================================================================== --}}
            <div class="flex items-center justify-end p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                <button id="shareDoneBtn" type="button" class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700 transition-colors">ปิดหน้าต่าง</button>
            </div>
        </div>
    </div>
</div>

<!-- Flowbite is expected to be bundled via app assets (no CDN here) -->
<script>
    (function(){
        const dialog = document.getElementById('shareDialog');
        const closeBtn = document.getElementById('shareCloseBtn');
        const doneBtn = document.getElementById('shareDoneBtn');
        const urlInput = document.getElementById('shareUrlInput');
        const copyBtn = document.getElementById('copyShareUrl');
        const qrContainer = document.getElementById('shareQr');
        let qr = null;

        function clearQr(){
            qrContainer.innerHTML = '';
            qr = null;
        }

        function generateFallbackUnavailable(){
            qrContainer.innerHTML = '<div class="text-sm text-gray-500">QR generator unavailable — run npm build or include QR CDN</div>';
        }

        function showShare(url){
            if(!dialog) return;
            urlInput.value = url;
            clearQr();

            // Prefer QR from bundled library (window.QRLib), which is provided by resources/js/app.js
            try{
                if (window.QRLib && typeof window.QRLib.toCanvas === 'function'){
                    window.QRLib.toCanvas(url, { width: 160, margin: 1 }, function(err, canvas){
                        if(err){
                            console.error('QRLib error', err);
                            generateFallbackUnavailable();
                            return;
                        }
                        qrContainer.appendChild(canvas);
                    });
                } else {
                    // Not bundled — inform user to build or include CDN
                    console.error('QRLib not found on window');
                    generateFallbackUnavailable();
                }
            }catch(e){
                console.error('Error generating QR', e);
                generateFallbackUnavailable();
            }

            dialog.classList.remove('hidden');
            dialog.classList.add('flex');

            // Reset copy button text
            if(copyBtn) {
                copyBtn.textContent = 'คัดลอก';
                copyBtn.classList.remove('bg-green-600', 'hover:bg-green-700');
                copyBtn.classList.add('bg-brand', 'hover:bg-brand-strong');
            }
        }

        function hideShare(){
            if(!dialog) return;
            dialog.classList.add('hidden');
            dialog.classList.remove('flex');
            clearQr();
        }

        // copy
        if(copyBtn){
            copyBtn.addEventListener('click', function(){
                urlInput.select();
                urlInput.setSelectionRange(0, 99999); // For mobile devices
                
                try{ 
                    navigator.clipboard.writeText(urlInput.value).then(() => {
                        showCopiedFeedback();
                    });
                }catch(e){ 
                    document.execCommand('copy'); 
                    showCopiedFeedback();
                }
            });
        }
        
        function showCopiedFeedback() {
            if(!copyBtn) return;
            copyBtn.textContent = 'คัดลอกแล้ว!';
            copyBtn.classList.remove('bg-brand', 'hover:bg-brand-strong');
            copyBtn.classList.add('bg-green-600', 'hover:bg-green-700');
            
            setTimeout(() => {
                copyBtn.textContent = 'คัดลอก';
                copyBtn.classList.remove('bg-green-600', 'hover:bg-green-700');
                copyBtn.classList.add('bg-brand', 'hover:bg-brand-strong');
            }, 2000);
        }

        [closeBtn, doneBtn].forEach(b=>{ if(b) b.addEventListener('click', hideShare); });
        
        // Close on click outside
        if(dialog) dialog.addEventListener('click', function(e) {
            if (e.target === dialog) {
                hideShare();
            }
        });

        // Expose global helper for list page to call
        window.showShareDialog = showShare;
    })();
</script>
