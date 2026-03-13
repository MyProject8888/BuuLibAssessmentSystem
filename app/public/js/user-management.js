/**
 * ==========================================================================
 * User Management JavaScript
 * ไฟล์รวม JavaScript สำหรับหน้าจัดการผู้ใช้ (User Management Page)
 * ==========================================================================
 *
 * ภาพรวม:
 *   ไฟล์นี้ควบคุมการทำงานทั้งหมดของหน้าจัดการผู้ใช้ ได้แก่
 *   - แสดง Toast / Alert notification
 *   - เปิด/ปิดสถานะผู้ใช้ (Active/Inactive)
 *   - แก้ไขข้อมูลผู้ใช้ (Edit Modal)
 *   - ลบ/ซ่อนผู้ใช้ (Delete Modal พร้อมตรวจสอบแบบประเมิน)
 *   - นำเข้าผู้ใช้จากไฟล์ Excel (Import → Preview → Confirm)
 *   - ค้นหาแบบ Live Search + Pagination ด้วย AJAX
 *   - ลบหลายรายการพร้อมกัน (Bulk Delete)
 *
 * การพึ่งพา (Dependencies):
 *   - jQuery            : ใช้สำหรับ AJAX request และ DOM manipulation บางส่วน
 *   - Flowbite          : UI component library (modal, dropdown ฯลฯ)
 *   - Lucide Icons      : ไอคอน SVG (เรียก recreateLucide() หลัง DOM เปลี่ยน)
 *   - window.userRoutes : object เก็บ URL routes ที่ต้องใช้ (กำหนดไว้ใน Blade template)
 *   - window.csrfToken  : CSRF token สำหรับ POST/PATCH/DELETE request
 *
 * สารบัญ (Table of Contents):
 *   1. Toast Notification     — showToast(), closeJsAlert()
 *   2. Status Toggle          — confirmToggle(), toggleUserStatus()
 *   3. Alert Functions        — showAlert(), showSuccessAlert()
 *   4. Edit Modal             — openEditModal()
 *   5. Delete Modal           — showDeleteConfirmModal(), confirmDeleteUser()
 *   6. Import Modal           — handleFileSelect(), doPreview(), confirmImport()
 *   7. Data Loading & Search  — loadUsers(), initLiveSearch()
 *   8. Pagination             — initPaginationHandler(), loadUsersPage()
 *   9. Bulk Delete            — toggleBulkSelectMode(), confirmBulkDelete()
 *  10. DOM Ready Init         — DOMContentLoaded event listeners
 * ==========================================================================
 */

// ==========================================================================
// 1. Toast Notification — แสดง popup แจ้งเตือนกลางจอ
//    ใช้แทน alert() ดั้งเดิม มี 4 ประเภท: success, error, warning, info
// ==========================================================================

/**
 * แสดง Alert Notification แบบ popup กลางจอ (เหมือนกับ MainLayout)
 *
 * สร้าง overlay backdrop + กล่องแจ้งเตือนกลางจอ พร้อมปุ่ม "ตกลง"
 * จะปิดอัตโนมัติใน 5 วินาที หรือกดปุ่ม/คลิก backdrop เพื่อปิดได้
 *
 * @param {string} message - ข้อความที่จะแสดงในกล่องแจ้งเตือน
 * @param {string} [type='info'] - ประเภทการแจ้งเตือน: 'success' | 'error' | 'warning' | 'info'
 *
 * @example
 *   showToast('บันทึกข้อมูลเรียบร้อย', 'success');
 *   showToast('ไม่พบข้อมูล', 'error');
 */
function showToast(message, type = 'info') {
    // ลบ alert เก่าถ้ามี
    const oldBackdrop = document.getElementById('jsAlertBackdrop');
    const oldContainer = document.getElementById('jsAlertContainer');
    if (oldBackdrop) oldBackdrop.remove();
    if (oldContainer) oldContainer.remove();

    // กำหนดสีและไอคอนตามประเภท
    const config = {
        success: {
            title: 'สำเร็จ!',
            iconBg: '#dcfce7', // green-100
            iconColor: '#22c55e', // green-500
            titleColor: '#166534', // green-800
            buttonBg: '#22c55e', // green-500
            buttonHoverBg: '#16a34a', // green-600
            icon: 'check-circle'
        },
        error: {
            title: 'เกิดข้อผิดพลาด!',
            iconBg: '#fee2e2', // red-100
            iconColor: '#ef4444', // red-500
            titleColor: '#991b1b', // red-800
            buttonBg: '#ef4444', // red-500
            buttonHoverBg: '#dc2626', // red-600
            icon: 'alert-circle'
        },
        warning: {
            title: 'แจ้งเตือน',
            iconBg: '#fef3c7', // amber-100
            iconColor: '#f59e0b', // amber-500
            titleColor: '#92400e', // amber-800
            buttonBg: '#f59e0b', // amber-500
            buttonHoverBg: '#d97706', // amber-600
            icon: 'alert-triangle'
        },
        info: {
            title: 'ข้อมูล',
            iconBg: '#dbeafe', // blue-100
            iconColor: '#3b82f6', // blue-500
            titleColor: '#1e40af', // blue-800
            buttonBg: '#3b82f6', // blue-500
            buttonHoverBg: '#2563eb', // blue-600
            icon: 'info'
        }
    };

    // fallback เป็น 'info' ถ้า type ไม่ตรงกับ key ใดเลย
    const c = config[type] || config.info;

    // --- สร้าง backdrop (พื้นหลังมืดเบลอ) ---
    const backdrop = document.createElement('div');
    backdrop.id = 'jsAlertBackdrop';
    backdrop.className = 'fixed inset-0 z-[9999]';
    backdrop.style.cssText = 'background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);';
    backdrop.onclick = closeJsAlert;

    // --- สร้าง container (กล่องแจ้งเตือนกลางจอ) ---
    const container = document.createElement('div');
    container.id = 'jsAlertContainer';
    container.className = 'fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-[99999] w-full max-w-sm sm:max-w-md px-4';

    // --- สร้างเนื้อหา alert (ไอคอน + ข้อความ + ปุ่มตกลง) ---
    container.innerHTML = `
        <div class="bg-white rounded-xl p-6 flex flex-col items-center gap-4 animate-slide-in" role="alert" style="box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);">
            <div class="w-16 h-16 rounded-full flex items-center justify-center" style="background-color: ${c.iconBg};">
                <i data-lucide="${c.icon}" class="w-10 h-10" style="color: ${c.iconColor};"></i>
            </div>
            <div class="text-center">
                <p class="text-xl font-bold mb-2" style="color: ${c.titleColor};">${c.title}</p>
                <p class="text-base" style="color: #4b5563;">${message}</p>
            </div>
            <button type="button" onclick="closeJsAlert()" class="mt-2 px-6 py-2 text-white font-semibold rounded-lg transition-colors" style="background-color: ${c.buttonBg};" onmouseover="this.style.backgroundColor='${c.buttonHoverBg}'" onmouseout="this.style.backgroundColor='${c.buttonBg}'">
                ตกลง
            </button>
        </div>
    `;

    // เพิ่ม backdrop และ container เข้า DOM
    document.body.appendChild(backdrop);
    document.body.appendChild(container);
    document.body.classList.add('alert-active'); // ใช้ CSS class เพื่อป้องกัน scroll ขณะแสดง alert

    // สร้างไอคอน Lucide ใหม่ให้กับ element ที่เพิ่งถูกสร้าง
    if (typeof window.recreateLucide === 'function') {
        window.recreateLucide();
    }

    // ตั้ง timer ปิดอัตโนมัติหลัง 5 วินาที
    setTimeout(closeJsAlert, 5000);
}

/**
 * ปิด Alert Popup ที่สร้างโดย showToast()
 * ลบ backdrop + container ออกจาก DOM และคืนสถานะ body
 */
function closeJsAlert() {
    const backdrop = document.getElementById('jsAlertBackdrop');
    const container = document.getElementById('jsAlertContainer');
    if (backdrop) backdrop.remove();
    if (container) container.remove();
    document.body.classList.remove('alert-active');
}

// ==========================================================================
// 2. Status Toggle — เปิด/ปิดสถานะผู้ใช้ (Active / Inactive)
//    Flow: checkbox click → confirmToggle() → showToggleStatusModal()
//          → user ยืนยัน → confirmToggleStatus() → toggleUserStatus() → AJAX
// ==========================================================================

/** @type {{ checkbox: HTMLInputElement|null, userId: string|null, userName: string, willActivate: boolean }} */
let pendingToggle = {
    checkbox: null,
    userId: null,
    userName: null,
    willActivate: false
};

/**
 * เริ่มขั้นตอนยืนยันก่อนเปลี่ยนสถานะผู้ใช้
 *
 * ถูกเรียกจาก onchange ของ checkbox toggle ในแต่ละแถวของตาราง
 * → เก็บข้อมูลไว้ใน pendingToggle แล้วเปิด modal ยืนยัน
 * → ถ้ายืนยัน: เรียก confirmToggleStatus() → toggleUserStatus()
 * → ถ้ายกเลิก: revert checkbox กลับสถานะเดิม
 *
 * @param {HTMLInputElement} checkbox - checkbox element ที่ถูกคลิก
 * @param {string|number} userId - รหัสผู้ใช้
 */
function confirmToggle(checkbox, userId) {
    const willActivate = checkbox.checked;
    const row = checkbox.closest('tr');
    const userName = row ? row.querySelector('td:nth-child(3)')?.textContent?.trim() || 'ผู้ใช้' : 'ผู้ใช้';

    // เก็บข้อมูลไว้สำหรับ confirm
    pendingToggle = {
        checkbox: checkbox,
        userId: userId,
        userName: userName,
        willActivate: willActivate
    };

    // แสดง modal
    showToggleStatusModal(userName, willActivate);
}

/**
 * แสดง Modal ยืนยันการเปลี่ยนสถานะผู้ใช้
 *
 * ปรับสี/ข้อความของ modal ตามว่าจะ "เปิด" (สีเขียว) หรือ "ปิด" (สีแดง)
 *
 * @param {string} userName - ชื่อผู้ใช้ที่จะแสดงใน modal
 * @param {boolean} willActivate - true = เปิดใช้งาน, false = ปิดใช้งาน
 */
function showToggleStatusModal(userName, willActivate) {
    const modal = document.getElementById('toggleStatusModal');
    const backdrop = document.getElementById('toggleStatusBackdrop');
    const header = document.getElementById('toggleStatusHeader');
    const title = document.getElementById('toggleStatusTitle');
    const message = document.getElementById('toggleStatusMessage');
    const userBox = document.getElementById('toggleUserBox');
    const userIcon = document.getElementById('toggleUserIcon');
    const userNameEl = document.getElementById('toggleUserName');
    const description = document.getElementById('toggleStatusDescription');
    const confirmBtn = document.getElementById('confirmToggleStatusBtn');
    const iconActivate = document.getElementById('toggleIconActivate');
    const iconDeactivate = document.getElementById('toggleIconDeactivate');

    // ตั้งค่าชื่อผู้ใช้
    if (userNameEl) userNameEl.textContent = userName;

    if (willActivate) {
        // เปิดใช้งาน - สีเขียว
        header.style.background = 'linear-gradient(to right, #22c55e, #16a34a)';
        title.textContent = 'ยืนยันการเปิดใช้งาน';
        message.textContent = 'คุณต้องการเปิดใช้งานผู้ใช้นี้หรือไม่?';

        userBox.style.backgroundColor = '#f0fdf4';
        userBox.style.borderColor = '#bbf7d0';
        userIcon.style.color = '#22c55e'; // สีเขียว
        userNameEl.style.color = '#15803d';
        userNameEl.className = 'font-semibold';

        description.textContent = 'ผู้ใช้จะสามารถเข้าสู่ระบบได้';

        confirmBtn.textContent = 'ยืนยันเปิดใช้งาน';
        confirmBtn.style.backgroundColor = '#16a34a';
        confirmBtn.onmouseover = function() { this.style.backgroundColor = '#15803d'; };
        confirmBtn.onmouseout = function() { this.style.backgroundColor = '#16a34a'; };

        iconActivate.classList.remove('hidden');
        iconDeactivate.classList.add('hidden');
    } else {
        // ปิดใช้งาน - สีแดง
        header.style.background = 'linear-gradient(to right, #ef4444, #dc2626)';
        title.textContent = 'ยืนยันการปิดใช้งาน';
        message.textContent = 'คุณต้องการปิดใช้งานผู้ใช้นี้หรือไม่?';

        userBox.style.backgroundColor = '#fef2f2';
        userBox.style.borderColor = '#fecaca';
        userIcon.style.color = '#ef4444'; // สีแดง
        userNameEl.style.color = '#b91c1c';
        userNameEl.className = 'font-semibold';

        description.textContent = 'ผู้ใช้จะไม่สามารถเข้าสู่ระบบได้';

        confirmBtn.textContent = 'ยืนยันปิดใช้งาน';
        confirmBtn.style.backgroundColor = '#dc2626';
        confirmBtn.onmouseover = function() { this.style.backgroundColor = '#b91c1c'; };
        confirmBtn.onmouseout = function() { this.style.backgroundColor = '#dc2626'; };

        iconActivate.classList.add('hidden');
        iconDeactivate.classList.remove('hidden');
    }

    // แสดง modal
    if (backdrop) backdrop.classList.remove('hidden');
    if (modal) modal.classList.remove('hidden');
}

/**
 * ปิด Modal ยืนยันสถานะ
 *
 * @param {boolean} [confirmed=false] - true = ผู้ใช้กดยืนยันแล้ว (ไม่ต้อง revert), false = ยกเลิก (revert checkbox)
 */
function closeToggleStatusModal(confirmed = false) {
    const modal = document.getElementById('toggleStatusModal');
    const backdrop = document.getElementById('toggleStatusBackdrop');

    if (modal) modal.classList.add('hidden');
    if (backdrop) backdrop.classList.add('hidden');

    // ถ้ายกเลิก (ไม่ได้ยืนยัน) ให้ revert checkbox
    if (!confirmed && pendingToggle.checkbox) {
        pendingToggle.checkbox.checked = !pendingToggle.willActivate;
    }

    // รีเซ็ต pending data
    if (confirmed) {
        pendingToggle = {
            checkbox: null,
            userId: null,
            userName: null,
            willActivate: false
        };
    }
}

/**
 * ยืนยันและดำเนินการเปลี่ยนสถานะ
 *
 * ถูกเรียกจากปุ่ม "ยืนยัน" ใน modal → เก็บค่าจาก pendingToggle
 * → ปิด modal → เรียก toggleUserStatus() เพื่อส่ง AJAX
 */
function confirmToggleStatus() {
    if (!pendingToggle.userId) {
        closeToggleStatusModal(true);
        return;
    }

    // เก็บข้อมูลไว้ก่อนปิด modal
    const userId = pendingToggle.userId;
    const willActivate = pendingToggle.willActivate;

    // ปิด modal และรีเซ็ต pending
    const modal = document.getElementById('toggleStatusModal');
    const backdrop = document.getElementById('toggleStatusBackdrop');
    if (modal) modal.classList.add('hidden');
    if (backdrop) backdrop.classList.add('hidden');

    // รีเซ็ต pending
    pendingToggle = {
        checkbox: null,
        userId: null,
        userName: null,
        willActivate: false
    };

    // เรียกฟังก์ชัน toggle ด้วยค่าที่เก็บไว้
    toggleUserStatus(userId, willActivate);
}

/**
 * ส่ง AJAX PATCH เพื่ออัปเดตสถานะ Active/Inactive ที่ backend
 *
 * Route: PATCH /users/{id}/toggle-status
 * สำเร็จ → อัปเดตข้อความสถานะในตาราง + แสดง toast
 * ล้มเหลว → revert checkbox กลับ + แสดง toast error
 *
 * @param {string|number} userId - รหัสผู้ใช้
 * @param {boolean} isActive - true = เปิดใช้งาน, false = ปิดใช้งาน
 */
function toggleUserStatus(userId, isActive) {
    const status = isActive ? 1 : 0;
    const actionText = isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน';

    $.ajax({
        url: window.userRoutes.toggleStatus.replace(':id', userId),
        type: "POST",
        data: {
            _token: window.csrfToken,
            _method: "PATCH",
            User_status: status
        },
        success: function(response) {
            // Update status text in table row
            $(`.status-text-${userId}`).text(isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน');

            // แสดง toast สวยๆ กลางจอ
            showToast(`${actionText}ผู้ใช้เรียบร้อยแล้ว`, 'success');
        },
        error: function(xhr) {
            // Revert checkbox visual state on error
            const checkbox = $(`.status-toggle[data-user-id="${userId}"]`);
            checkbox.prop('checked', !isActive);

            // แสดง toast error
            showToast(`ไม่สามารถ${actionText}ผู้ใช้ได้`, 'error');
        }
    });
}

// ==========================================================================
// 3. Alert Functions — แจ้งเตือนแบบ toast มุมบนขวา
//    ใช้สำหรับแจ้งเตือนที่ไม่ต้องการ overlay เต็มจอ (ต่างจาก showToast)
// ==========================================================================

/**
 * แสดง Alert แบบ floating card ที่มุมบนขวาของหน้า
 * จะหายไปอัตโนมัติหลัง 5 วินาที
 *
 * @param {string} alertHtml - HTML string ของ alert ที่จะแสดง
 */
function showAlert(alertHtml) {
    // หา container สำหรับ alert หรือสร้างใหม่ถ้ายังไม่มี
    let container = document.getElementById('alert-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'alert-container';
        container.className = 'fixed top-20 right-4 z-[9999] flex flex-col gap-2 max-w-md';
        document.body.appendChild(container);
    }
    container.insertAdjacentHTML('beforeend', alertHtml);

    // Auto-remove alert after 5 seconds
    setTimeout(() => {
        const alert = container.querySelector('[data-alert]');
        if (alert) alert.remove();
    }, 5000);
}

/**
 * แสดง Success Alert สำเร็จ (สีเขียว) — wrapper ของ showAlert()
 *
 * @param {string} message - ข้อความที่จะแสดง
 */
function showSuccessAlert(message) {
    const alertHtml = `
        <div class="bg-white border-l-4 border-green-500 rounded-lg p-4 flex items-start justify-between gap-3" role="alert" data-alert style="box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); background-color: rgba(255, 255, 255, 0.98);">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <p class="font-semibold text-green-800">สำเร็จ!</p>
                    <p class="text-sm text-green-700">${message}</p>
                </div>
            </div>
            <button type="button" class="text-green-500 hover:text-green-700" onclick="this.closest('[data-alert]').remove()" aria-label="ปิดการแจ้งเตือน">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>
    `;
    showAlert(alertHtml);
}

// ==========================================================================
// 4. Edit Modal — แก้ไขข้อมูลผู้ใช้
//    เปิดจากปุ่ม "แก้ไข" ในตาราง → เติมข้อมูลลงฟอร์ม → submit ไป PUT route
// ==========================================================================

/**
 * เปิด Modal แก้ไขข้อมูลผู้ใช้ พร้อมเติมค่าลงในฟอร์ม
 *
 * กฎพิเศษ: ถ้า login_type === 'buu' (ผู้ใช้จาก BUU SSO)
 *   → ปิดการแก้ไขทุกฟิลด์ ยกเว้น "สิทธิ์การใช้งาน (Role)"
 *   → แสดง toast แจ้งให้ผู้ใช้ทราบ
 *
 * @param {Object} user - ข้อมูลผู้ใช้
 * @param {string|number} user.User_id
 * @param {string} user.User_name
 * @param {string} user.User_Email
 * @param {string|number} user.Role_id
 * @param {string} user.User_type
 * @param {string} [user.login_type] - 'buu' | 'local'
 */
function openEditModal(user) {
    document.getElementById('edit_User_id').value = user.User_id;
    document.getElementById('edit_User_name').value = user.User_name;
    document.getElementById('edit_User_Email').value = user.User_Email;
    document.getElementById('edit_Role_id').value = user.Role_id;
    document.getElementById('edit_User_type').value = user.User_type;

    // ล้างช่องรหัสผ่าน (เสมอว่างเพราะไม่ควรแสดง password ที่เก่า)
    document.getElementById('edit_User_password').value = '';

    // Update form action URL (replace :id placeholder)
    let form = document.getElementById('editUserForm');
    form.action = window.userRoutes.update.replace(':id', user.User_id);

    // ถ้า login_type เป็น 'buu' ให้ปิดใช้งานการแก้ไขทั้งหมดยกเว้น Role
    if (user.login_type === 'buu') {
        // ปิดใช้งานฟิลด์ที่ไม่ต้องการแก้ไข
        document.getElementById('edit_User_name').disabled = true;
        document.getElementById('edit_User_Email').disabled = true;
        document.getElementById('edit_User_password').disabled = true;
        document.getElementById('edit_User_type').disabled = true;

        // เปิดใช้งาน Role เท่านั้น
        document.getElementById('edit_Role_id').disabled = false;

        // เพิ่มสีบ้างให้แสดงว่าปิดใช้งาน
        const disabledFields = ['edit_User_name', 'edit_User_Email', 'edit_User_password', 'edit_User_type'];
        disabledFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.classList.add('opacity-60', 'bg-gray-100', 'cursor-not-allowed');
            }
        });

        // แสดงข้อมูลเพิ่มเติม
        showToast('ผู้ใช้ BUU สามารถแก้ไขได้เฉพาะสิทธิ์การใช้งานเท่านั้น', 'info');
    } else {
        // เปิดใช้งานฟิลด์ทั้งหมดสำหรับผู้ใช้ปกติ
        document.getElementById('edit_User_name').disabled = false;
        document.getElementById('edit_User_Email').disabled = false;
        document.getElementById('edit_User_password').disabled = false;
        document.getElementById('edit_User_type').disabled = false;
        document.getElementById('edit_Role_id').disabled = false;

        // ลบสีที่เพิ่มให้
        const allFields = ['edit_User_name', 'edit_User_Email', 'edit_User_password', 'edit_User_type', 'edit_Role_id'];
        allFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.classList.remove('opacity-60', 'bg-gray-100', 'cursor-not-allowed');
            }
        });
    }
}

// ==========================================================================
// 5. Delete Modal — ลบ/ซ่อนผู้ใช้
//    Flow: ปุ่ม "ลบ" → showDeleteConfirmModal()
//          → AJAX ตรวจสอบว่ามีแบบประเมินหรือไม่
//            - มี  → เปลี่ยนเป็น "ซ่อน" (สีเหลือง, กู้คืนได้)
//            - ไม่มี → "ลบจริง" (สีแดง, ลบถาวร)
//          → ยืนยัน → confirmDeleteUser() → AJAX DELETE
// ==========================================================================

/** @type {{ id: string|number, name: string, url: string }|null} ข้อมูลผู้ใช้ที่กำลังจะลบ */
let userToDelete = null;

/** @type {'delete'|'hide'} ประเภทการดำเนินการ — 'delete' = ลบถาวร, 'hide' = ซ่อน (soft delete) */
let deleteAction = 'delete';

/**
 * แสดง Modal ยืนยันการลบผู้ใช้
 *
 * ขั้นตอน:
 *   1. เปิด modal พร้อมแสดง loading spinner
 *   2. เรียก AJAX ตรวจสอบว่าผู้ใช้มีแบบประเมินที่เชื่อมอยู่หรือไม่
 *   3. ถ้ามีแบบประเมิน → เปลี่ยน modal เป็นโหมด "ซ่อน" (สีเหลือง)
 *   4. ถ้าไม่มี → modal โหมด "ลบถาวร" (สีแดง)
 *
 * @param {string|number} userId - รหัสผู้ใช้
 * @param {string} userName - ชื่อผู้ใช้ (แสดงใน modal)
 * @param {string} deleteUrl - URL สำหรับลบ (ถูกสร้างจาก Blade template)
 */
async function showDeleteConfirmModal(userId, userName, deleteUrl) {
    userToDelete = { id: userId, name: userName, url: deleteUrl };

    const modal = document.getElementById('deleteConfirmModal');
    const backdrop = document.getElementById('deleteConfirmBackdrop');
    const userNameEl = document.getElementById('deleteUserName');
    const loadingEl = document.getElementById('deleteModalLoading');
    const contentEl = document.getElementById('deleteModalContent');
    const confirmBtn = document.getElementById('confirmDeleteBtn');

    // แสดง modal พร้อม loading
    backdrop.classList.remove('hidden');
    modal.classList.remove('hidden');
    loadingEl.classList.remove('hidden');
    contentEl.classList.add('hidden');

    // ซ่อนปุ่มยืนยันระหว่าง loading
    if (confirmBtn) {
        confirmBtn.classList.add('hidden');
    }

    try {
        // ตรวจสอบว่าผู้ใช้มีแบบประเมินหรือไม่
        const checkUrl = window.userRoutes.checkBeforeDelete.replace(':id', userId);
        const response = await fetch(checkUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        // ซ่อน loading แสดง content
        loadingEl.classList.add('hidden');
        contentEl.classList.remove('hidden');

        // แสดงชื่อผู้ใช้
        userNameEl.textContent = userName;

        const headerEl = document.getElementById('deleteModalHeader');
        const titleEl = document.getElementById('deleteModalTitle');
        const messageEl = document.getElementById('deleteModalMessage');
        const userBoxEl = document.getElementById('deleteUserBox');
        const hideInfoEl = document.getElementById('deleteHideInfo');
        const formCountEl = document.getElementById('formCount');
        const warningTextEl = document.getElementById('deleteWarningText');
        const deleteIconEl = document.getElementById('deleteIconDelete');
        const hideIconEl = document.getElementById('deleteIconHide');

        if (data.has_forms) {
            // มีแบบประเมิน → จะซ่อนแทน
            deleteAction = 'hide';

            // เปลี่ยน header เป็นสีเหลือง (ใช้ inline style เพื่อให้แน่ใจว่าทำงาน)
            headerEl.style.background = 'linear-gradient(to right, #f59e0b, #d97706)';
            titleEl.textContent = 'ยืนยันการซ่อนผู้ใช้';
            titleEl.style.color = '#ffffff';
            messageEl.textContent = 'ผู้ใช้นี้จะถูกซ่อนแทนการลบ';
            messageEl.style.color = '#78350f';

            // เปลี่ยนสี user box
            userBoxEl.style.backgroundColor = '#fffbeb';
            userBoxEl.style.borderColor = '#fcd34d';
            userNameEl.style.color = '#b45309';

            // แสดงข้อมูลเพิ่มเติม
            hideInfoEl.classList.remove('hidden');
            formCountEl.textContent = data.form_count;

            // เปลี่ยนคำเตือน
            warningTextEl.textContent = 'คุณสามารถกู้คืนผู้ใช้นี้ได้ในภายหลัง';
            warningTextEl.style.color = '#6b7280';

            // เปลี่ยนปุ่ม
            confirmBtn.textContent = 'ยืนยันซ่อน';
            confirmBtn.style.backgroundColor = '#d97706';
            confirmBtn.style.color = '#ffffff';
            confirmBtn.classList.remove('hidden');

            // เปลี่ยน icon
            deleteIconEl.classList.add('hidden');
            hideIconEl.classList.remove('hidden');
        } else {
            // ไม่มีแบบประเมิน → ลบจริง
            deleteAction = 'delete';

            // Reset เป็นสีแดง (ใช้ inline style)
            headerEl.style.background = 'linear-gradient(to right, #ef4444, #dc2626)';
            titleEl.textContent = 'ยืนยันการลบผู้ใช้';
            titleEl.style.color = '#ffffff';
            messageEl.textContent = 'คุณต้องการลบผู้ใช้นี้หรือไม่?';
            messageEl.style.color = '#4b5563';

            // Reset สี user box
            userBoxEl.style.backgroundColor = '#fef2f2';
            userBoxEl.style.borderColor = '#fecaca';
            userNameEl.style.color = '#b91c1c';

            // ซ่อนข้อมูลเพิ่มเติม
            hideInfoEl.classList.add('hidden');

            // Reset คำเตือน
            warningTextEl.textContent = 'การดำเนินการนี้ไม่สามารถย้อนกลับได้';
            warningTextEl.style.color = '#6b7280';

            // Reset ปุ่ม
            confirmBtn.textContent = 'ยืนยันลบ';
            confirmBtn.style.backgroundColor = '#dc2626';
            confirmBtn.style.color = '#ffffff';
            confirmBtn.classList.remove('hidden');

            // Reset icon
            deleteIconEl.classList.remove('hidden');
            hideIconEl.classList.add('hidden');
        }

        // แสดงปุ่มยืนยันและเปิดใช้งาน
        confirmBtn.classList.remove('hidden');
        confirmBtn.disabled = false;

    } catch (error) {
        console.error('Error checking user:', error);
        // Fallback - แสดง modal ลบปกติ
        loadingEl.classList.add('hidden');
        contentEl.classList.remove('hidden');
        userNameEl.textContent = userName;
        deleteAction = 'delete';
        const btn = document.getElementById('confirmDeleteBtn');
        if (btn) {
            btn.classList.remove('hidden');
            btn.disabled = false;
        }
    }
}

/**
 * ยืนยันและดำเนินการลบ/ซ่อนผู้ใช้
 *
 * ส่ง AJAX DELETE → backend ตัดสินใจเองว่าจะลบจริงหรือซ่อน
 * สำเร็จ → แสดง toast + reload หน้าหลัง 1.5 วินาที
 * ล้มเหลว → แสดง toast error
 */
async function confirmDeleteUser() {
    if (!userToDelete) return;

    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const originalText = confirmBtn.textContent;
    confirmBtn.disabled = true;
    confirmBtn.textContent = 'กำลังดำเนินการ...';

    try {
        const deleteUrl = window.userRoutes.destroy.replace(':id', userToDelete.id);
        const response = await fetch(deleteUrl, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success) {
            closeDeleteConfirmModal();

            // แสดง toast ตามประเภทการดำเนินการ
            if (data.action === 'hidden') {
                showToast(data.message, 'warning');
            } else {
                showToast(data.message, 'success');
            }

            // รีเฟรชหน้าเพื่อแสดงข้อมูลที่อัพเดตแล้ว
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showToast(data.message || 'เกิดข้อผิดพลาด', 'error');
            confirmBtn.disabled = false;
            confirmBtn.textContent = originalText;
        }

    } catch (error) {
        console.error('Error deleting user:', error);
        showToast('เกิดข้อผิดพลาดในการดำเนินการ', 'error');
        confirmBtn.disabled = false;
        confirmBtn.textContent = originalText;
    }
}

/**
 * ปิด Modal ยืนยันการลบ และ reset state กลับค่าเริ่มต้น
 */
function closeDeleteConfirmModal() {
    const modal = document.getElementById('deleteConfirmModal');
    const backdrop = document.getElementById('deleteConfirmBackdrop');

    if (modal) modal.classList.add('hidden');
    if (backdrop) backdrop.classList.add('hidden');

    // Reset state
    userToDelete = null;
    deleteAction = 'delete';
}

// ==========================================================================
// 6. Import Modal — นำเข้าผู้ใช้จากไฟล์ Excel
//    Flow: ปุ่ม "นำเข้า" → showImportModal() → เลือกไฟล์
//          → handleFileSelect() → doPreview() → AJAX POST ไป preview endpoint
//          → แสดง preview ในตาราง (renderPreviewTable)
//          → ยืนยัน → confirmImport() → AJAX POST ไป import endpoint
//          → สำเร็จ: showImportSuccessModal() / ล้มเหลว: showImportErrorModal()
// ==========================================================================

/**
 * จัดการเมื่อผู้ใช้เลือกไฟล์ Excel
 *
 * อัปเดต UI แสดงชื่อไฟล์ แล้วเรียก doPreview() อัตโนมัติ
 *
 * @param {HTMLInputElement} input - file input element
 */
function handleFileSelect(input) {
    const placeholder = document.getElementById('upload-placeholder');
    const fileSelected = document.getElementById('file-selected');
    const fileName = document.getElementById('file-name');
    const loadingIndicator = document.getElementById('importLoading');

    if (input.files && input.files[0]) {
        // แสดงชื่อไฟล์
        placeholder.classList.add('hidden');
        fileSelected.classList.remove('hidden');
        fileSelected.classList.add('flex');
        fileName.textContent = input.files[0].name;

        // แสดง loading และเริ่ม preview อัตโนมัติ
        loadingIndicator.classList.remove('hidden');
        doPreview(input);
    } else {
        placeholder.classList.remove('hidden');
        fileSelected.classList.add('hidden');
        fileSelected.classList.remove('flex');
        loadingIndicator.classList.add('hidden');
    }
}

/**
 * ส่งไฟล์ไป Preview Endpoint แล้วแสดงตาราง preview
 *
 * Route: POST /users/import-preview
 * Response: { token, headers[], preview[] }
 *   - token: ใช้อ้างอิงไฟล์ที่ upload ไว้แล้วตอน confirm
 *   - headers: ชื่อคอลัมน์ของ Excel
 *   - preview: ข้อมูลแต่ละแถว พร้อมสถานะ valid/errors
 *
 * @param {HTMLInputElement} input - file input element ที่มีไฟล์
 */
function doPreview(input) {
    const loadingIndicator = document.getElementById('importLoading');

    if (!input.files.length) {
        loadingIndicator.classList.add('hidden');
        return;
    }

    const fd = new FormData();
    fd.append('file', input.files[0]);

    fetch(window.userRoutes.importPreview, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': window.csrfToken },
        body: fd
    })
    .then(async res => {
        if (!res.ok) {
            const json = await res.json().catch(()=>null);
            throw new Error((json && json.error) ? json.error : 'ไม่สามารถอ่านไฟล์ได้');
        }
        return res.json();
    })
    .then(data => {
        loadingIndicator.classList.add('hidden');
        document.getElementById('import-token').value = data.token;
        renderPreviewTable(data.headers, data.preview);
        // ปิด Import modal และเปิด Preview Modal
        hideImportModal();
        showPreviewModal();
    })
    .catch(err => {
        loadingIndicator.classList.add('hidden');
        alert(err.message || 'เกิดข้อผิดพลาดขณะอ่านไฟล์');
        input.value = '';
        // reset UI
        const placeholder = document.getElementById('upload-placeholder');
        const fileSelected = document.getElementById('file-selected');
        placeholder.classList.remove('hidden');
        fileSelected.classList.add('hidden');
        fileSelected.classList.remove('flex');
    });
}

/**
 * สร้างตาราง Preview ข้อมูลจาก Excel ก่อนนำเข้า
 *
 * - แสดงสรุปจำนวนแถวถูกต้อง/ผิดพลาดด้านบน
 * - ถ้ามี error → ปิดปุ่ม "ยืนยันนำเข้า"
 * - แต่ละแถวแสดงสถานะ ถูกต้อง (เขียว) หรือ ข้อผิดพลาด (แดง)
 *
 * @param {string[]} headers - ชื่อคอลัมน์ของ Excel
 * @param {Array<{ row: number, data: Object, valid: boolean, errors: string[] }>} preview - ข้อมูลแต่ละแถว
 */
function renderPreviewTable(headers, preview) {
    const thead = document.getElementById('importPreviewHead');
    const tbody = document.getElementById('importPreviewBody');
    const errorSummary = document.getElementById('importErrorSummary');
    const confirmBtn = document.getElementById('confirmImportBtn');

    // หา errors ทั้งหมด
    const errorRows = preview.filter(r => !r.valid);
    const validRows = preview.filter(r => r.valid);

    // แสดงสรุป errors ถ้ามี
    if (errorSummary) {
        if (errorRows.length > 0) {
            let summaryHtml = `
                <div class="bg-red-50 border border-red-300 rounded-lg px-4 py-2 mb-3 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-red-800 font-semibold">พบข้อมูลไม่ถูกต้อง ${errorRows.length} แถว จาก ${preview.length} แถว</span>
                    </div>
                    <span class="text-red-600 text-sm">กรุณาแก้ไขไฟล์ Excel แล้วอัปโหลดใหม่</span>
                </div>
            `;
            errorSummary.innerHTML = summaryHtml;
            errorSummary.classList.remove('hidden');

            // ปิดปุ่มยืนยันถ้ามี error
            if (confirmBtn) {
                confirmBtn.disabled = true;
                confirmBtn.classList.add('opacity-50', 'cursor-not-allowed');
                confirmBtn.classList.remove('hover:bg-green-700');
            }
        } else {
            // แสดงข้อความว่าข้อมูลถูกต้องทั้งหมด
            errorSummary.innerHTML = `
                <div class="bg-green-50 border border-green-300 rounded-lg px-4 py-2 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-green-800 font-semibold">ข้อมูลถูกต้องทั้งหมด ${preview.length} แถว พร้อมนำเข้า</span>
                </div>
            `;
            errorSummary.classList.remove('hidden');

            // เปิดปุ่มยืนยัน
            if (confirmBtn) {
                confirmBtn.disabled = false;
                confirmBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                confirmBtn.classList.add('hover:bg-green-700');
            }
        }
    }

    // สร้าง header พร้อมคอลัมน์เลขแถว
    thead.innerHTML = '<tr><th class="px-3 py-2 border text-center font-semibold w-16">แถวที่</th>' + headers.map(h => `<th class="px-3 py-2 border text-left font-semibold">${h}</th>`).join('') + '<th class="px-3 py-2 border font-semibold min-w-[200px]">สถานะ</th></tr>';

    // สร้าง body พร้อมเลขแถว
    tbody.innerHTML = preview.map(r => {
        const rowClass = r.valid ? '' : 'bg-red-50';
        const rowNumClass = r.valid ? 'text-gray-700' : 'text-red-700 font-bold';
        const cols = headers.map(h => `<td class="px-3 py-2 border bg-white">${(r.data[h] ?? '')}</td>`).join('');
        const status = r.valid
            ? `<td class="px-3 py-2 border bg-green-50 text-green-600 font-medium">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    ถูกต้อง
                </span>
               </td>`
            : `<td class="px-3 py-2 border bg-red-50 text-red-600">
                <span class="flex items-start gap-1">
                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <span>${r.errors.join('; ')}</span>
                </span>
               </td>`;
        return `<tr class="${rowClass}"><td class="px-3 py-2 border text-center ${rowNumClass}">${r.row}</td>${cols}${status}</tr>`;
    }).join('');
}

/** เปิด Import Modal สำหรับเลือกไฟล์ Excel */
function showImportModal() {
    const importBackdrop = document.getElementById('importUserBackdrop');
    const importModal = document.getElementById('importUserModal');
    if (importBackdrop) importBackdrop.classList.remove('hidden');
    if (importModal) {
        importModal.classList.remove('hidden');
        importModal.setAttribute('aria-hidden', 'false');
    }
}

/**
 * ปิด Import Modal
 * ตรวจสอบว่ายังมี modal อื่นเปิดอยู่หรือไม่ ก่อนคืนค่า body overflow
 */
function hideImportModal() {
    // ปิด Import modal และ backdrop
    const importModal = document.getElementById('importUserModal');
    const importBackdrop = document.getElementById('importUserBackdrop');

    if (importModal) {
        importModal.classList.add('hidden');
        importModal.setAttribute('aria-hidden', 'true');
    }
    if (importBackdrop) {
        importBackdrop.classList.add('hidden');
    }

    // คืนค่า body overflow เฉพาะเมื่อไม่มี modal อื่นที่ยังเปิดอยู่
    const otherVisibleFixed = Array.from(document.querySelectorAll('.fixed.inset-0'))
        .some(el => {
            if (!el.id) return !el.classList.contains('hidden');
            // ignore our import-related elements
            const id = el.id.toLowerCase();
            if (id.includes('importuser') || id.includes('importpreview') || id.includes('importerror')) return false;
            return !el.classList.contains('hidden');
        });
    if (!otherVisibleFixed) {
        document.body.classList.remove('overflow-hidden', 'modal-open');
        document.documentElement.classList.remove('overflow-hidden');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }
}

/**
 * ซ่อน backdrop ทั้งหมดที่เกี่ยวข้องกับ Import flow
 *
 * หมายเหตุ: จะซ่อนเฉพาะ element ที่เกี่ยวกับ import เท่านั้น
 * ไม่กระทบ modal ของ Flowbite หรือส่วนอื่น
 */
function removeAllBackdrops() {

    // ซ่อนองค์ประกอบที่เกี่ยวข้องกับการนำเข้าเท่านั้น (ไม่ไปลบ backdrop ของ Flowbite หรือ modal อื่นๆ)
    // รายชื่อ element IDs ที่เกี่ยวข้องกับ import flow ทั้งหมด
    ['importSuccessModal','importSuccessBackdrop','importErrorModal','importErrorBackdrop','importPreviewModal','importPreviewBackdrop','importUserModal','importUserBackdrop']
        .forEach(id => {
            const el = document.getElementById(id);
            if (el) el.classList.add('hidden');
        });

    // คืนค่า body overflow เฉพาะเมื่อไม่มี modal อื่น (non-import) ที่ยังเปิดอยู่
    const anyOtherVisible = Array.from(document.querySelectorAll('.fixed.inset-0'))
        .some(el => {
            if (!el.id) return !el.classList.contains('hidden');
            const id = el.id.toLowerCase();
            if (id.includes('importuser') || id.includes('importpreview') || id.includes('importerror')) return false;
            return !el.classList.contains('hidden');
        });

    if (!anyOtherVisible) {
        document.body.classList.remove('overflow-hidden', 'modal-open');
        document.documentElement.classList.remove('overflow-hidden');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }
}

/** เปิด Preview Modal แสดงตาราง preview ข้อมูลจาก Excel */
function showPreviewModal() {
    document.getElementById('importPreviewBackdrop').classList.remove('hidden');
    document.getElementById('importPreviewModal').classList.remove('hidden');
}

/** ปิด Preview Modal */
function hidePreviewModal() {
    document.getElementById('importPreviewModal').classList.add('hidden');
    document.getElementById('importPreviewBackdrop').classList.add('hidden');
}

/** ปิด Preview แล้วกลับไปหน้า Import เพื่อเลือกไฟล์ใหม่ */
function closePreview() {
    hidePreviewModal();
    showImportModal();
}

/** ยกเลิก Preview → reset ฟอร์ม แล้วเปิด Import modal กลับ */
function cancelImportPreview() {
    hidePreviewModal();
    resetImportForm();
    showImportModal();
}

/**
 * Reset ฟอร์ม Import กลับสู่สถานะเริ่มต้น
 * ล้าง token, file input, error summary, preview table ฯลฯ
 */
function resetImportForm() {
    // clear token and file
    document.getElementById('import-token').value = '';
    const input = document.getElementById('import-file-input');
    input.value = '';
    // reset UI
    const placeholder = document.getElementById('upload-placeholder');
    const fileSelected = document.getElementById('file-selected');
    const loadingIndicator = document.getElementById('importLoading');
    placeholder.classList.remove('hidden');
    fileSelected.classList.add('hidden');
    fileSelected.classList.remove('flex');
    loadingIndicator.classList.add('hidden');
    // reset confirm button
    const confirmBtn = document.getElementById('confirmImportBtn');
    if (confirmBtn) {
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = 'ยืนยันนำเข้า';
        confirmBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        confirmBtn.classList.add('hover:bg-green-700');
    }
    // reset error summary
    const errorSummary = document.getElementById('importErrorSummary');
    if (errorSummary) {
        errorSummary.innerHTML = '';
        errorSummary.classList.add('hidden');
    }
    // ปิด preview modal
    hidePreviewModal();
}

/**
 * ยืนยันนำเข้าข้อมูลจาก Excel
 *
 * ส่ง token ที่ได้จาก preview ไปยัง import endpoint
 * Route: POST /users/import
 * สำเร็จ → showImportSuccessModal() + reload ตาราง
 * ล้มเหลว → showImportErrorModal() (แยกกรณี duplicate / general error)
 */
function confirmImport() {
    const token = document.getElementById('import-token').value;
    const confirmBtn = document.getElementById('confirmImportBtn');

    if (!token) {
        return alert('ไม่มีไฟล์สำหรับนำเข้า');
    }

    // แสดง loading state
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = '<svg class="animate-spin h-4 w-4 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>กำลังนำเข้า...';

    const fd = new FormData();
    fd.append('_token', window.csrfToken);
    fd.append('token', token);

    fetch(window.userRoutes.import, {
        method: 'POST',
        body: fd,
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(res => {
        if (!res.ok) {
            return res.json().then(data => {
                // เก็บ error_type เพื่อใช้แสดง modal ที่เหมาะสม
                const error = new Error(data.error || 'เกิดข้อผิดพลาดขณะนำเข้า');
                error.errorType = data.error_type || 'general';
                error.duplicateUsers = data.duplicate_users || [];
                error.duplicateInFile = data.duplicate_in_file || [];
                throw error;
            });
        }
        return res.json();
    })
    .then(data => {
        // ปิด preview modal
        hidePreviewModal();
        // ลบ backdrop ทั้งหมด
        removeAllBackdrops();
        // reset form โดยไม่เปิด modal กลับ
        resetImportForm();
        // แสดง modal สำเร็จพร้อมข้อมูลสรุป
        showImportSuccessModal(data.message || 'นำเข้าข้อมูลเรียบร้อยแล้ว', data.imported_count || 0, data.total_count || 0);
        // reload table
        loadUsers();
    })
    .catch(err => {
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = 'ยืนยันนำเข้า';
        // ปิด preview modal
        hidePreviewModal();
        // ลบ backdrop ทั้งหมด
        removeAllBackdrops();
        // แสดง error modal ที่สวยงาม
        showImportErrorModal(err.message, err.errorType, err.duplicateUsers, err.duplicateInFile);
    });
}

/**
 * แสดง Modal แจ้ง Error ที่สวยงาม
 *
 * รองรับ 2 ประเภท:
 * - 'duplicate' — แสดงรายชื่อผู้ใช้ซ้ำกับในระบบ / ซ้ำภายในไฟล์
 * - อื่นๆ — แสดงข้อความ error ทั่วไป
 *
 * @param {string} message - ข้อความ error หลัก
 * @param {string} errorType - 'duplicate' | 'general'
 * @param {Array} duplicateUsers - รายชื่อผู้ใช้ที่ซ้ำกับข้อมูลในระบบ (DB)
 * @param {Array} duplicateInFile - รายชื่อผู้ใช้ที่ซ้ำภายในไฟล์ Excel เอง
 */
function showImportErrorModal(message, errorType, duplicateUsers, duplicateInFile) {
    const modal = document.getElementById('importErrorModal');
    const content = document.getElementById('importErrorContent');

    duplicateUsers = duplicateUsers || [];
    duplicateInFile = duplicateInFile || [];

    let contentHtml = '';

    if (errorType === 'duplicate') {
        // สร้างรายการ duplicate users
        let duplicateListHtml = '';

        if (duplicateUsers.length > 0) {
            duplicateListHtml += `
                <div class="mb-3">
                    <p class="text-sm font-medium text-red-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        ซ้ำกับข้อมูลในระบบ (${duplicateUsers.length} รายการ):
                    </p>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-3 max-h-40 overflow-y-auto">
                        <ul class="space-y-1">
                            ${duplicateUsers.map(user => {
                                // รองรับทั้งรูปแบบ object (มี row) และ string
                                const userName = typeof user === 'object' ? user.name : user;
                                const rowNum = typeof user === 'object' && user.row ? user.row : null;
                                return `
                                <li class="flex items-center gap-2 text-red-700">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    ${rowNum ? `<span class="text-red-800 font-semibold">แถวที่ ${rowNum}:</span>` : ''}
                                    <span class="font-medium">${userName}</span>
                                </li>
                            `}).join('')}
                        </ul>
                    </div>
                </div>
            `;
        }

        if (duplicateInFile.length > 0) {
            duplicateListHtml += `
                <div class="mb-3">
                    <p class="text-sm font-medium text-orange-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                        </svg>
                        ซ้ำภายในไฟล์ Excel (${duplicateInFile.length} รายการ):
                    </p>
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 max-h-40 overflow-y-auto">
                        <ul class="space-y-1">
                            ${duplicateInFile.map(user => {
                                // รองรับทั้งรูปแบบ object (มี row) และ string
                                const userName = typeof user === 'object' ? user.name : user;
                                const rowNum = typeof user === 'object' && user.row ? user.row : null;
                                return `
                                <li class="flex items-center gap-2 text-orange-700">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    ${rowNum ? `<span class="text-orange-800 font-semibold">แถวที่ ${rowNum}:</span>` : ''}
                                    <span class="font-medium">${userName}</span>
                                </li>
                            `}).join('')}
                        </ul>
                    </div>
                </div>
            `;
        }

        const totalDuplicates = duplicateUsers.length + duplicateInFile.length;

        contentHtml = `
            <div class="mb-4">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-red-100 rounded-full mb-3">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 mb-2">พบข้อมูลซ้ำ ${totalDuplicates} รายการ</h4>
                <p class="text-gray-600 mb-4">ไม่สามารถนำเข้าข้อมูลได้เนื่องจากชื่อผู้ใช้ซ้ำ</p>
                ${duplicateListHtml}
                <p class="text-sm text-gray-500 mt-3">กรุณาตรวจสอบและแก้ไขไฟล์ Excel ของคุณ แล้วลองนำเข้าใหม่อีกครั้ง</p>
            </div>
        `;
    } else {
        contentHtml = `
            <div class="mb-4">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-red-100 rounded-full mb-3">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 mb-2">เกิดข้อผิดพลาด</h4>
                <p class="text-gray-600">${message || 'เกิดข้อผิดพลาดขณะนำเข้าข้อมูล กรุณาลองใหม่อีกครั้ง'}</p>
            </div>
        `;
    }

    content.innerHTML = contentHtml;
    document.getElementById('importErrorBackdrop').classList.remove('hidden');
    modal.classList.remove('hidden');
    // ให้แน่ใจว่า modal อยู่บนสุด
    modal.style.zIndex = '10001';
}

/** ปิด Error Modal และ reset ฟอร์ม Import */
function closeImportErrorModal() {
    const modal = document.getElementById('importErrorModal');
    const backdrop = document.getElementById('importErrorBackdrop');

    if (modal) modal.classList.add('hidden');
    if (backdrop) backdrop.classList.add('hidden');

    // ลบ backdrop และคืนสถานะหน้าจอ
    removeAllBackdrops();
    resetImportForm();
}

/** ปิด Error Modal แล้วเปิด Import modal ใหม่เพื่อให้ลองอีกครั้ง */
function closeImportErrorAndRetry() {
    const modal = document.getElementById('importErrorModal');
    const backdrop = document.getElementById('importErrorBackdrop');

    if (modal) modal.classList.add('hidden');
    if (backdrop) backdrop.classList.add('hidden');

    removeAllBackdrops();
    resetImportForm();

    // เปิด import modal หลัง delay เล็กน้อย เพื่อให้ animation ปิดเสร็จก่อน
    setTimeout(() => {
        showImportModal();
    }, 100);
}

/**
 * แสดง Modal แจ้งนำเข้าสำเร็จ พร้อมข้อมูลสรุป
 *
 * @param {string} message - ข้อความสำเร็จ
 * @param {number} importedCount - จำนวนที่นำเข้าสำเร็จ
 * @param {number} totalCount - จำนวนทั้งหมดในไฟล์
 */
function showImportSuccessModal(message, importedCount, totalCount) {
    const modal = document.getElementById('importSuccessModal');
    const content = document.getElementById('importSuccessContent');

    const contentHtml = `
        <div class="mb-4">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-green-100 rounded-full mb-3">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h4 class="text-lg font-semibold text-gray-800 mb-2">นำเข้าข้อมูลสำเร็จ</h4>
            <p class="text-gray-600 mb-4">${message}</p>
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center justify-center gap-6">
                    <div class="text-center">
                        <div class="flex items-center justify-center gap-2 mb-1">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-2xl font-bold text-green-700">${importedCount}</span>
                        </div>
                        <span class="text-sm text-green-600">รายการที่นำเข้า</span>
                    </div>
                    ${totalCount > 0 ? `
                    <div class="border-l border-green-300 h-12"></div>
                    <div class="text-center">
                        <div class="flex items-center justify-center gap-2 mb-1">
                            <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-2xl font-bold text-gray-700">${totalCount}</span>
                        </div>
                        <span class="text-sm text-gray-600">รายการทั้งหมด</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;

    content.innerHTML = contentHtml;
    document.getElementById('importSuccessBackdrop').classList.remove('hidden');
    modal.classList.remove('hidden');
    modal.style.zIndex = '10001';
}

/** ปิด Success Modal และ reload หน้าเพื่อแสดงข้อมูลล่าสุด */
function closeImportSuccessModal() {
    const modal = document.getElementById('importSuccessModal');
    const backdrop = document.getElementById('importSuccessBackdrop');

    if (modal) modal.classList.add('hidden');
    if (backdrop) backdrop.classList.add('hidden');

    // ลบ backdrop และคืนสถานะหน้าจอ
    removeAllBackdrops();
    location.reload();
}

// ==========================================================================
// 7. Data Loading & Search — โหลดข้อมูลตารางผู้ใช้ + Live Search
//    ใช้ AJAX เพื่อโหลดเฉพาะ partial view (ajax=true) โดยไม่ต้อง reload ทั้งหน้า
// ==========================================================================

/**
 * โหลดข้อมูลตารางผู้ใช้ใหม่ผ่าน AJAX
 *
 * ส่งค่า search + filter ปัจจุบัน แล้วแทนที่ #userTableSection
 * หลังโหลดเสร็จจะ re-init Lucide icons และ Flowbite
 */
function loadUsers() {
    $.ajax({
        url: window.userRoutes.index,
        type: "GET",
        data: {
            search: $('input[name="search"]').val() || '',
            role_id: $('input[name="role_id"]').val() || '',
            status: $('input[name="status"]').val() || '',
            user_type: $('input[name="user_type"]').val() || '',
            ajax: true
        },
        success: function(data) {
            // Replace entire table section including pagination
            $('#userTableSection').html(data);
            // Re-initialize Lucide icons หลังจากโหลดข้อมูลใหม่ (ใช้ setTimeout เพื่อให้ DOM render เสร็จก่อน)
            setTimeout(function() {
                if (typeof window.recreateLucide === 'function') {
                    window.recreateLucide();
                }
                // Re-init Flowbite components ถ้ามี
                if (typeof initFlowbite === 'function') {
                    initFlowbite();
                }
            }, 50);
        }
    });
}

// ==========================================================================
// Live Search
// ==========================================================================

/**
 * เริ่มต้น Live Search
 *
 * ฟัง keyup บน input[name="search"] แล้ว debounce 300ms
 * ก่อนส่ง AJAX จะอ่านค่า filter ปัจจุบัน (role, status, type) ไปด้วย
 */
function initLiveSearch() {
    let timer;

    // Live search: ฟัง event keyup บน input ชื่อ "search"
    $('input[name="search"]').on('keyup', function() {
        clearTimeout(timer);
        let query = $(this).val();

        timer = setTimeout(function() {
            // อ่านค่า filter ปัจจุบันก่อนส่ง request
            const role_id = $('input[name="role_id"]').val();
            const status = $('input[name="status"]').val();
            const user_type = $('input[name="user_type"]').val();

            $.ajax({
                url: window.userRoutes.index,
                type: "GET",
                data: {
                    search: query,
                    role_id: role_id,
                    status: status,
                    user_type: user_type,
                    ajax: true // บอก Controller ว่าต้องการ partial view
                },
                success: function(data) {
                    // แทนที่ทั้ง section รวม pagination
                    $('#userTableSection').html(data);

                    // Re-initialize Lucide icons หลังจากโหลดข้อมูลใหม่ (ใช้ setTimeout เพื่อให้ DOM render เสร็จก่อน)
                    setTimeout(function() {
                        if (typeof window.recreateLucide === 'function') {
                            window.recreateLucide();
                        }
                        // Re-init Flowbite components ถ้ามี
                        if (typeof initFlowbite === 'function') {
                            initFlowbite();
                        }
                    }, 50);
                }
            });
        }, 300); // debounce 300ms เพื่อลดจำนวน request
    });
}

// ==========================================================================
// 10. DOM Ready Init — Event listeners ที่ตั้งเมื่อ DOM พร้อม
// ==========================================================================

document.addEventListener('DOMContentLoaded', function() {
    // --- ตั้งเวลาเริ่มต้น ---

    // Re-init Flowbite components (dropdown, modal ฯลฯ)
    if (typeof initFlowbite !== 'undefined') {
        initFlowbite();
    }

    // Delegated click handler สำหรับปุ่มปิด alert
    $(document).on('click', '[data-alert-close]', function() {
        $(this).closest('[data-alert]').remove();
    });

    // เริ่มต้น live search
    initLiveSearch();

    // Delegated click handler สำหรับ pagination (เพราะ content ถูก replace ด้วย AJAX)
    initPaginationHandler();

    // --- Validation: ห้ามพิมพ์ภาษาไทยในช่องรหัสผ่าน ---
    const passwordFields = ['User_password', 'edit_User_password'];
    passwordFields.forEach(function(fieldId) {
        const field = document.getElementById(fieldId);
        if (field) {
            field.addEventListener('input', function(e) {
                const thaiRegex = /[\u0E00-\u0E7F]/;
                if (thaiRegex.test(e.target.value)) {
                    e.target.setCustomValidity('รหัสผ่านต้องไม่มีภาษาไทย');
                    e.target.reportValidity();
                } else {
                    e.target.setCustomValidity('');
                }
            });

            // Clear custom validity on blur
            field.addEventListener('blur', function(e) {
                e.target.setCustomValidity('');
            });
        }
    });
});

// ==========================================================================
// 8. Pagination — AJAX pagination handler
//    เปลี่ยนหน้าโดยไม่ต้อง reload ทั้งหน้า
// ==========================================================================

/**
 * ติดตั้ง delegated click handler สำหรับลิงก์ pagination
 * ใช้ delegation เพราะลิงก์ถูกสร้างใหม่ทุกครั้งที่โหลดข้อมูล
 */
function initPaginationHandler() {
    $(document).on('click', '.pagination-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        loadUsersPage(page);
    });
}

/**
 * โหลดข้อมูลผู้ใช้ตามเลขหน้าที่ระบุ
 * ส่งค่า search + filter ปัจจุบัน + page number
 *
 * @param {number|string} page - เลขหน้าที่ต้องการ
 */
function loadUsersPage(page) {
    $.ajax({
        url: window.userRoutes.index,
        type: "GET",
        data: {
            search: $('input[name="search"]').val() || '',
            role_id: $('input[name="role_id"]').val() || '',
            status: $('input[name="status"]').val() || '',
            user_type: $('input[name="user_type"]').val() || '',
            page: page,
            ajax: true
        },
        success: function(data) {
            // Replace entire table section including pagination
            $('#userTableSection').html(data);
            // Re-initialize Lucide icons
            setTimeout(function() {
                if (typeof window.recreateLucide === 'function') {
                    window.recreateLucide();
                }
                // Re-init Flowbite components
                if (typeof initFlowbite === 'function') {
                    initFlowbite();
                }
                // อัปเดต checkbox cells ถ้าอยู่ในโหมดเลือก
                if (typeof updateBulkSelectCells === 'function') {
                    updateBulkSelectCells();
                }
                // Reset selection (แต่ไม่รีเซ็ตโหมด)
                const selectAllCheckbox = document.getElementById('selectAllUsers');
                if (selectAllCheckbox) selectAllCheckbox.checked = false;
                selectedUserIds = [];
                const selectedCountEl = document.getElementById('selectedCount');
                if (selectedCountEl) selectedCountEl.textContent = '0';
            }, 50);
        }
    });
}

/**
 * รีโหลดตารางผู้ใช้ที่หน้าปัจจุบัน
 * หาหน้าปัจจุบันจาก pagination link ที่ active หรือใช้หน้า 1
 */
function reloadUserTable() {
    // หา current page จาก pagination หรือใช้หน้า 1
    const currentPageEl = document.querySelector('.pagination-link.active, [aria-current="page"]');
    const currentPage = currentPageEl ? (currentPageEl.dataset.page || 1) : 1;
    loadUsersPage(currentPage);
}

// ==========================================================================
// 9. Bulk Delete — ลบหลายรายการพร้อมกัน
//    Flow: ปุ่ม "ลบหลายรายการ" → toggleBulkSelectMode()
//          → เลือก checkbox → updateBulkSelection()
//          → ปุ่ม "ลบที่เลือก" → showBulkDeleteModal() → confirmBulkDelete()
// ==========================================================================

/** @type {Array<{id: string, name: string}>} รายการ user ที่เลือกไว้ */
let selectedUserIds = [];

/** @type {boolean} สถานะโหมดเลือกลบหลายรายการ */
let bulkSelectMode = false;

/**
 * เปิด/ปิดโหมดเลือกลบหลายรายการ
 *
 * เปิด: แสดง checkbox หน้าแต่ละแถว + header checkbox
 * ปิด: ซ่อน checkbox ทั้งหมด + ล้างการเลือก
 */
function toggleBulkSelectMode() {
    bulkSelectMode = !bulkSelectMode;

    const btn = document.getElementById('toggleBulkSelectBtn');
    const btnText = document.getElementById('bulkSelectBtnText');
    const header = document.getElementById('bulkSelectHeader');
    const cells = document.querySelectorAll('.bulk-select-cell');
    const bulkActionBar = document.getElementById('bulkActionBar');

    if (bulkSelectMode) {
        // เปิดโหมดเลือก
        btn.classList.remove('bg-red-500', 'hover:bg-red-600');
        btn.classList.add('bg-gray-500', 'hover:bg-gray-600');
        btnText.textContent = 'ยกเลิก';

        // แสดง checkbox header และ cells
        if (header) header.classList.remove('hidden');
        cells.forEach(cell => cell.classList.remove('hidden'));

        // Reinitialize Lucide icons
        if (typeof window.reinitializeLucideIcons === 'function') {
            window.reinitializeLucideIcons();
        }
    } else {
        // ปิดโหมดเลือก
        btn.classList.remove('bg-gray-500', 'hover:bg-gray-600');
        btn.classList.add('bg-red-500', 'hover:bg-red-600');
        btnText.textContent = 'ลบหลายรายการ';

        // ซ่อน checkbox header และ cells
        if (header) header.classList.add('hidden');
        cells.forEach(cell => cell.classList.add('hidden'));

        // ล้างการเลือกทั้งหมด
        clearAllSelection();

        // ซ่อน bulk action bar
        if (bulkActionBar) bulkActionBar.classList.add('hidden');
    }
}

/** Reset โหมดเลือกกลับสู่สถานะเริ่มต้น (ใช้หลังเปลี่ยนหน้า / reload) */
function resetBulkSelectMode() {
    bulkSelectMode = false;
    const btn = document.getElementById('toggleBulkSelectBtn');
    const btnText = document.getElementById('bulkSelectBtnText');
    const header = document.getElementById('bulkSelectHeader');
    const cells = document.querySelectorAll('.bulk-select-cell');
    const bulkActionBar = document.getElementById('bulkActionBar');

    if (btn) {
        btn.classList.remove('bg-gray-500', 'hover:bg-gray-600');
        btn.classList.add('bg-red-500', 'hover:bg-red-600');
    }
    if (btnText) btnText.textContent = 'ลบหลายรายการ';
    if (header) header.classList.add('hidden');
    cells.forEach(cell => cell.classList.add('hidden'));
    if (bulkActionBar) bulkActionBar.classList.add('hidden');

    selectedUserIds = [];
}

/** อัปเดต checkbox cells หลังโหลดข้อมูลใหม่ (กรณีเปลี่ยนหน้า pagination) */
function updateBulkSelectCells() {
    if (bulkSelectMode) {
        const header = document.getElementById('bulkSelectHeader');
        const cells = document.querySelectorAll('.bulk-select-cell');

        if (header) header.classList.remove('hidden');
        cells.forEach(cell => cell.classList.remove('hidden'));
    }
}

/**
 * เลือก/ยกเลิกเลือกทั้งหมดในหน้าปัจจุบัน
 * @param {HTMLInputElement} checkbox - header "Select All" checkbox
 */
function toggleSelectAll(checkbox) {
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    userCheckboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateBulkSelection();
}

/**
 * อัปเดต state และ UI ของ Bulk Selection
 *
 * - ดึง selectedUserIds[] จาก checkbox ที่ติ๊ก
 * - อัปเดตตัวนับที่เลือก + แสดง/ซ่อน bulk action bar
 * - อัปเดตสถานะ "Select All" checkbox (checked / indeterminate / unchecked)
 */
function updateBulkSelection() {
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
    const selectAllCheckbox = document.getElementById('selectAllUsers');
    const bulkActionBar = document.getElementById('bulkActionBar');
    const selectedCountEl = document.getElementById('selectedCount');

    // อัปเดต selectedUserIds
    selectedUserIds = Array.from(checkedBoxes).map(cb => ({
        id: cb.dataset.userId,
        name: cb.dataset.userName
    }));

    // อัปเดต UI
    if (selectedCountEl) {
        selectedCountEl.textContent = selectedUserIds.length;
    }

    // แสดง/ซ่อน bulk action bar
    if (bulkActionBar) {
        if (selectedUserIds.length > 0) {
            bulkActionBar.classList.remove('hidden');
        } else {
            bulkActionBar.classList.add('hidden');
        }
    }

    // อัปเดต select all checkbox state
    if (selectAllCheckbox) {
        if (checkedBoxes.length === 0) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;
        } else if (checkedBoxes.length === userCheckboxes.length) {
            selectAllCheckbox.checked = true;
            selectAllCheckbox.indeterminate = false;
        } else {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = true;
        }
    }
}

/** ยกเลิกเลือกทั้งหมด และซ่อน bulk action bar */
function clearAllSelection() {
    const selectAllCheckbox = document.getElementById('selectAllUsers');
    const userCheckboxes = document.querySelectorAll('.user-checkbox');

    if (selectAllCheckbox) {
        selectAllCheckbox.checked = false;
        selectAllCheckbox.indeterminate = false;
    }

    userCheckboxes.forEach(cb => {
        cb.checked = false;
    });

    selectedUserIds = [];

    const bulkActionBar = document.getElementById('bulkActionBar');
    if (bulkActionBar) {
        bulkActionBar.classList.add('hidden');
    }

    const selectedCountEl = document.getElementById('selectedCount');
    if (selectedCountEl) {
        selectedCountEl.textContent = '0';
    }
}

/**
 * แสดง Modal ยืนยันการลบหลายรายการ
 * แสดงจำนวน + รายชื่อ user ที่เลือกไว้
 */
function showBulkDeleteModal() {
    if (selectedUserIds.length === 0) return;

    const modal = document.getElementById('bulkDeleteModal');
    const backdrop = document.getElementById('bulkDeleteBackdrop');
    const countEl = document.getElementById('bulkDeleteCount');
    const listEl = document.getElementById('bulkDeleteUserList');

    // อัปเดตจำนวน
    if (countEl) {
        countEl.textContent = selectedUserIds.length;
    }

    // แสดงรายชื่อ user ที่จะลบ
    if (listEl) {
        listEl.innerHTML = selectedUserIds.map((user, index) => `
            <div class="py-1 ${index > 0 ? 'border-t border-red-100' : ''}">
                <span class="text-gray-500">${index + 1}.</span> ${user.name}
            </div>
        `).join('');
    }

    // แสดง modal
    if (backdrop) backdrop.classList.remove('hidden');
    if (modal) modal.classList.remove('hidden');
}

/** ปิด Modal ลบหลายรายการ */
function closeBulkDeleteModal() {
    const modal = document.getElementById('bulkDeleteModal');
    const backdrop = document.getElementById('bulkDeleteBackdrop');

    if (modal) modal.classList.add('hidden');
    if (backdrop) backdrop.classList.add('hidden');
}

/**
 * ยืนยันและดำเนินการลบหลายรายการ
 *
 * Route: POST /users/bulk-destroy
 * ส่ง user_ids[] ไป backend
 * สำเร็จ → แสดง toast + reset mode + reload หน้า
 */
function confirmBulkDelete() {
    if (selectedUserIds.length === 0) {
        closeBulkDeleteModal();
        return;
    }

    const btn = document.getElementById('confirmBulkDeleteBtn');
    const originalText = btn.innerHTML;

    // แสดง loading state
    btn.disabled = true;
    btn.innerHTML = `
        <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        กำลังดำเนินการ...
    `;

    // ส่ง request ลบ
    $.ajax({
        url: window.userRoutes.bulkDestroy,
        type: 'POST',
        data: {
            _token: window.csrfToken,
            user_ids: selectedUserIds.map(u => u.id)
        },
        success: function(response) {
            closeBulkDeleteModal();

            // สร้างข้อความตามผลลัพธ์
            let message = response.message;
            let alertType = 'success';

            // ถ้ามีทั้งลบและซ่อน
            if (response.hidden_count > 0 && response.deleted_count > 0) {
                alertType = 'warning';
            } else if (response.hidden_count > 0) {
                alertType = 'warning';
            }

            // แสดง toast
            showToast(message, alertType);

            // ปิดโหมดเลือกและรีโหลดตาราง
            if (typeof resetBulkSelectMode === 'function') {
                resetBulkSelectMode();
            }
            // รีเฟรชหน้าเพื่อแสดงข้อมูลที่อัพเดตแล้ว
            setTimeout(() => {
                location.reload();
            }, 1500);
        },
        error: function(xhr) {
            // แสดง error alert
            const alertHtml = `
                <div class="bg-white border-l-4 border-red-500 rounded-lg p-4 flex items-start justify-between gap-3" role="alert" data-alert style="box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-red-800">เกิดข้อผิดพลาด!</p>
                            <p class="text-sm text-red-700">${xhr.responseJSON?.message || 'ไม่สามารถลบผู้ใช้ได้'}</p>
                        </div>
                    </div>
                    <button type="button" class="text-red-500 hover:text-red-700" onclick="this.closest('[data-alert]').remove()" aria-label="ปิดการแจ้งเตือน">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            `;
            showAlert(alertHtml);
        },
        complete: function() {
            // คืน button state
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
}

// ==========================================================================
// Clear Create User Form
// ==========================================================================

/**
 * ล้างฟอร์มเพิ่มผู้ใช้ใหม่เมื่อเปิด modal
 * ป้องกันข้อมูลค้างจากครั้งก่อนติดค้างอยู่
 */
function clearCreateUserForm() {
    const form = document.querySelector('#createUserModal form');
    if (form) {
        form.reset();
    }
}

// เมื่อ DOM พร้อม — ดัก class change ของ createUserModal เพื่อ reset ฟอร์มอัตโนมัติ
// (เพราะ Flowbite ใช้ class hidden/shown แทน custom event)
document.addEventListener('DOMContentLoaded', function() {
    const createUserModal = document.getElementById('createUserModal');
    if (createUserModal) {
        // ฟัง event เมื่อ modal เปิด
        createUserModal.addEventListener('show.modal', clearCreateUserForm);
        // ใน Flowbite อาจใช้ custom event หรือ classList change
        // ดังนั้นเราจะ observer class change ด้วย
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === 'class') {
                    // ถ้า modal ไม่มี class 'hidden' แสดงว่า modal กำลังเปิด
                    if (!createUserModal.classList.contains('hidden')) {
                        clearCreateUserForm();
                    }
                }
            });
        });

        observer.observe(createUserModal, {
            attributes: true,
            attributeFilter: ['class']
        });
    }
});
