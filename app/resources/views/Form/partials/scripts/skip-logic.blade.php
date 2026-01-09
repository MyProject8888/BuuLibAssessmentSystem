{{--
    =====================================================================================================
    ไฟล์: skip-logic.blade.php (Skip Logic Module)
    =====================================================================================================
    
    คืออะไร:
        ระบบ "Skip Logic" หรือ "การข้ามหน้าตามเงื่อนไข" เป็นฟีเจอร์ที่ช่วยให้แบบสอบถามฉลาดขึ้น
        แทนที่จะไปทีละหน้าตามลำดับ (1 → 2 → 3) ระบบจะข้ามไปหน้าที่เหมาะสมตามคำตอบของผู้ใช้
    
    ทำไมต้องมี:
        - ประหยัดเวลาผู้ตอบแบบสอบถาม (ไม่ต้องตอบคำถามที่ไม่เกี่ยวข้อง)
        - เช่น ถ้าตอบว่า "ไม่เคยใช้บริการ" → ข้ามไปหน้าสุดท้ายเลย ไม่ต้องถามเรื่องความพึงพอใจ
        - เพิ่มความยืดหยุ่นให้แบบสอบถาม
    
    มาจากไหน:
        - ผู้สร้างฟอร์มกำหนดเงื่อนไขผ่านแผง Properties (ฝั่งขวาของหน้าสร้างฟอร์ม)
        - ข้อมูลเงื่อนไขถูกเก็บไว้ในตัวคำถาม (element) แต่ละตัว
    
    ทำงานอย่างไร:
        1. ผู้สร้างฟอร์ม: เลือกคำถาม → กำหนดเงื่อนไข (ถ้าตอบ X → ข้ามไปหน้า Y)
        2. ผู้ตอบแบบสอบถาม: เมื่อกดปุ่ม "ถัดไป" ระบบจะตรวจสอบว่าคำตอบตรงกับเงื่อนไขไหนไหม
        3. ถ้าตรงกับเงื่อนไข → ข้ามไปหน้าที่กำหนดไว้
        4. ถ้าไม่ตรงกับเงื่อนไขใด → ไปหน้าถัดไปตามปกติ
    
    โครงสร้างข้อมูลเงื่อนไข (skipRules) ในแต่ละคำถาม:
        el.skipRules = [
            {
                id: 'rule_xxx',              // รหัสเฉพาะของเงื่อนไขนี้ (สร้างอัตโนมัติ)
                condition: {
                    operator: 'equals',       // วิธีเปรียบเทียบ: equals, not_equals, contains, greater_than, less_than
                    value: 'คำตอบที่เลือก'   // ค่าที่ต้องตรงกัน
                },
                action: 'jump_to_page',       // การกระทำ (ตอนนี้รองรับแค่ "ข้ามไปหน้า")
                targetPageId: '2'             // หน้าเป้าหมาย (เก็บเป็น index ของหน้า เช่น "0", "1", "2")
            }
        ]
    =====================================================================================================
--}}

<script>
    /**
     * ===========================================================================================
     * ส่วนที่ 1: ตัวแปรและค่าคงที่
     * ===========================================================================================
     * คืออะไร: เตรียมตัวแปรที่จะใช้ทั่วทั้งไฟล์นี้
     * ทำไม: เพื่อให้เข้าถึงได้ง่าย ไม่ต้องหาใหม่ทุกครั้ง
     */

    // ------------------------------------------------------------------------------------------
    // องค์ประกอบหน้าจอ (DOM Elements) สำหรับแสดง UI ตั้งค่า Skip Logic
    // มาจากไหน: ไฟล์ properties-sidebar.blade.php มีส่วน HTML เหล่านี้อยู่
    // ------------------------------------------------------------------------------------------
    const skipLogicGroup = document.getElementById('skipLogicGroup');             // กล่องใหญ่ที่ครอบส่วน Skip Logic ทั้งหมด
    const propSkipLogicEnabled = document.getElementById('propSkipLogicEnabled'); // ช่องติ๊กเปิด/ปิด Skip Logic
    const skipLogicSettings = document.getElementById('skipLogicSettings');       // กล่องตั้งค่าเงื่อนไข (แสดงเมื่อติ๊กเปิด)
    const skipLogicRulesContainer = document.getElementById('skipLogicRules');    // พื้นที่แสดงรายการเงื่อนไขทั้งหมด
    const addSkipRuleBtn = document.getElementById('addSkipRuleBtn');             // ปุ่ม "เพิ่มเงื่อนไข"

    // ------------------------------------------------------------------------------------------
    // ประเภทคำถามที่รองรับ Skip Logic
    // ------------------------------------------------------------------------------------------
    // ทำไมต้องจำกัด: ไม่ใช่ทุกคำถามจะใช้ Skip Logic ได้
    //    - คำถามที่ใช้ได้: ต้องมี "ตัวเลือก" ที่เลือกได้ชัดเจน (เช่น radio, dropdown, checkbox)
    //    - คำถามที่ใช้ไม่ได้: คำถามแบบพิมพ์คำตอบเอง (text, textarea) เพราะคำตอบไม่ตายตัว
    // ------------------------------------------------------------------------------------------
    const skipLogicSupportedTypes = ['radio', 'select', 'checkbox', 'boolean', 'rating'];

    /**
     * ===========================================================================================
     * ส่วนที่ 2: ฟังก์ชันช่วยเหลือ (Helper Functions)
     * ===========================================================================================
     * คืออะไร: ฟังก์ชันเล็กๆ ที่ใช้บ่อย แยกออกมาเพื่อให้โค้ดเป็นระเบียบ
     */

    /**
     * ตรวจสอบว่าคำถามประเภทนี้ใช้ Skip Logic ได้หรือไม่
     * -------------------------------------------------------------------------------------
     * คืออะไร: เช็คว่า type ของคำถามอยู่ในรายการที่รองรับหรือเปล่า
     * ใช้เมื่อไหร่: ตอนแสดง/ซ่อน UI ตั้งค่า Skip Logic
     * ตัวอย่าง: supportsSkipLogic('radio') → true (ใช้ได้)
     *          supportsSkipLogic('text') → false (ใช้ไม่ได้)
     */
    function supportsSkipLogic(type) {
        return skipLogicSupportedTypes.includes(type);
    }

    /**
     * สร้างรหัสเงื่อนไขใหม่ (Rule ID)
     * -------------------------------------------------------------------------------------
     * คืออะไร: สร้างรหัสสุ่มเพื่อระบุเงื่อนไขแต่ละข้อ
     * ทำไม: เมื่อมีหลายเงื่อนไขในคำถามเดียวกัน ต้องแยกแยะได้ว่าอันไหนเป็นอันไหน
     * ตัวอย่างผลลัพธ์: "rule_a1b2c3d4e"
     */
    function generateRuleId() {
        return 'rule_' + Math.random().toString(36).substr(2, 9);
    }

    /**
     * ดึงรายชื่อหน้าทั้งหมดเพื่อใช้ในช่องเลือก "ข้ามไปหน้า..."
     * -------------------------------------------------------------------------------------
     * คืออะไร: สร้างรายการหน้าให้ผู้ใช้เลือกว่าจะข้ามไปหน้าไหน
     * 
     * ทำไมใช้ index แทน id:
     *    - เดิมใช้ page.id (เช่น "p_abc123") แต่พบปัญหาว่า id อาจเปลี่ยนเมื่อโหลดฟอร์มใหม่
     *    - จึงเปลี่ยนมาใช้ index (0, 1, 2, ...) ซึ่งคงที่ตราบใดที่ไม่ลบ/เพิ่มหน้า
     * 
     * @param {boolean} excludeCurrentPage - ถ้าเป็น true จะไม่แสดงหน้าปัจจุบันในรายการ
     *                                       (เพราะไม่มีประโยชน์ที่จะข้ามไปหน้าเดียวกัน)
     */
    function getPageOptions(excludeCurrentPage = false) {
        const pages = state.pages || [];
        return pages.map((p, idx) => ({
            id: String(idx),                          // ใช้ index เป็นตัวระบุหน้า (เก็บเป็น string)
            title: p.title || `หน้าที่ ${idx + 1}`,  // ชื่อหน้าที่จะแสดงในช่องเลือก
            index: idx
        })).filter((p, idx) => !excludeCurrentPage || idx !== currentPageIndex);
    }

    /**
     * ดึงรายการตัวเลือกจากคำถาม เพื่อใช้ในช่องเลือก "ถ้าตอบ..."
     * -------------------------------------------------------------------------------------
     * คืออะไร: สร้างรายการคำตอบที่เป็นไปได้ของคำถามนั้นๆ
     * 
     * ทำไมต้องแยกตามประเภท:
     *    - คำถาม radio/checkbox/select: มี options อยู่แล้ว (เช่น ["ดี", "พอใช้", "แย่"])
     *    - คำถาม boolean: มีแค่ 2 ตัวเลือก คือ ใช่/ไม่ใช่
     *    - คำถาม rating: เป็นตัวเลข (1, 2, 3, 4, 5)
     * 
     * @param {Object} el - คำถามที่ต้องการดึงตัวเลือก
     */
    function getElementOptions(el) {
        if (!el) return [];
        
        // กรณี boolean (คำถามใช่/ไม่ใช่)
        // - trueLabel และ falseLabel คือข้อความที่ผู้สร้างกำหนดเอง (ถ้าไม่กำหนดจะใช้ "ใช่"/"ไม่ใช่")
        if (el.type === 'boolean') {
            return [
                { value: 'true', label: el.trueLabel || 'ใช่' },
                { value: 'false', label: el.falseLabel || 'ไม่ใช่' }
            ];
        }
        
        // กรณี rating (คำถามให้คะแนน เช่น 1-5 ดาว)
        // - start คือคะแนนต่ำสุด (ค่าเริ่มต้น = 1)
        // - max คือคะแนนสูงสุด (ค่าเริ่มต้น = 5)
        if (el.type === 'rating') {
            const start = el.start || 1;
            const max = el.max || 5;
            const options = [];
            for (let i = start; i <= max; i++) {
                options.push({ value: String(i), label: String(i) });
            }
            return options;
        }
        
        // กรณี radio, checkbox, select (คำถามแบบเลือกตัวเลือก)
        // - options คืออาร์เรย์ของตัวเลือกที่ผู้สร้างกำหนดไว้
        if (el.options && Array.isArray(el.options)) {
            return el.options.map((opt, idx) => ({
                value: opt,
                label: opt
            }));
        }
        
        return [];
    }

    /**
     * ===========================================================================================
     * ส่วนที่ 3: แสดงผล UI สำหรับผู้สร้างฟอร์ม (Builder UI)
     * ===========================================================================================
     * คืออะไร: ฟังก์ชันที่สร้างหน้าจอให้ผู้สร้างฟอร์มตั้งค่าเงื่อนไข Skip Logic
     * ใช้เมื่อไหร่: เมื่อผู้สร้างคลิกเลือกคำถามในหน้าสร้างฟอร์ม
     */

    /**
     * แสดง UI ตั้งค่า Skip Logic ในแผง Properties (ฝั่งขวา)
     * -------------------------------------------------------------------------------------
     * คืออะไร: แสดงหรือซ่อนส่วนตั้งค่า Skip Logic ขึ้นอยู่กับประเภทคำถาม
     * 
     * ทำงานอย่างไร:
     *    1. เช็คว่าคำถามนี้รองรับ Skip Logic ไหม (ต้องเป็น radio, select, checkbox, boolean, rating)
     *    2. ถ้าไม่รองรับ → ซ่อนส่วน Skip Logic ทั้งหมด
     *    3. ถ้ารองรับ → แสดงและเติมค่าเงื่อนไขที่เคยตั้งไว้ (ถ้ามี)
     * 
     * @param {Object} el - คำถามที่ผู้ใช้เลือกอยู่ตอนนี้
     */
    function renderSkipLogicUI(el) {
        // ถ้าไม่มีคำถาม หรือคำถามประเภทนี้ไม่รองรับ → ซ่อน UI ทั้งหมด
        if (!el || !supportsSkipLogic(el.type)) {
            skipLogicGroup.classList.add('hidden');
            return;
        }
        
        // แสดงกล่อง Skip Logic
        skipLogicGroup.classList.remove('hidden');
        
        // เตรียมอาร์เรย์เก็บเงื่อนไข (ถ้าคำถามนี้ยังไม่มีเงื่อนไขเลย)
        if (!el.skipRules) {
            el.skipRules = [];
        }
        
        // ตั้งค่าช่องติ๊ก "เปิดใช้งาน" ตามจำนวนเงื่อนไข
        // - ถ้ามีเงื่อนไขอย่างน้อย 1 ข้อ → ติ๊กเปิด
        // - ถ้าไม่มีเงื่อนไข → ไม่ติ๊ก
        propSkipLogicEnabled.checked = el.skipRules.length > 0;
        
        // แสดง/ซ่อนส่วนตั้งค่าตามสถานะช่องติ๊ก
        if (propSkipLogicEnabled.checked) {
            skipLogicSettings.classList.remove('hidden');
        } else {
            skipLogicSettings.classList.add('hidden');
        }
        
        // วาดรายการเงื่อนไขทั้งหมด
        renderSkipRules(el);
        
        // อัพเดทไอคอน Lucide (ไลบรารีไอคอนที่ใช้ในโปรเจค)
        lucide.createIcons();
    }

    /**
     * วาดรายการเงื่อนไขทั้งหมดของคำถาม
     * -------------------------------------------------------------------------------------
     * คืออะไร: สร้าง HTML แสดงเงื่อนไขแต่ละข้อ พร้อมช่องเลือกค่าและปุ่มลบ
     * 
     * หน้าตาที่ได้:
     *    ┌────────────────────────────────┐
     *    │ เงื่อนไขที่ 1              [🗑] │  ← หัวข้อ + ปุ่มลบ
     *    │ ถ้าตอบ [▼ เลือกคำตอบ    ]     │  ← ช่องเลือกว่าตอบอะไรถึงจะทำงาน
     *    │ ข้ามไป [▼ เลือกหน้า      ]     │  ← ช่องเลือกว่าจะข้ามไปหน้าไหน
     *    └────────────────────────────────┘
     * 
     * @param {Object} el - คำถามที่ต้องการแสดงเงื่อนไข
     */
    function renderSkipRules(el) {
        if (!skipLogicRulesContainer) return;
        
        // ล้างเนื้อหาเดิมก่อน
        skipLogicRulesContainer.innerHTML = '';
        
        // ถ้าไม่มีเงื่อนไขเลย → แสดงข้อความบอกว่ายังไม่มี
        if (!el.skipRules || el.skipRules.length === 0) {
            skipLogicRulesContainer.innerHTML = `
                <div class="text-center py-4 text-gray-400 text-xs">
                    <i data-lucide="info" class="w-5 h-5 mx-auto mb-2 opacity-50"></i>
                    <p>ยังไม่มีเงื่อนไข</p>
                </div>
            `;
            lucide.createIcons();
            return;
        }
        
        // ดึงตัวเลือกสำหรับ dropdown
        const elementOptions = getElementOptions(el);  // รายการคำตอบของคำถามนี้
        const pageOptions = getPageOptions(true);      // รายการหน้า (ไม่รวมหน้าปัจจุบัน)
        
        // วนสร้าง HTML สำหรับเงื่อนไขแต่ละข้อ
        el.skipRules.forEach((rule, ruleIdx) => {
            const ruleDiv = document.createElement('div');
            ruleDiv.className = 'p-3 bg-gray-50 rounded-lg border border-gray-200 space-y-2';
            ruleDiv.dataset.ruleId = rule.id;  // เก็บ rule id ไว้เพื่อใช้อ้างอิงตอนลบ/แก้ไข
            
            // สร้างตัวเลือกสำหรับช่อง "ถ้าตอบ..." (รายการคำตอบที่เป็นไปได้)
            const valueOptionsHtml = elementOptions.map(opt => 
                `<option value="${escapeHtml(opt.value)}" ${rule.condition?.value === opt.value ? 'selected' : ''}>${escapeHtml(opt.label)}</option>`
            ).join('');
            
            // สร้างตัวเลือกสำหรับช่อง "ข้ามไป..." (รายการหน้าทั้งหมด)
            const pageOptionsHtml = pageOptions.map(p => 
                `<option value="${p.id}" ${rule.targetPageId === p.id ? 'selected' : ''}>${escapeHtml(p.title)}</option>`
            ).join('');
            
            // สร้าง HTML สำหรับเงื่อนไขนี้
            // - หัวข้อ + ปุ่มลบ (ถังขยะ)
            // - ช่องเลือก "ถ้าตอบ" + ช่องเลือก "ข้ามไป"
            ruleDiv.innerHTML = `
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-600">เงื่อนไขที่ ${ruleIdx + 1}</span>
                    <button type="button" class="delete-rule-btn text-red-500 hover:text-red-700 p-1" data-rule-id="${rule.id}">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
                
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500 w-12">ถ้าตอบ</span>
                        <select class="rule-value-select flex-1 px-2 py-1 text-xs border border-gray-200 rounded bg-white" data-rule-id="${rule.id}">
                            <option value="">-- เลือกคำตอบ --</option>
                            ${valueOptionsHtml}
                        </select>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500 w-12">ข้ามไป</span>
                        <select class="rule-target-select flex-1 px-2 py-1 text-xs border border-gray-200 rounded bg-white" data-rule-id="${rule.id}">
                            <option value="">-- เลือกหน้า --</option>
                            ${pageOptionsHtml}
                            <option value="__submit__" ${rule.targetPageId === '__submit__' ? 'selected' : ''}>🏁 ส่งแบบฟอร์ม (จบ)</option>
                        </select>
                    </div>
                </div>
            `;
            
            skipLogicRulesContainer.appendChild(ruleDiv);
        });
        
        // ผูกปุ่มและช่องเลือกกับฟังก์ชัน (Event Listeners)
        attachSkipRuleListeners(el);
        lucide.createIcons();
    }

    /**
     * แปลงข้อความให้ปลอดภัยจากการโจมตี XSS (Cross-Site Scripting)
     * -------------------------------------------------------------------------------------
     * คืออะไร: เปลี่ยนอักขระพิเศษ (<, >, &, ") ให้เป็นรหัส HTML ที่ปลอดภัย
     * ทำไม: ป้องกันไม่ให้ผู้ไม่หวังดีใส่โค้ดอันตรายผ่านชื่อตัวเลือก
     * ตัวอย่าง: "<script>alert('hack')</script>" → "&lt;script&gt;alert('hack')&lt;/script&gt;"
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * ผูก Event Listeners สำหรับปุ่มและช่องเลือกใน Skip Logic UI
     * -------------------------------------------------------------------------------------
     * คืออะไร: ทำให้ปุ่มลบและช่องเลือกสามารถทำงานได้เมื่อคลิก/เปลี่ยนค่า
     * ทำไมต้องเรียกใหม่ทุกครั้ง: เพราะเมื่อวาด HTML ใหม่ (innerHTML) ปุ่มเก่าก็หายไปด้วย
     *                           จึงต้องผูก event ใหม่ให้ปุ่มใหม่ทุกครั้ง
     */
    function attachSkipRuleListeners(el) {
        // ปุ่มลบเงื่อนไข (ถังขยะ)
        document.querySelectorAll('.delete-rule-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();  // ป้องกันไม่ให้ event ลอยขึ้นไปถึง element อื่น
                const ruleId = btn.dataset.ruleId;
                deleteSkipRule(el, ruleId);
            });
        });
        
        // ช่องเลือก "ถ้าตอบ..." (เมื่อเปลี่ยนค่า)
        document.querySelectorAll('.rule-value-select').forEach(select => {
            select.addEventListener('change', (e) => {
                const ruleId = select.dataset.ruleId;
                updateSkipRuleValue(el, ruleId, e.target.value);
            });
        });
        
        // ช่องเลือก "ข้ามไป..." (เมื่อเปลี่ยนค่า)
        document.querySelectorAll('.rule-target-select').forEach(select => {
            select.addEventListener('change', (e) => {
                const ruleId = select.dataset.ruleId;
                updateSkipRuleTarget(el, ruleId, e.target.value);
            });
        });
    }

    /**
     * ===========================================================================================
     * ส่วนที่ 4: จัดการเงื่อนไข (CRUD Operations)
     * ===========================================================================================
     * คืออะไร: ฟังก์ชันสำหรับ เพิ่ม (Create), ลบ (Delete), แก้ไข (Update) เงื่อนไข
     * หมายเหตุ: CRUD ย่อมาจาก Create-Read-Update-Delete ซึ่งเป็นการทำงานพื้นฐานกับข้อมูล
     */

    /**
     * เพิ่มเงื่อนไขใหม่
     * -------------------------------------------------------------------------------------
     * คืออะไร: สร้างเงื่อนไขเปล่าๆ เพิ่มเข้าไปในรายการ
     * ใช้เมื่อไหร่: เมื่อผู้ใช้กดปุ่ม "เพิ่มเงื่อนไข"
     */
    function addSkipRule(el) {
        if (!el) return;
        
        // เตรียมอาร์เรย์ถ้ายังไม่มี
        if (!el.skipRules) {
            el.skipRules = [];
        }
        
        // สร้างเงื่อนไขใหม่ (ค่าเริ่มต้น ยังไม่ได้เลือกอะไร)
        const newRule = {
            id: generateRuleId(),        // รหัสสุ่มสำหรับเงื่อนไขนี้
            condition: {
                operator: 'equals',      // เริ่มต้นใช้ "เท่ากับ" (ตอบ X ถึงจะทำงาน)
                value: ''                // ยังไม่ได้เลือกว่าต้องตอบอะไร
            },
            action: 'jump_to_page',      // การกระทำ = ข้ามไปหน้าที่กำหนด
            targetPageId: ''             // ยังไม่ได้เลือกว่าจะข้ามไปหน้าไหน
        };
        
        el.skipRules.push(newRule);      // เพิ่มเข้าไปในรายการ
        renderSkipRules(el);             // วาดรายการใหม่
        render();                        // อัพเดทหน้าจอหลัก (แสดง badge "Logic" บนการ์ด)
    }

    /**
     * ลบเงื่อนไข
     * -------------------------------------------------------------------------------------
     * คืออะไร: ลบเงื่อนไขที่เลือกออกจากรายการ
     * ใช้เมื่อไหร่: เมื่อผู้ใช้กดปุ่มถังขยะ
     */
    function deleteSkipRule(el, ruleId) {
        if (!el || !el.skipRules) return;
        
        // กรองเอาเฉพาะเงื่อนไขที่ไม่ใช่ตัวที่ต้องการลบ (เก็บไว้)
        el.skipRules = el.skipRules.filter(r => r.id !== ruleId);
        
        // ถ้าลบจนหมดแล้ว → ปิดการใช้งาน Skip Logic โดยอัตโนมัติ
        if (el.skipRules.length === 0) {
            propSkipLogicEnabled.checked = false;
            skipLogicSettings.classList.add('hidden');
        }
        
        renderSkipRules(el);
        render();
    }

    /**
     * อัพเดทค่า "ถ้าตอบ..." ของเงื่อนไข
     * -------------------------------------------------------------------------------------
     * คืออะไร: บันทึกว่าเงื่อนไขนี้ต้องตอบคำตอบอะไรถึงจะทำงาน
     * ใช้เมื่อไหร่: เมื่อผู้ใช้เลือกคำตอบในช่อง "ถ้าตอบ..."
     */
    function updateSkipRuleValue(el, ruleId, value) {
        if (!el || !el.skipRules) return;
        
        const rule = el.skipRules.find(r => r.id === ruleId);
        if (rule) {
            rule.condition = rule.condition || { operator: 'equals' };
            rule.condition.value = value;
            render();  // อัพเดทหน้าจอ
        }
    }

    /**
     * อัพเดทค่า "ข้ามไป..." ของเงื่อนไข
     * -------------------------------------------------------------------------------------
     * คืออะไร: บันทึกว่าถ้าเงื่อนไขตรงกัน ให้ข้ามไปหน้าไหน
     * ใช้เมื่อไหร่: เมื่อผู้ใช้เลือกหน้าในช่อง "ข้ามไป..."
     */
    function updateSkipRuleTarget(el, ruleId, targetPageId) {
        if (!el || !el.skipRules) return;
        
        const rule = el.skipRules.find(r => r.id === ruleId);
        if (rule) {
            rule.targetPageId = targetPageId;
            render();
        }
    }

    /**
     * ===========================================================================================
     * ส่วนที่ 5: Event Listeners สำหรับปุ่มหลัก
     * ===========================================================================================
     * คืออะไร: ผูกปุ่มหลักของ UI กับฟังก์ชัน
     * มาจากไหน: ปุ่มเหล่านี้อยู่ในไฟล์ properties-sidebar.blade.php
     */

    // ช่องติ๊ก "เปิดใช้งาน Skip Logic"
    // ทำงานอย่างไร: เมื่อติ๊ก → แสดงส่วนตั้งค่าเงื่อนไข, เมื่อไม่ติ๊ก → ซ่อนและลบเงื่อนไขทั้งหมด
    if (propSkipLogicEnabled) {
        propSkipLogicEnabled.addEventListener('change', (e) => {
            // หาคำถามที่ถูกเลือกอยู่ตอนนี้
            const found = findElementRecursiveWithParent(selectedId);
            const el = found ? found.el : null;
            
            if (e.target.checked) {
                // เปิดใช้งาน → แสดงส่วนตั้งค่า
                skipLogicSettings.classList.remove('hidden');
                
                // ถ้ายังไม่มีเงื่อนไขเลย → เพิ่มเงื่อนไขแรกให้อัตโนมัติ
                if (el && (!el.skipRules || el.skipRules.length === 0)) {
                    addSkipRule(el);
                }
            } else {
                // ปิดใช้งาน → ซ่อนส่วนตั้งค่าและลบเงื่อนไขทั้งหมด
                skipLogicSettings.classList.add('hidden');
                if (el) {
                    el.skipRules = [];
                    render();  // อัพเดทหน้าจอเพื่อลบ badge "Logic" ออกจากการ์ด
                }
            }
        });
    }

    // ปุ่ม "เพิ่มเงื่อนไข"
    // ทำงานอย่างไร: เมื่อกด → สร้างเงื่อนไขใหม่เพิ่มเข้าไปในรายการ
    if (addSkipRuleBtn) {
        addSkipRuleBtn.addEventListener('click', () => {
            const found = findElementRecursiveWithParent(selectedId);
            const el = found ? found.el : null;
            if (el) {
                addSkipRule(el);
            }
        });
    }


    /**
     * ===========================================================================================
     * ส่วนที่ 6: ตรวจสอบเงื่อนไข (Skip Logic Evaluator)
     * ===========================================================================================
     * คืออะไร: ฟังก์ชันที่ใช้ตอน Preview หรือตอบแบบสอบถามจริง
     *          เพื่อตรวจสอบว่าคำตอบตรงกับเงื่อนไขไหน และต้องข้ามไปหน้าไหน
     * 
     * ทำงานอย่างไร:
     *    1. ดึงคำตอบที่ผู้ใช้เลือกในหน้าปัจจุบัน
     *    2. เช็คแต่ละคำถามว่ามีเงื่อนไข Skip Logic ไหม
     *    3. ถ้ามี → เปรียบเทียบคำตอบกับค่าในเงื่อนไข
     *    4. ถ้าตรงกัน → คืนค่าหน้าที่ต้องข้ามไป
     */

    /**
     * ประเมินเงื่อนไข Skip Logic สำหรับคำถามหนึ่งข้อ
     * -------------------------------------------------------------------------------------
     * คืออะไร: ตรวจสอบว่าคำตอบที่ให้มาตรงกับเงื่อนไขข้อไหนไหม
     * 
     * @param {Object} el - คำถามที่ต้องการตรวจสอบ
     * @param {any} answer - คำตอบที่ผู้ใช้เลือก
     * @returns {string|null} - index หน้าที่ต้องข้ามไป, '__submit__' (ส่งเลย), หรือ null (ไม่ตรงเงื่อนไขใด)
     */
    function evaluateSkipLogic(el, answer) {
        console.log('evaluateSkipLogic called with:', { elId: el?.id, skipRules: el?.skipRules, answer });
        
        // ถ้าไม่มีเงื่อนไข → ไม่ต้องข้าม ไปหน้าถัดไปตามปกติ
        if (!el || !el.skipRules || el.skipRules.length === 0) {
            console.log('No skip rules found for element');
            return null;
        }
        
        // เช็คทีละเงื่อนไข (ตามลำดับ เงื่อนไขแรกที่ตรงจะถูกใช้)
        for (const rule of el.skipRules) {
            console.log('Checking rule:', rule);
            
            // ข้ามเงื่อนไขที่ไม่สมบูรณ์ (ยังไม่ได้เลือกค่า หรือยังไม่ได้เลือกหน้าเป้าหมาย)
            if (!rule.condition || !rule.targetPageId) {
                console.log('Rule missing condition or targetPageId');
                continue;
            }
            
            // เช็คว่าเงื่อนไขตรงกันไหม
            const conditionMet = evaluateCondition(rule.condition, answer, el.type);
            console.log('Condition met:', conditionMet);
            
            // ถ้าตรง → คืนค่าหน้าเป้าหมาย
            if (conditionMet) {
                console.log('Returning targetPageId:', rule.targetPageId);
                return rule.targetPageId;
            }
        }
        
        // ไม่มีเงื่อนไขใดตรงเลย
        return null;
    }

    /**
     * เปรียบเทียบคำตอบกับเงื่อนไข (ฟังก์ชันย่อย)
     * -------------------------------------------------------------------------------------
     * คืออะไร: ตรวจสอบว่าคำตอบตรงกับค่าที่กำหนดไหม โดยใช้ตัวเปรียบเทียบ (operator) ที่เลือก
     * 
     * Operators ที่รองรับ:
     *    - equals: เท่ากับ (ตัวอย่าง: ตอบ "ดี" = "ดี" → ตรง!)
     *    - not_equals: ไม่เท่ากับ (ตัวอย่าง: ตอบ "ดี" ≠ "แย่" → ตรง!)
     *    - contains: มีคำนี้อยู่ในคำตอบ (ตัวอย่าง: "ดีมาก" มี "ดี" → ตรง!)
     *    - greater_than: มากกว่า (สำหรับตัวเลข เช่น rating)
     *    - less_than: น้อยกว่า (สำหรับตัวเลข เช่น rating)
     * 
     * @param {Object} condition - เงื่อนไขที่ต้องตรวจสอบ { operator: 'equals', value: 'ค่า' }
     * @param {any} answer - คำตอบที่ผู้ใช้เลือก
     * @param {string} elementType - ประเภทคำถาม (ใช้จัดการกรณีพิเศษ เช่น checkbox)
     */
    function evaluateCondition(condition, answer, elementType) {
        const operator = condition.operator || 'equals';
        const targetValue = condition.value;
        
        console.log('Evaluating condition:', { operator, targetValue, answer, elementType });
        
        // จัดการกรณี checkbox (คำตอบเป็น array เพราะเลือกได้หลายตัว)
        let normalizedAnswer = answer;
        if (Array.isArray(answer)) {
            // ถ้าใช้ "เท่ากับ" → เช็คว่าค่าที่ต้องการอยู่ในรายการที่เลือกไหม
            if (operator === 'equals') {
                const result = answer.includes(targetValue);
                console.log('Array includes check:', result);
                return result;
            } else if (operator === 'not_equals') {
                return !answer.includes(targetValue);
            }
            // แปลงเป็น string สำหรับ operator อื่น
            normalizedAnswer = answer.join(',');
        }
        
        // แปลงเป็น string เพื่อเปรียบเทียบ (ตัดช่องว่างหน้าหลัง)
        const answerStr = String(normalizedAnswer || '').trim();
        const targetStr = String(targetValue || '').trim();
        
        console.log('Comparing:', { answerStr, targetStr });
        
        // เปรียบเทียบตาม operator ที่เลือก
        let result = false;
        switch (operator) {
            case 'equals':
                result = answerStr === targetStr;  // ต้องเหมือนกันเป๊ะ
                break;
            case 'not_equals':
                result = answerStr !== targetStr;  // ต้องไม่เหมือนกัน
                break;
            case 'contains':
                result = answerStr.toLowerCase().includes(targetStr.toLowerCase());  // มีคำนี้อยู่ (ไม่สนใจตัวพิมพ์ใหญ่/เล็ก)
                break;
            case 'greater_than':
                result = parseFloat(normalizedAnswer) > parseFloat(targetValue);  // มากกว่า
                break;
            case 'less_than':
                result = parseFloat(normalizedAnswer) < parseFloat(targetValue);  // น้อยกว่า
                break;
            default:
                result = answerStr === targetStr;  // ค่าเริ่มต้นใช้ "เท่ากับ"
        }
        
        console.log('Condition result:', result);
        return result;
    }

    /**
     * หา index ของหน้าจาก page ID
     * -------------------------------------------------------------------------------------
     * คืออะไร: แปลง "หน้าเป้าหมาย" จากที่เก็บไว้ เป็นตัวเลข index เพื่อใช้กับ array
     * 
     * ทำไมต้องมีหลายวิธี:
     *    - วิธีหลัก: ใช้ตัวเลข index โดยตรง (เช่น "0", "1", "2")
     *    - วิธีสำรอง: หาจาก id หรือ title (สำหรับข้อมูลเก่าที่อาจใช้ format อื่น)
     * 
     * @param {string} pageId - index หน้าในรูป string
     * @returns {number} - ตำแหน่งหน้าใน array (-1 ถ้าหาไม่เจอ)
     */
    function getPageIndexById(pageId) {
        if (!state.pages) {
            console.log('state.pages is null/undefined');
            return -1;
        }
        
        console.log('Looking for pageId:', pageId);
        
        // วิธีหลัก: ลองแปลงเป็นตัวเลข
        const asNumber = parseInt(pageId, 10);
        if (!isNaN(asNumber) && asNumber >= 0 && asNumber < state.pages.length) {
            console.log('Using as direct index:', asNumber);
            return asNumber;
        }
        
        // วิธีสำรอง 1: หาจาก id จริง (สำหรับข้อมูลเก่า)
        let index = state.pages.findIndex(p => p.id === pageId);
        
        // วิธีสำรอง 2: หาจาก title หรือ name
        if (index === -1) {
            index = state.pages.findIndex(p => p.title === pageId || p.name === pageId);
        }
        
        console.log('Found index:', index);
        return index;
    }

    /**
     * รวบรวมคำตอบจากหน้า Preview ปัจจุบัน
     * -------------------------------------------------------------------------------------
     * คืออะไร: ดึงค่าที่ผู้ใช้เลือกในหน้า Preview ทั้งหมด
     * ทำไม: ต้องรู้ว่าผู้ใช้ตอบอะไร ถึงจะตรวจสอบเงื่อนไขได้
     * 
     * @returns {Object} - object เก็บคู่ { questionId: answer }
     *                     เช่น { "q1": "ดี", "q2": ["a", "b"] }
     */
    function collectPreviewAnswers() {
        const answers = {};
        const form = document.getElementById('previewForm');
        if (!form) return answers;
        
        // ดึงคำตอบจาก radio (เลือกได้อันเดียว)
        // - ดึงเฉพาะอันที่ถูกเลือก (:checked)
        // - ใช้ name เป็น key และ value เป็นค่า
        form.querySelectorAll('input[type="radio"]:checked').forEach(input => {
            const name = input.name;
            if (name) {
                answers[name] = input.value;
            }
        });
        
        // ดึงคำตอบจาก select (dropdown)
        form.querySelectorAll('select').forEach(select => {
            const name = select.name || select.id;
            if (name && select.value) {
                answers[name] = select.value;
            }
        });
        
        // ดึงคำตอบจาก checkbox (เลือกได้หลายอัน)
        // - เก็บเป็น array เพราะมีหลายค่า
        const checkboxGroups = {};
        form.querySelectorAll('input[type="checkbox"]:checked').forEach(input => {
            const name = input.name;
            if (name) {
                if (!checkboxGroups[name]) {
                    checkboxGroups[name] = [];
                }
                checkboxGroups[name].push(input.value);
            }
        });
        
        Object.assign(answers, checkboxGroups);
        
        console.log('Collected answers:', answers);
        
        return answers;
    }

    /**
     * ตรวจสอบ Skip Logic สำหรับหน้าปัจจุบันและหาหน้าถัดไป
     * -------------------------------------------------------------------------------------
     * คืออะไร: ฟังก์ชันหลักที่ถูกเรียกเมื่อกดปุ่ม "ถัดไป" ใน Preview
     * 
     * ทำงานอย่างไร:
     *    1. ดึงข้อมูลหน้าปัจจุบัน
     *    2. ดึงคำตอบทั้งหมดในหน้านี้
     *    3. เช็คแต่ละคำถามว่ามีเงื่อนไข Skip Logic ไหม
     *    4. ถ้าคำตอบตรงกับเงื่อนไข → คืนค่าหน้าเป้าหมาย
     * 
     * @returns {number|string|null}
     *    - ตัวเลข: index หน้าที่ต้องข้ามไป
     *    - '__submit__': ข้ามไปส่งแบบสอบถามเลย (จบ)
     *    - null: ไม่ตรงเงื่อนไขใด ให้ไปหน้าถัดไปตามปกติ
     */
    function evaluatePageSkipLogic() {
        const pages = getPreviewPages();              // ดึงรายการหน้าทั้งหมด
        const currentPage = pages[previewIndex];      // หน้าปัจจุบัน
        
        console.log('=== Evaluating Skip Logic ===');
        console.log('Current page index:', previewIndex);
        console.log('Current page:', currentPage);
        
        // ถ้าไม่มีหน้า หรือไม่มีคำถาม → ไม่ต้องข้าม
        if (!currentPage || !currentPage.elements) {
            console.log('No current page or elements');
            return null;
        }
        
        // ดึงคำตอบทั้งหมดในหน้านี้
        const answers = collectPreviewAnswers();
        console.log('All answers:', answers);
        
        // เช็คแต่ละคำถามในหน้านี้
        for (const el of currentPage.elements) {
            console.log('Checking element:', el.id, 'skipRules:', el.skipRules);
            
            // ข้ามคำถามที่ไม่มีเงื่อนไข Skip Logic
            if (!el.skipRules || el.skipRules.length === 0) continue;
            
            // หาคำตอบของคำถามนี้ (ลองทั้ง id และ name)
            const elementAnswer = answers[el.id] || answers[el.name];
            console.log('Element answer for', el.id, ':', elementAnswer);
            
            // ถ้ามีคำตอบ → ประเมินเงื่อนไข
            if (elementAnswer !== undefined && elementAnswer !== '') {
                const targetPageId = evaluateSkipLogic(el, elementAnswer);
                console.log('Target page ID:', targetPageId);
                
                if (targetPageId) {
                    // กรณีพิเศษ: '__submit__' = ข้ามไปส่งแบบสอบถามเลย
                    if (targetPageId === '__submit__') {
                        return '__submit__';
                    }
                    
                    // กรณีปกติ: ข้ามไปหน้าที่กำหนด
                    const targetIndex = getPageIndexById(targetPageId);
                    console.log('Target index:', targetIndex);
                    
                    // ต้องเป็นหน้าที่ถูกต้อง และไม่ใช่หน้าเดียวกัน
                    if (targetIndex !== -1 && targetIndex !== previewIndex) {
                        return targetIndex;
                    }
                }
            }
        }
        
        // ไม่มีเงื่อนไขใดตรง → ให้ไปหน้าถัดไปตามปกติ
        console.log('No skip logic matched, returning null');
        return null;
    }


    /**
     * ===========================================================================================
     * ส่วนที่ 7: Export ฟังก์ชันให้ไฟล์อื่นใช้งาน
     * ===========================================================================================
     * คืออะไร: ทำให้ไฟล์อื่นๆ (เช่น preview-logic.blade.php) สามารถเรียกใช้ฟังก์ชันเหล่านี้ได้
     * ทำไม: ไฟล์ script แยกกัน ต้อง export ผ่าน window object เพื่อให้เข้าถึงได้
     * 
     * ฟังก์ชันที่ export:
     *    - renderSkipLogicUI: วาด UI ตั้งค่า Skip Logic
     *    - evaluateSkipLogic: ตรวจสอบเงื่อนไขของคำถามเดียว
     *    - evaluatePageSkipLogic: ตรวจสอบเงื่อนไขทั้งหน้าและหาหน้าถัดไป
     *    - supportsSkipLogic: เช็คว่าประเภทคำถามรองรับ Skip Logic ไหม
     *    - collectPreviewAnswers: ดึงคำตอบจากหน้า Preview
     */
    window.renderSkipLogicUI = renderSkipLogicUI;
    window.evaluateSkipLogic = evaluateSkipLogic;
    window.evaluatePageSkipLogic = evaluatePageSkipLogic;
    window.supportsSkipLogic = supportsSkipLogic;
    window.collectPreviewAnswers = collectPreviewAnswers;
</script>
