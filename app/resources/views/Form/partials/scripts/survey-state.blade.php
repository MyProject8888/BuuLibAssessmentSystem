{{--
/**
 * ===========================================================================================
 * ไฟล์: survey-state.blade.php
 * ===========================================================================================
 * คืออะไร: ไฟล์หลักที่จัดการ "สถานะ" ของเครื่องมือสร้างแบบสอบถาม
 * 
 * ทำไมต้องมี: เป็นศูนย์กลางของข้อมูลแบบสอบถาม เก็บทุกหน้า ทุกคำถาม ทุกการตั้งค่า
 *              เหมือน "สมอง" ของระบบที่รู้ว่าแบบสอบถามมีอะไรบ้างตอนนี้
 * 
 * มาจากไหน: ถูกเรียกใช้ใน Create-survey.blade.php และ Form.blade.php
 *            เพื่อให้ผู้ใช้สร้าง/แก้ไขแบบสอบถามได้
 * 
 * โครงสร้างหลัก:
 *    1. Mobile Sidebar Toggle - ควบคุมแถบเครื่องมือบนมือถือ
 *    2. State Management - จัดการข้อมูลแบบสอบถาม (หน้า, คำถาม)
 *    3. Server Hydration - โหลดข้อมูลจาก server เมื่อแก้ไขแบบสอบถามเดิม
 *    4. DOM Elements - อ้างอิง element ต่างๆ บนหน้าเว็บ
 *    5. Pages UI - ระบบจัดการหลายหน้า
 *    6. Properties Panel References - อ้างอิงแผงคุณสมบัติ
 */
--}}
<script>
    // เริ่มต้น Lucide Icons (ใช้แสดงไอคอนสวยๆ ในระบบ)
    if (typeof window.recreateLucide === 'function') window.recreateLucide();

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    function formatMultiline(text) {
        return escapeHtml(text).replace(/\r\n|\r|\n/g, '<br>');
    }

    window.__surveyDirty = false;
    window.__builderInitialized = false;
    window.markSurveyDirty = function() {
        if (window.__builderInitialized) window.__surveyDirty = true;
    };
    window.resetSurveyDirty = function() {
        window.__surveyDirty = false;
    };

    window.addEventListener('beforeunload', (e) => {
        if (!window.__surveyDirty) return;
        e.preventDefault();
        e.returnValue = '';
        return '';
    });

    /**
     * ===========================================================================================
     * ส่วนที่ 1: ควบคุมแถบเครื่องมือบนมือถือ (Mobile Sidebar Toggle)
     * ===========================================================================================
     * คืออะไร: ระบบเปิด/ปิดแถบเครื่องมือซ้าย-ขวาบนหน้าจอมือถือ
     * 
     * ทำไมต้องมี: บนมือถือหน้าจอเล็ก ต้องซ่อนแถบเครื่องมือเพื่อให้มีพื้นที่ทำงาน
     *              แล้วแสดงเฉพาะเมื่อผู้ใช้กดปุ่ม
     * 
     * ทำงานอย่างไร:
     *    - มี Sidebar 2 อัน: toolboxSidebar (ซ้าย-เพิ่มคำถาม) และ propertiesSidebar (ขวา-ตั้งค่า)
     *    - มีปุ่ม Toggle และปุ่ม FAB (ปุ่มลอย) สำหรับเปิด/ปิด
     *    - เมื่อเปิดอันหนึ่ง จะปิดอีกอันโดยอัตโนมัติ (บนมือถือ)
     *    - กดที่อื่นจะปิดทั้งหมด
     */
    (function() {
        // อ้างอิง DOM Elements สำหรับ Sidebar
        const toolboxSidebar = document.getElementById('toolboxSidebar');      // แถบเครื่องมือซ้าย (เพิ่มคำถาม)
        const propertiesSidebar = document.getElementById('propertiesSidebar'); // แถบคุณสมบัติขวา (ตั้งค่าคำถาม)
        const toggleToolboxBtn = document.getElementById('toggleToolboxBtn');   // ปุ่มเปิด/ปิดแถบซ้าย
        const togglePropertiesBtn = document.getElementById('togglePropertiesBtn'); // ปุ่มเปิด/ปิดแถบขวา
        const fabToolbox = document.getElementById('fabToolbox');       // ปุ่มลอย (FAB) แถบซ้าย
        const fabProperties = document.getElementById('fabProperties'); // ปุ่มลอย (FAB) แถบขวา
        const headerEl = document.querySelector('header');
        const toolbarEl = document.getElementById('builderToolbar');
        const dropZone = document.getElementById('dropZone');

        function updateSidebarOffsets() {
            const headerH = headerEl ? headerEl.offsetHeight : 0;
            const toolbarH = toolbarEl ? toolbarEl.offsetHeight : 0;
            const topPx = headerH + toolbarH; // คำนวณ offset ด้านบนรวม 2 แถบเพื่อไม่ให้ Sidebar ทับหัวหน้า
            if (window.innerWidth < 1024) {
                if (toolboxSidebar) {
                    toolboxSidebar.style.top = topPx + 'px';
                    toolboxSidebar.style.height = `calc(100vh - ${topPx}px)`;
                }
                if (propertiesSidebar) {
                    propertiesSidebar.style.top = topPx + 'px';
                    propertiesSidebar.style.height = `calc(100vh - ${topPx}px)`;
                }
            } else {
                if (toolboxSidebar) {
                    toolboxSidebar.style.top = '';
                    toolboxSidebar.style.height = '';
                }
                if (propertiesSidebar) {
                    propertiesSidebar.style.top = '';
                    propertiesSidebar.style.height = '';
                }
            }
        }

        /**
         * เปิดแถบเครื่องมือซ้าย (Toolbox)
         * - แสดงแถบซ้าย
         * - ปิดแถบขวาบนมือถือ (เพราะพื้นที่จำกัด)
         */
        function openToolbox() {
            if (toolboxSidebar) {
                toolboxSidebar.classList.remove('hidden');
                toolboxSidebar.classList.add('flex');
            }
            // Close properties if open
            if (propertiesSidebar && window.innerWidth < 1024) {
                propertiesSidebar.classList.add('hidden');
                propertiesSidebar.classList.remove('flex');
            }
            updateSidebarOffsets();
        }

        /**
         * เปิดแถบคุณสมบัติขวา (Properties)
         * - แสดงแถบขวา
         * - ปิดแถบซ้ายบนมือถือ (เพราะพื้นที่จำกัด)
         */
        function openProperties() {
            if (propertiesSidebar) {
                propertiesSidebar.classList.remove('hidden');
                propertiesSidebar.classList.add('flex');
            }
            // Close toolbox if open
            if (toolboxSidebar && window.innerWidth < 1024) {
                toolboxSidebar.classList.add('hidden');
                toolboxSidebar.classList.remove('flex');
            }
            updateSidebarOffsets();
        }

        // ปุ่ม Toggle แถบซ้าย - กดเปิด/ปิดสลับกัน
        if (toggleToolboxBtn) {
            toggleToolboxBtn.addEventListener('click', () => {
                if (toolboxSidebar?.classList.contains('hidden')) {
                    openToolbox();
                } else {
                    toolboxSidebar.classList.add('hidden');
                    toolboxSidebar.classList.remove('flex');
                }
            });
        }

        // ปุ่ม Toggle แถบขวา - กดเปิด/ปิดสลับกัน
        if (togglePropertiesBtn) {
            togglePropertiesBtn.addEventListener('click', () => {
                if (propertiesSidebar?.classList.contains('hidden') || (window.innerWidth < 1024 && propertiesSidebar?.classList.contains('hidden'))) {
                    openProperties();
                } else {
                    propertiesSidebar.classList.add('hidden');
                    propertiesSidebar.classList.remove('flex');
                }
            });
        }

        // ปุ่ม FAB (ปุ่มลอย) สำหรับเปิดแถบซ้ายบนมือถือ
        if (fabToolbox) {
            fabToolbox.addEventListener('click', openToolbox);
        }

        // ปุ่ม FAB (ปุ่มลอย) สำหรับเปิดแถบขวาบนมือถือ
        if (fabProperties) {
            fabProperties.addEventListener('click', openProperties);
        }

        /**
         * แสดง/ซ่อนปุ่ม FAB Properties ตามการเลือกคำถาม
         * - ถ้าเลือกคำถามอยู่ แสดงปุ่ม FAB เพื่อให้เปิดแผงคุณสมบัติได้
         * - ถ้าไม่ได้เลือก ซ่อนปุ่มไป
         */
        window.updateFabPropertiesVisibility = function(hasSelection) {
            if (fabProperties && window.innerWidth < 1024) {
                if (hasSelection) {
                    fabProperties.classList.remove('hidden');
                } else {
                    fabProperties.classList.add('hidden');
                }
            }
        };

        document.addEventListener('click', (e) => {
            // ถ้าหน้าจอใหญ่กว่า 1024px (desktop) ไม่ต้องทำอะไร
            if (window.innerWidth >= 1024) return;
            
            // ตรวจสอบว่ากดที่ element ไหน
            const clickedToolbox = toolboxSidebar?.contains(e.target);
            const clickedProperties = propertiesSidebar?.contains(e.target);
            const clickedToolboxBtn = toggleToolboxBtn?.contains(e.target);
            const clickedPropertiesBtn = togglePropertiesBtn?.contains(e.target);
            const clickedFabToolbox = fabToolbox?.contains(e.target);
            const clickedFabProperties = fabProperties?.contains(e.target);
            const clickedCanvas = dropZone?.contains(e.target);

            // ถ้าไม่ได้กดใน Toolbox หรือปุ่มเปิด Toolbox ให้ปิดแถบซ้าย
            if (!clickedToolbox && !clickedToolboxBtn && !clickedFabToolbox && !clickedCanvas && toolboxSidebar && !toolboxSidebar.classList.contains('hidden')) {
                toolboxSidebar.classList.add('hidden');
                toolboxSidebar.classList.remove('flex');
            }
            // ถ้าไม่ได้กดใน Properties หรือปุ่มเปิด Properties ให้ปิดแถบขวา
            if (!clickedProperties && !clickedPropertiesBtn && !clickedFabProperties && !clickedCanvas && propertiesSidebar && !propertiesSidebar.classList.contains('hidden') && window.innerWidth < 1024) {
                propertiesSidebar.classList.add('hidden');
                propertiesSidebar.classList.remove('flex');
            }
        });
        window.addEventListener('resize', updateSidebarOffsets);
        updateSidebarOffsets();
    })();  // IIFE - ทำงานทันทีเมื่อโหลด และไม่เปิดเผยตัวแปรภายในสู่ภายนอก

    /**
     * ===========================================================================================
     * ส่วนที่ 2: State Management - จัดการสถานะข้อมูลแบบสอบถาม
     * ===========================================================================================
     * คืออะไร: เก็บข้อมูลหลักของแบบสอบถาม (หน้า, คำถาม, ตัวเลือก)
     * 
     * ทำไมต้องมี: เป็นแหล่งข้อมูลกลาง (Single Source of Truth) ที่ทุกส่วนของระบบ
     *              อ้างอิงและแก้ไข เมื่อข้อมูลเปลี่ยน หน้าจอก็จะอัพเดตตาม
     * 
     * โครงสร้าง state:
     *    state.pages = [
     *      { id: 'p_xxx', title: 'หน้าที่ 1', elements: [{คำถาม1}, {คำถาม2}, ...] },
     *      { id: 'p_yyy', title: 'หน้าที่ 2', elements: [{คำถาม3}, ...] }
     *    ]
     *    state.elements = ชี้ไปที่ elements ของหน้าปัจจุบัน (เพื่อความเข้ากันได้กับโค้ดเดิม)
     */
    const state = {
        pages: []  // เก็บหน้าทั้งหมดของแบบสอบถาม
    };
    let currentPageIndex = 0;  // index หน้าปัจจุบันที่กำลังแก้ไข (เริ่มจาก 0)
    let selectedId = null;      // id ของคำถามที่เลือกอยู่ (null = ไม่ได้เลือก)

    /**
     * สร้างหน้าใหม่
     * @param title - ชื่อหน้า เช่น "หน้าที่ 1"
     * @returns object หน้าใหม่พร้อม id, title, elements ว่างๆ
     */
    function createPage(title = 'หน้าที่ใหม่') {
        return {
            id: 'p_' + Math.random().toString(36).substr(2, 9),  // สร้าง id แบบสุ่ม
            title,
            elements: []  // คำถามในหน้านี้ (เริ่มต้นว่างๆ)
        };
    }
    
    // สร้างหน้าแรกและเพิ่มเข้า state
    const firstPage = createPage('หน้าที่ 1');
    state.pages.push(firstPage);
    // เก็บ reference ไปที่ elements ของหน้าปัจจุบัน (เพื่อให้โค้ดเดิมยังใช้ได้)
    state.elements = state.pages[0].elements;

    /**
     * ===========================================================================================
     * ส่วนที่ 3: Server Hydration - โหลดข้อมูลจาก Server
     * ===========================================================================================
     * คืออะไร: นำข้อมูลแบบสอบถามที่มีอยู่แล้วจาก server มาใส่ใน state
     * 
     * ทำไมต้องมี: เมื่อผู้ใช้เปิดแก้ไขแบบสอบถามเดิม ต้องโหลดข้อมูลเก่ามาแสดง
     *              ไม่ใช่เริ่มจากหน้าว่างๆ
     * 
     * มาจากไหน: ข้อมูล $survey ถูกส่งมาจาก Controller ผ่าน Blade template
     *            แปลงเป็น JSON แล้วนำมาใส่ใน JavaScript
     * 
     * ทำงานอย่างไร:
     *    1. ดึง JSON จาก server (serverSurvey)
     *    2. วนลูปสร้างหน้าและคำถามตามข้อมูล
     *    3. ใส่ค่าในช่อง title, description, วันที่ ฯลฯ
     *    4. เรียก render() แสดงผล
     */
    try {
        // ดึงข้อมูลแบบสอบถามจาก server (ถ้ามี)
        const serverSurvey = {!! isset($survey) ? json_encode($survey, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};
        
        if (serverSurvey) {
            state.pages = [];  // ล้างหน้าเดิมออก
            
            // กรณีที่ 1: มีหลายหน้า (serverSurvey.pages)
            if (serverSurvey.pages && Array.isArray(serverSurvey.pages) && serverSurvey.pages.length) {
                serverSurvey.pages.forEach((p, idx) => {
                    const pageTitle = p.name || p.title || ('หน้าที่ ' + (idx + 1));
                    const page = createPage(pageTitle);
                    // สร้างสำเนาคำถามแต่ละตัว พร้อมสร้าง id ถ้าไม่มี
                    page.elements = (p.elements || []).map(el => {
                        const copy = JSON.parse(JSON.stringify(el || {}));
                        if (!copy.id) copy.id = 'q_' + Math.random().toString(36).substr(2, 9);
                        return copy;
                    });
                    state.pages.push(page);
                });
            } 
            // กรณีที่ 2: มีแค่หน้าเดียว (serverSurvey.elements) - รูปแบบเก่า
            else if (serverSurvey.elements && Array.isArray(serverSurvey.elements)) {
                const page = createPage(serverSurvey.title || 'หน้าที่ 1');
                page.elements = serverSurvey.elements.map(el => {
                    const copy = JSON.parse(JSON.stringify(el || {}));
                    if (!copy.id) copy.id = 'q_' + Math.random().toString(36).substr(2, 9);
                    return copy;
                });
                state.pages = [page];
            }

            // ตั้งค่า state.elements ให้ชี้ไปที่หน้าแรก
            state.elements = state.pages[0] ? state.pages[0].elements : [];

            // ใส่ค่า title และ description ในช่อง input (ถ้ามี)
            const titleInput = document.getElementById('surveyTitle');
            const descInput = document.getElementById('surveyDesc');
            if (titleInput && serverSurvey.title) titleInput.value = serverSurvey.title;
            if (descInput && serverSurvey.description) descInput.value = serverSurvey.description;

            // ใส่ค่าวันที่เริ่ม-สิ้นสุดในช่อง input (ถ้ามี)
            try {
                const startInput = document.getElementById('surveyStartDate');
                const endInput = document.getElementById('surveyEndDate');
                if (startInput && serverSurvey.startDate) startInput.value = new Date(serverSurvey.startDate).toISOString().slice(0, 16);
                if (endInput && serverSurvey.endDate) endInput.value = new Date(serverSurvey.endDate).toISOString().slice(0, 16);
            } catch (e) {}

            /**
             * โหลดการตั้งค่าเพิ่มเติมจาก formModel
             * - Limit: จำนวนการตอบสูงสุด
             * - Dates: วันที่เริ่ม/สิ้นสุด
             * - Hidden/Status: สถานะแบบสอบถาม
             * - Roles: บทบาทที่ตอบได้
             */
            try {
                // ดึงข้อมูล Form Model จาก server
                const fm = {!! isset($formModel) ? json_encode($formModel, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};
                if (fm) {
                    // ใส่ค่าจำนวนการตอบสูงสุด (Limit)
                    const limitEl = document.getElementById('surveyLimit');
                    if (limitEl && typeof fm.Form_limit !== 'undefined' && fm.Form_limit !== null) {
                        limitEl.value = parseInt(fm.Form_limit, 10) || 0;
                    }

                    // ใส่ค่าวันที่จาก Form Model (สำคัญกว่าค่าจาก survey JSON)
                    const startEl = document.getElementById('surveyStartDate');
                    const endEl = document.getElementById('surveyEndDate');
                    if (startEl && fm.Form_start_date) {
                        try { startEl.value = new Date(fm.Form_start_date).toISOString().slice(0,16); } catch (e) {}
                    }
                    if (endEl && fm.Form_end_date) {
                        try { endEl.value = new Date(fm.Form_end_date).toISOString().slice(0,16); } catch (e) {}
                    }

                    // ใส่สถานะ Hidden/Draft (checkbox)
                    const hiddenEl = document.getElementById('surveyHidden');
                    if (hiddenEl && typeof fm.Form_status !== 'undefined') {
                        // ถ้าสถานะไม่ใช่ active (1) ถือว่าเป็น draft/hidden
                        hiddenEl.checked = (parseInt(fm.Form_status,10) !== 1);
                    }

                    // ใส่บทบาทที่ตอบได้ (Roles dropdown)
                    const roleEl = document.getElementById('surveyRole');
                    if (roleEl && fm.roles && Array.isArray(fm.roles) && fm.roles.length) {
                        // เลือกบทบาทแรกที่กำหนดไว้
                        const rid = fm.roles[0].Role_id || fm.roles[0].id || null;
                        if (rid) {
                            roleEl.value = rid;
                        }
                    }
                }
            } catch (e) {}

            /**
             * รอจนกว่า render() จะพร้อมแล้วเรียก render UI
             * - ใช้ setTimeout loop รอจนกว่า render function จะโหลดเสร็จ
             * - เพราะ script นี้อาจโหลดก่อน element-operations.blade.php
             */
            const ensureRenderThen = (cb, attempts = 0) => {
                if (typeof render === 'function') {
                    try { cb(); } catch (e) { console.warn('Error while running hydrated render:', e); }
                    return;
                }
                if (attempts > 50) {
                    console.warn('render() not available after waiting; skipping hydrated render.');
                    return;
                }
                setTimeout(() => ensureRenderThen(cb, attempts + 1), 50); // รอทีละ 50ms เพื่อให้สคริปต์ render โหลดครบ (สูงสุด ~2.5s)
            };
            ensureRenderThen(() => {
                try { renderPagesBar(); } catch (e) {}
                try { render(); } catch (e) {}
            });
        }
    } catch (e) {
        // ถ้าโหลดไม่สำเร็จ แสดงหน้าว่างๆ แทน (ไม่หยุดการทำงาน)
        console.warn('Failed to hydrate server survey:', e);
    }
    
    // Debug: แสดงข้อมูล server survey ใน console เพื่อตรวจสอบปัญหา
    try {
        const _dbg = {!! isset($survey) ? json_encode($survey, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};
        if (_dbg) console.debug('Server survey payload (hydration):', _dbg);
        // เตือนถ้าไม่มี elements ในหน้า (อาจมีปัญหากับ Form_json)
        if (_dbg && (!_dbg.pages || (_dbg.pages && _dbg.pages.length && _dbg.pages.every(p => !p.elements || p.elements.length === 0)) ) ) {
            console.warn('Server survey has no elements in pages; check Form_json structure.');
        }
    } catch (ee) {}

    /**
     * ===========================================================================================
     * ส่วนที่ 4: DOM Elements References - อ้างอิง element บนหน้าเว็บ
     * ===========================================================================================
     * คืออะไร: เก็บ reference ไปยัง element ต่างๆ ที่จะใช้บ่อยๆ
     * 
     * ทำไมต้องมี: แทนที่จะเรียก getElementById ทุกครั้ง ให้ดึงมาเก็บไว้ครั้งเดียว
     *              ประหยัดเวลาและทำให้โค้ดสะอาดขึ้น
     */
    const dropZone = document.getElementById('dropZone');           // พื้นที่วางคำถาม (canvas กลาง)
    const emptyState = document.getElementById('emptyState');       // ข้อความแสดงเมื่อยังไม่มีคำถาม
    const propertiesPanel = document.getElementById('propertiesPanel'); // แผงคุณสมบัติ (ขวา)
    const noSelection = document.getElementById('noSelection');     // ข้อความ "ยังไม่ได้เลือกคำถาม"
    const addQuestionBtn = document.getElementById('addQuestionBtn'); // ปุ่มเพิ่มคำถาม
    const addTextBlockBtn = document.getElementById('addTextBlockBtn');
    const addPageBtn = document.getElementById('addPageBtn');       // ปุ่มเพิ่มหน้า
    const nextBtn = document.getElementById('nextBtn');             // ปุ่มถัดไป
    const zoomInBtn = document.getElementById('zoomInBtn');         // ปุ่มซูมเข้า
    const zoomOutBtn = document.getElementById('zoomOutBtn');       // ปุ่มซูมออก
    const fitScreenBtn = document.getElementById('fitScreenBtn');   // ปุ่มพอดีหน้าจอ
    const surveyTitle = document.getElementById('surveyTitle');
    const surveyDesc = document.getElementById('surveyDesc');
    const builderBackBtn = document.getElementById('builderBackBtn');
    const leaveConfirmModal = document.getElementById('leaveConfirmModal');
    const leaveConfirmCloseBtn = document.getElementById('leaveConfirmCloseBtn');
    const leaveConfirmCancelBtn = document.getElementById('leaveConfirmCancelBtn');
    const leaveConfirmLeaveBtn = document.getElementById('leaveConfirmLeaveBtn');

    /**
     * ===========================================================================================
     * ส่วนที่ 5: Button Event Handlers - จัดการเหตุการณ์ปุ่มต่างๆ
     * ===========================================================================================
     */

    let pendingLeaveHref = '';

    const openLeaveConfirm = (href) => {
        pendingLeaveHref = href || '';
        if (!leaveConfirmModal) return;
        leaveConfirmModal.classList.remove('hidden');
        leaveConfirmModal.classList.add('flex');
        if (typeof window.recreateLucide === 'function') window.recreateLucide();
    };

    const closeLeaveConfirm = () => {
        pendingLeaveHref = '';
        if (!leaveConfirmModal) return;
        leaveConfirmModal.classList.add('hidden');
        leaveConfirmModal.classList.remove('flex');
    };

    const proceedLeave = () => {
        const href = pendingLeaveHref;
        if (!href) {
            closeLeaveConfirm();
            return;
        }
        window.__surveyDirty = false;
        closeLeaveConfirm();
        window.location.href = href;
    };

    if (leaveConfirmModal) {
        leaveConfirmModal.addEventListener('click', (ev) => {
            if (ev.target === leaveConfirmModal) closeLeaveConfirm();
        });
    }
    if (leaveConfirmCloseBtn) leaveConfirmCloseBtn.addEventListener('click', closeLeaveConfirm);
    if (leaveConfirmCancelBtn) leaveConfirmCancelBtn.addEventListener('click', closeLeaveConfirm);
    if (leaveConfirmLeaveBtn) leaveConfirmLeaveBtn.addEventListener('click', proceedLeave);
    window.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape') closeLeaveConfirm();
    });

    if (builderBackBtn) {
        builderBackBtn.addEventListener('click', (ev) => {
            if (ev) ev.preventDefault();
            const href = builderBackBtn.getAttribute('href') || builderBackBtn.dataset.href || '';
            if (!href) return;
            if (!window.__surveyDirty) {
                window.location.href = href;
                return;
            }
            openLeaveConfirm(href);
        });
    }

    const markDirtyFromInput = () => {
        if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
    };
    if (surveyTitle) surveyTitle.addEventListener('input', markDirtyFromInput);
    if (surveyDesc) surveyDesc.addEventListener('input', markDirtyFromInput);

    window.addEventListener('load', () => {
        window.__builderInitialized = true;
        if (typeof window.resetSurveyDirty === 'function') window.resetSurveyDirty();
    });
    
    // ปุ่มเพิ่มคำถาม - เพิ่ม heading ใหม่แล้ว scroll ไปที่คำถามนั้น
    if (addQuestionBtn) {
        addQuestionBtn.addEventListener('click', () => {
            addElement('heading');
            setTimeout(() => {
                dropZone.lastElementChild.scrollIntoView({
                    behavior: 'smooth'
                });
            }, 100);
        });
    }

    if (addTextBlockBtn) {
        addTextBlockBtn.addEventListener('click', () => {
            addElement('textblock');
            setTimeout(() => {
                dropZone.lastElementChild.scrollIntoView({
                    behavior: 'smooth'
                });
            }, 100);
        });
    }

    // ปุ่มเพิ่มหน้า - สร้างหน้าใหม่และสลับไปหน้านั้น
    if (addPageBtn) {
        addPageBtn.addEventListener('click', () => {
            const newPage = createPage('หน้าที่ ' + (state.pages.length + 1));
            state.pages.push(newPage);
            if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
            currentPageIndex = state.pages.length - 1;  // สลับไปหน้าใหม่
            state.elements = state.pages[currentPageIndex].elements;
            renderPagesBar();  // อัพเดตแถบหน้า
            render();          // อัพเดต canvas
            // ยกเลิกการเลือกคำถาม
            selectedId = null;
            propertiesPanel.classList.add('hidden');
            noSelection.classList.remove('hidden');
        });
    }

    // ปุ่มถัดไป - ยังไม่เปิดใช้งาน (placeholder)
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            alert('ไปที่ขั้นตอนถัดไป (ยังไม่เปิดใช้งาน)');
        });
    }

    /**
     * ===========================================================================================
     * ส่วนที่ 6: Zoom Logic - ระบบซูมเข้า/ออก Canvas
     * ===========================================================================================
     * คืออะไร: ให้ผู้ใช้ปรับขนาดการแสดงผล canvas ได้
     * 
     * ทำไมต้องมี: บางครั้งผู้ใช้อาจต้องการมองภาพรวมทั้งหน้า
     *              หรือต้องการซูมเข้าดูรายละเอียด
     * 
     * ค่าซูม:
     *    - ปกติ: 1 (100%)
     *    - ซูมเข้าสูงสุด: 1.5 (150%)
     *    - ซูมออกต่ำสุด: 0.5 (50%)
     *    - เพิ่ม/ลดครั้งละ: 0.1 (10%)
     */
    let currentZoom = 1;  // ค่าซูมปัจจุบัน (เริ่มที่ 100%)

    function updateZoom() {
        dropZone.style.transform = `scale(${currentZoom})`;
        dropZone.style.transformOrigin = 'top center';  // ซูมจากจุดบนกลาง
    }

    // ปุ่มซูมเข้า (+)
    if (zoomInBtn) {
        zoomInBtn.addEventListener('click', () => {
            if (currentZoom < 1.5) {  // ไม่เกิน 150%
                currentZoom += 0.1;
                updateZoom();
            }
        });
    }

    // ปุ่มซูมออก (-)
    if (zoomOutBtn) {
        zoomOutBtn.addEventListener('click', () => {
            if (currentZoom > 0.5) {  // ไม่ต่ำกว่า 50%
                currentZoom -= 0.1;
                updateZoom();
            }
        });
    }

    // ปุ่มพอดีหน้าจอ - รีเซ็ตกลับเป็น 100%
    if (fitScreenBtn) {
        fitScreenBtn.addEventListener('click', () => {
            currentZoom = 1;
            updateZoom();
        });
    }

    /**
     * ===========================================================================================
     * ส่วนที่ 7: Duplicate Element - ทำสำเนาคำถาม
     * ===========================================================================================
     * คืออะไร: สร้างสำเนาของคำถามที่เลือก พร้อม id ใหม่
     * 
     * ทำไมต้องมี: ผู้ใช้มักต้องการสร้างคำถามคล้ายๆ กัน
     *              การ copy เร็วกว่าสร้างใหม่ทั้งหมด
     */
    // function duplicateElement(id, e) {
    //     if (e) e.stopPropagation();  // หยุดไม่ให้ event ลุกลาม
    //     const el = state.elements.find(e => e.id === id);
    //     if (!el) return;

    //     // สร้างสำเนาลึก (deep copy) และกำหนด id ใหม่
    //     const newEl = JSON.parse(JSON.stringify(el));
    //     newEl.id = uid();
    //     newEl.label += ' (Copy)';  // เพิ่มคำว่า (Copy) ที่ชื่อ

    //     // แทรกหลังคำถามต้นฉบับ
    //     const idx = state.elements.findIndex(e => e.id === id);
    //     state.elements.splice(idx + 1, 0, newEl);

    //     render();
    //     selectElement(newEl.id);  // เลือกคำถามใหม่ที่สร้าง
    // }

    /**
     * ===========================================================================================
     * ส่วนที่ 8: Pages UI - ระบบจัดการหลายหน้า
     * ===========================================================================================
     * คืออะไร: แถบด้านบนที่แสดงหน้าทั้งหมดของแบบสอบถาม
     * 
     * ทำไมต้องมี: แบบสอบถามอาจมีหลายหน้า ต้องให้ผู้ใช้สลับหน้าได้
     *              และลบหน้าที่ไม่ต้องการได้
     * 
     * ทำงานอย่างไร:
     *    - สร้างปุ่มสำหรับแต่ละหน้า
     *    - ปุ่มหน้าปัจจุบันมีสีน้ำเงิน หน้าอื่นสีขาว
     *    - มีปุ่ม X สำหรับลบแต่ละหน้า
     *    - ถ้าเหลือหน้าเดียว ลบจะล้างเนื้อหาแทน
     */
    const pagesBar = document.getElementById('pagesBar');  // แถบแสดงหน้า

    function renderPagesBar() {
        if (!pagesBar) return;
        pagesBar.innerHTML = '';  // ล้างเนื้อหาเดิม
        
        state.pages.forEach((p, idx) => {
            const wrap = document.createElement('div');
            wrap.className = 'flex items-center gap-2';

            // ปุ่มเลือกหน้า
            const btn = document.createElement('button');
            btn.type = 'button';
            // สีน้ำเงินถ้าเป็นหน้าปัจจุบัน, สีขาวถ้าไม่ใช่
            btn.className =
                `px-2 py-1 rounded text-sm ${idx === currentPageIndex ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-200'}`;
            btn.textContent = p.title;
            btn.addEventListener('click', () => {
                // สลับไปหน้าที่เลือก
                currentPageIndex = idx;
                state.elements = state.pages[currentPageIndex].elements;
                renderPagesBar();
                render();
                // ยกเลิกการเลือกคำถาม
                selectedId = null;
                propertiesPanel.classList.add('hidden');
                noSelection.classList.remove('hidden');
            });

            // ปุ่มลบหน้า (X)
            const del = document.createElement('button');
            del.type = 'button';
            del.title = 'ลบหน้านี้';
            del.className = 'text-red-500 hover:text-red-700 px-2 py-1';
            del.innerHTML =
                '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
            del.addEventListener('click', (ev) => {
                ev.stopPropagation();
                // ยืนยันก่อนลบ
                const confirmed = window.confirm(
                    'คุณแน่ใจหรือไม่ว่าต้องการลบหน้านี้? การลบจะทำให้เนื้อหาทั้งหมดของหน้านี้หายไป.'
                );
                if (!confirmed) return;
                
                // ถ้าเหลือหน้าเดียว: ล้างเนื้อหาแทนการลบ
                if (state.pages.length <= 1) {
                    state.pages[0].elements = [];
                    state.elements = state.pages[0].elements;
                    state.pages[0].title = 'หน้าที่ 1';
                } else {
                    // ลบหน้าออกจาก array
                    state.pages.splice(idx, 1);
                    // เรียงชื่อหน้าใหม่
                    state.pages.forEach((pp, i) => pp.title = 'หน้าที่ ' + (i + 1));
                    // ปรับ currentPageIndex ให้ถูกต้อง
                    if (currentPageIndex > idx) currentPageIndex -= 1;
                    else if (currentPageIndex === idx) currentPageIndex = Math.max(0, Math.min(idx,
                        state.pages.length - 1));
                    state.elements = state.pages[currentPageIndex].elements;
                }
                if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
                renderPagesBar();
                render();
                selectedId = null;
                propertiesPanel.classList.add('hidden');
                noSelection.classList.remove('hidden');
            });

            wrap.appendChild(btn);
            wrap.appendChild(del);
            pagesBar.appendChild(wrap);
        });
        
        // อัพเดตชื่อหน้าที่แสดงด้านบน
        const pageTitle = document.getElementById('pageTitle');
        if (pageTitle) pageTitle.textContent = state.pages[currentPageIndex].title;
    }
    setTimeout(renderPagesBar, 0);  // เรียกหลังจาก DOM พร้อม

    /**
     * ===========================================================================================
     * ส่วนที่ 9: Properties Panel References - อ้างอิงแผงคุณสมบัติ
     * ===========================================================================================
     * คืออะไร: เก็บ reference ไปยัง element ในแผงคุณสมบัติด้านขวา
     * 
     * ทำไมต้องมี: เมื่อเลือกคำถาม ต้องแสดง/ซ่อน/อัพเดต field ต่างๆ ตามประเภทคำถาม
     *              การเก็บ reference ไว้ทำให้โค้ดสะอาดและเร็วขึ้น
     */
    // ช่องข้อมูลพื้นฐาน
    const propId = document.getElementById('propId');                // แสดง ID คำถาม
    const propLabel = document.getElementById('propLabel');          // ช่องแก้ไขข้อความคำถาม
    const propPlaceholder = document.getElementById('propPlaceholder'); // ช่องแก้ไข placeholder
    const propRequired = document.getElementById('propRequired');    // checkbox จำเป็นต้องตอบ
    
    // ส่วนจัดการตัวเลือก (สำหรับ radio, checkbox, dropdown)
    const optionsList = document.getElementById('optionsList');      // รายการตัวเลือก
    const addOptionBtn = document.getElementById('addOptionBtn');    // ปุ่มเพิ่มตัวเลือก
    
    // ส่วนอัพโหลดรูปภาพ
    const imageUploadGroup = document.getElementById('imageUploadGroup'); // กลุ่มอัพโหลดรูป
    const propImageFiles = document.getElementById('propImageFiles');     // input file
    const propImagePreview = document.getElementById('propImagePreview'); // preview รูป
    
    // ส่วนวิดีโอ
    const videoGroup = document.getElementById('videoGroup');        // กลุ่มวิดีโอ
    const propVideoUrl = document.getElementById('propVideoUrl');    // ช่อง URL วิดีโอ
    const propVideoPreview = document.getElementById('propVideoPreview'); // preview วิดีโอ
    
    // ส่วนตัวเลือก (ซ่อน/แสดงตามประเภท)
    const optionsGroup = document.getElementById('optionsGroup');    // กลุ่มตัวเลือก
    const deleteBtn = document.getElementById('deleteBtn');          // ปุ่มลบคำถาม
    
    // ส่วน Rating (ให้คะแนนดาว)
    const ratingGroup = document.getElementById('ratingGroup');      // กลุ่ม rating
    const propRatingMax = document.getElementById('propRatingMax');  // จำนวนดาวสูงสุด
    const ratingDecrease = document.getElementById('ratingDecrease'); // ปุ่มลดจำนวนดาว
    const ratingIncrease = document.getElementById('ratingIncrease'); // ปุ่มเพิ่มจำนวนดาว

    // ส่วน Panel (ตารางที่เพิ่มแถวได้)
    const panelSettingsGroup = document.getElementById('panelSettingsGroup'); // กลุ่มตั้งค่า panel
    const propPanelCount = document.getElementById('propPanelCount');         // จำนวนแถวเริ่มต้น
    const propPanelAllowAdd = document.getElementById('propPanelAllowAdd');   // อนุญาตเพิ่มแถว
    const propPanelAllowRemove = document.getElementById('propPanelAllowRemove'); // อนุญาตลบแถว
    const propPanelAddRowText = document.getElementById('propPanelAddRowText');   // ข้อความปุ่มเพิ่มแถว

    // ส่วน Slider (ตัวเลื่อนเลือกค่า)
    const sliderGroup = document.getElementById('sliderGroup');      // กลุ่ม slider
    const propSliderMin = document.getElementById('propSliderMin');  // ค่าต่ำสุด
    const propSliderMax = document.getElementById('propSliderMax');  // ค่าสูงสุด
    const propSliderStep = document.getElementById('propSliderStep'); // ค่าเพิ่มทีละ
    const sliderMinDecrease = document.getElementById('sliderMinDecrease');   // ปุ่มลดค่าต่ำสุด
    const sliderMinIncrease = document.getElementById('sliderMinIncrease');   // ปุ่มเพิ่มค่าต่ำสุด
    const sliderMaxDecrease = document.getElementById('sliderMaxDecrease');   // ปุ่มลดค่าสูงสุด
    const sliderMaxIncrease = document.getElementById('sliderMaxIncrease');   // ปุ่มเพิ่มค่าสูงสุด
    const sliderStepDecrease = document.getElementById('sliderStepDecrease'); // ปุ่มลด step
    const sliderStepIncrease = document.getElementById('sliderStepIncrease'); // ปุ่มเพิ่ม step
</script>
