{{-- Modal Component --}}
<div id="popup-modal" tabindex="-1" class="hidden flex overflow-y-auto overflow-x-hidden fixed inset-0 z-50 items-center justify-center p-4">
    <div id="popup-backdrop" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
    <div class="relative p-4 w-full max-w-lg max-h-full z-50">
        <div class="relative bg-white border border-default rounded-lg shadow-2xl p-6 md:p-8 ring-1 ring-black/10">
            <button type="button" class="absolute top-3 end-2.5 text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-full text-sm w-9 h-9 inline-flex justify-center items-center" data-modal-hide="popup-modal">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="p-4 md:p-5 text-center">
                <svg class="mx-auto mb-4 text-fg-disabled w-12 h-12" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 13V8m0 8h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <h3 id="popup-modal-title" class="mb-4 text-lg font-semibold text-gray-900"></h3>
                <p id="popup-modal-message" class="mb-6 text-body text-gray-700"></p>
                <div class="flex items-center space-x-4 justify-center">
                    <button data-modal-hide="popup-modal" type="button" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 shadow font-medium rounded-lg text-sm px-4 py-2.5">
                        ตกลง
                    </button>
                    <button data-modal-hide="popup-modal" type="button" class="text-body bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium shadow font-medium rounded-lg text-sm px-4 py-2.5">
                        ปิด
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
