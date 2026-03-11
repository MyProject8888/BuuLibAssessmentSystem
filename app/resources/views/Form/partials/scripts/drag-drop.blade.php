{{--
/**
 * ===========================================================================================
 * ไฟล์: drag-drop.blade.php
 * ===========================================================================================
 * คืออะไร: สคริปต์จัดการระบบลากและวาง (Drag & Drop) สำหรับเพิ่มคำถามลงบน canvas
 *
 * ทำไมต้องมี: ให้ผู้สร้างแบบสอบถามเพิ่มคำถามได้สองวิธี:
 *    1. ลากจาก toolbox มาวางบน canvas (เดสก์ท็อป)
 *    2. คลิก/แตะที่ไอเท็มใน toolbox (มือถือ)
 *
 * มาจากไหน: ถูกเรียกใช้ (include) ใน Create-survey.blade.php
 *            ทำงานร่วมกับ toolbox-sidebar.blade.php (UI) และ element-operations.blade.php (เพิ่ม element)
 *
 * ส่วนประกอบ:
 *    - dragstart: เริ่มลากไอเท็มจาก toolbox
 *    - dragover: เมื่อลากผ่าน dropZone ให้แสดง highlight
 *    - drop: เมื่อปล่อยลงบน dropZone ให้เพิ่ม element
 *    - click: สำหรับมือถือ - คลิกแล้วเพิ่มทันที
 *
 * ฟังก์ชันหลัก:
 *    - getDropIndexFromEvent(e): คำนวณตำแหน่งที่ควรแทรก element
 *    - uid(): สร้างรหัสสุ่มสำหรับ element ใหม่
 *    - toYouTubeEmbed(url): แปลง URL YouTube เป็น embed format
 *    - reIdTemplateElements(arr): สุ่ม id ใหม่เมื่อคัดลอก template
 *    - findElementRecursive(id): ค้นหา element ในโครงสร้างซ้อน
 *    - findElementRecursiveWithParent(id): ค้นหาพร้อม parent
 */
--}}
<script>
    /*
     * ===========================================================================================
     * ส่วนที่ 1: ระบบลากและวาง (Drag & Drop System)
     * ===========================================================================================
     * คืออะไร: เปิดใช้งาน dragstart/dragover/drop สำหรับลากเครื่องมือจาก toolbox
     * ทำไม: ให้ UI ที่เป็นมิตรกับผู้ใช้ทั้งบนเดสก์ท็อปและมือถือ
     *
     * การทำงาน:
     *    1. ผู้ใช้ลากไอเท็ม (.draggable-item) จาก toolbox
     *    2. ระหว่างลาก dropZone จะ highlight (bg-blue-50/50)
     *    3. เมื่อปล่อย จะสร้าง element ใหม่ตาม type ที่ลาก
     *    4. หรือผู้ใช้คลิกที่ไอเท็มก็เพิ่มได้เลย (สำหรับมือถือ)
     */
    document.querySelectorAll('.draggable-item').forEach(item => {
        /*
         * ส่วน 1.1: Drag Start - เริ่มลาก
         * คืออะไร: บันทึก type ของไอเทมที่ลากไว้ใน dataTransfer
         * ทำไม: เพื่อให้ drop event รู้ว่าต้องสร้าง element ประเภทไหน
         */
        item.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('type', item.dataset.type);  // เก็บ type เช่น 'text', 'radio', 'checkbox'
            e.dataTransfer.effectAllowed = 'copy';               // แสดงไอคอนคัดลอก
        });

        /*
         * ส่วน 1.2: Click to Add - คลิกเพื่อเพิ่ม (สำหรับมือถือ)
         * คืออะไร: รองรับการแตะเพื่อเพิ่ม element ทันที
         * ทำไม: ผู้ใช้มือถือมักไม่สะดวกลาก จึงต้องมีทางเลือกแบบแตะ
         * การทำงาน:
         *    1. ตรวจสอบว่ามี panel ที่เลือกอยู่หรือไม่
         *    2. ถ้ามี: เพิ่มเป็น child ของ panel
         *    3. ถ้าไม่มี: เพิ่มเป็น element หลัก
         *    4. บนมือถือ: ปิด toolbox และเลื่อนไป element ใหม่
         */
        item.addEventListener('click', (e) => {
            const type = item.dataset.type;
            if (type) {
                /*
                 * ตรวจว่ามี panel ที่เลือกอยู่หรือไม่
                 * ถ้าเลือก paneldynamic อยู่: เพิ่มเป็นคำถามย่อย (child)
                 * ถ้าไม่มี: เพิ่มเป็นคำถามหลัก (top-level)
                 */
                const selectedPanel = state.elements.find(x => x.id === selectedId && x.type === 'paneldynamic');
                if (selectedPanel) {
                    addChildElement(selectedPanel.id, type);
                } else {
                    addElement(type);
                }
                
                /*
                 * บนมือถือ: ปิดแถบเครื่องมือหลังเพิ่ม
                 * ทำไม: ให้พื้นที่ canvas กว้างขึ้น ผู้ใช้เห็นคำถามที่เพิ่มได้ชัดเจน
                 * เงื่อนไข: เมื่อหน้าจอแคบกว่า 1024px (lg breakpoint)
                 */
                if (window.innerWidth < 1024) {
                    const toolboxSidebar = document.getElementById('toolboxSidebar');
                    if (toolboxSidebar) {
                        toolboxSidebar.classList.add('hidden');
                        toolboxSidebar.classList.remove('flex');
                    }
                }
                
                /*
                 * เลื่อนหน้าไปยัง element ที่เพิ่มใหม่
                 * ทำไม: ให้ผู้ใช้เห็นคำถามที่เพิ่มทันที ไม่ต้องเลื่อนหาเอง
                 * รอ 100ms: ให้ DOM อัปเดตเสร็จก่อน
                 */
                setTimeout(() => {
                    const dropZone = document.getElementById('dropZone');
                    if (dropZone && dropZone.lastElementChild) {
                        dropZone.lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }, 100);
            }
        });
    });

    /*
     * ===========================================================================================
     * ส่วนที่ 2: คำนวณตำแหน่งการแทรก
     * ===========================================================================================
     * คืออะไร: หาตำแหน่ง (index) ที่ควรแทรก element ใหม่
     * ทำไม: เพื่อให้ผู้ใช้วางคำถามได้ตรงตำแหน่งที่ต้องการ (ก่อน/หลังการ์ดที่ต้องการ)
     * วิธีการ: เทียบตำแหน่ง Y ของเมาส์กับจุดกึ่งกลางของแต่ละการ์ด
     */
    function getDropIndexFromEvent(e) {
        const cards = Array.from(dropZone.children).filter(n => n.classList && n.classList.contains('canvas-element'));
        if (cards.length === 0) return 0;
        for (let i = 0; i < cards.length; i++) {
            const rect = cards[i].getBoundingClientRect();
            const midY = rect.top + rect.height / 2; // ใช้จุดกึ่งกลางของการ์ดเป็นเส้นแบ่งก่อน/หลัง
            if (e.clientY < midY) return i;
        }
        return cards.length;
    }
    window.getDropIndexInContainer = function(e, container) {
        const cards = Array.from(container.children).filter(n => n.classList && n.classList.contains('canvas-element'));
        if (cards.length === 0) return 0;
        for (let i = 0; i < cards.length; i++) {
            const rect = cards[i].getBoundingClientRect();
            const midY = rect.top + rect.height / 2;
            if (e.clientY < midY) return i;
        }
        return cards.length;
    }
    
    // สร้าง/อัปเดตเส้นบอกตำแหน่งแทรก (Insert Indicator)
    window.ensureInsertIndicator = function() {
        let ind = document.getElementById('insertIndicator');
        if (!ind) {
            ind = document.createElement('div');
            ind.id = 'insertIndicator';
            ind.style.height = '3px';
            ind.style.background = '#2563eb'; // blue-600
            ind.style.borderRadius = '2px';
            ind.style.margin = '6px 0';
            ind.style.opacity = '0.9';
        }
        return ind;
    }
    window.placeInsertIndicatorAt = function(index) {
        const ind = window.ensureInsertIndicator();
        const cards = Array.from(dropZone.children).filter(n => n.classList && n.classList.contains('canvas-element'));
        const currentParent = ind.parentElement;
        const targetBefore = cards[index] || null; // ถ้า index เกิน ให้แทรกท้ายสุด
        if (targetBefore) {
            if (currentParent !== dropZone || ind.nextSibling !== targetBefore) {
                dropZone.insertBefore(ind, targetBefore);
            }
        } else {
            if (currentParent !== dropZone || ind !== dropZone.lastElementChild) {
                dropZone.appendChild(ind);
            }
        }
        window.__insertIndex = index;
    }
    window.placeInsertIndicatorAtIn = function(container, index) {
        const ind = window.ensureInsertIndicator();
        const cards = Array.from(container.children).filter(n => n.classList && n.classList.contains('canvas-element'));
        const currentParent = ind.parentElement;
        const targetBefore = cards[index] || null;
        if (targetBefore) {
            if (currentParent !== container || ind.nextSibling !== targetBefore) {
                container.insertBefore(ind, targetBefore);
            }
        } else {
            if (currentParent !== container || ind !== container.lastElementChild) {
                container.appendChild(ind);
            }
        }
        window.__insertIndex = index;
    }
    window.clearInsertIndicator = function() {
        const ind = document.getElementById('insertIndicator');
        if (ind && ind.parentElement) ind.parentElement.removeChild(ind);
        window.__insertIndex = undefined;
    }

    /*
     * ส่วน 2.1: Drag Over - ลากผ่าน dropZone
     * คืออะไร: highlight dropZone และบันทึกตำแหน่งแทรก
     * ทำไม: ให้ feedback แก่ผู้ใช้ว่ากำลังลากอยู่ที่ไหน
     */
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('bg-blue-50/50');  // highlight พื้นหลังสีฟ้าอ่อน
        // เก็บตำแหน่งแทรกไว้ใน dataset
        const idx = getDropIndexFromEvent(e);
        dropZone.dataset.insertIndex = String(idx);
        placeInsertIndicatorAt(idx);
    });

    /*
     * ส่วน 2.2: Drag Leave - ลากออกจาก dropZone
     * คืออะไร: เอา highlight ออกเมื่อลากออกจากพื้นที่
     * เงื่อนไข: ตรวจสอบ contains เพื่อไม่ลบ highlight เมื่อย้ายไปยัง child element
     */
    dropZone.addEventListener('dragleave', (e) => {
        // ลบพื้นหลังเฉพาะเมื่อออกจาก dropZone จริงๆ (ไม่ลบเมื่อย้ายไปยังลูกของ dropZone)
        if (!dropZone.contains(e.relatedTarget)) {
            dropZone.classList.remove('bg-blue-50/50');
            delete dropZone.dataset.insertIndex;
            clearInsertIndicator();
        }
    });

    /*
     * ส่วน 2.3: Drop - ปล่อยลงบน dropZone
     * คืออะไร: สร้าง element ใหม่หรือย้าย element ที่มีอยู่
     * การทำงาน:
     *    1. ตรวจว่าเป็นการย้าย (move-card) หรือเพิ่มใหม่ (type)
     *    2. ถ้าย้าย: เลื่อนตำแหน่งใน array
     *    3. ถ้าเพิ่ม: สร้าง element ตาม type
     *    4. ตรวจว่าวางใน panel หรือ canvas หลัก
     */
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('bg-blue-50/50');
        const insertAt = typeof dropZone.dataset.insertIndex !== 'undefined' ? parseInt(dropZone.dataset.insertIndex, 10) : undefined;
        delete dropZone.dataset.insertIndex;
        clearInsertIndicator();

        const movedId = e.dataTransfer.getData('move-card');
        if (movedId) {
            const from = state.elements.findIndex(x => x.id === movedId);
            if (from === -1) return;
            const item = state.elements.splice(from, 1)[0];
            const targetIndex = (typeof insertAt === 'number') ? insertAt : state.elements.length;
            // ปรับดัชนีเมื่อเอาไอเท็มออกจากตำแหน่งก่อนหน้าในรายการ
            const adjustedIndex = (from < targetIndex) ? targetIndex - 1 : targetIndex;
            if (adjustedIndex >= 0 && adjustedIndex <= state.elements.length) {
                state.elements.splice(adjustedIndex, 0, item);
            } else {
                state.elements.push(item);
            }
            if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
            render();
            selectElement(movedId);
            return;
        }

        const type = e.dataTransfer.getData('type');
        if (type) {
            const panelOnPage = e.target && e.target.closest ? e.target.closest('[data-panel-drop]') : null;
            if (panelOnPage) {
                const pid = panelOnPage.getAttribute('data-panel-drop');
                if (pid) {
                    addChildElement(pid, type);
                    return;
                }
            }
            const selectedPanel = state.elements.find(x => x.id === selectedId && x.type === 'paneldynamic');
            if (selectedPanel) {
                addChildElement(selectedPanel.id, type);
                return;
            }
            if (typeof insertAt === 'number') {
                if (typeof addElementAtIndex === 'function') {
                    addElementAtIndex(type, insertAt);
                } else {
                    // กรณีสำรอง: ถ้าไม่มีฟังก์ชันเพิ่มที่ตำแหน่ง ให้เพิ่มปกติไว้ที่ท้าย
                    addElement(type);
                }
            } else {
                addElement(type);
            }
        }
    });

    /*
     * ===========================================================================================
     * ส่วนที่ 3: ฟังก์ชันช่วย (Utility Functions)
     * ===========================================================================================
     */

    /**
     * uid - สร้างรหัสเฉพาะสำหรับ element
     * คืออะไร: สร้าง id แบบสุ่มที่ไม่ซ้ำกัน เช่น "q_abc123xyz"
     * ทำไม: element ทุกตัวต้องมี id เฉพาะเพื่ออ้างอิงและเลือกได้ถูกต้อง
     */
    function uid() {
        return 'q_' + Math.random().toString(36).substr(2, 9);  // prefix 'q_' + random 9 ตัวอักษร
    }

    /**
     * toYouTubeEmbed - แปลง URL YouTube เป็น embed format
     * คืออะไร: แปลง URL เช่น 'https://www.youtube.com/watch?v=xyz' เป็น 'https://www.youtube.com/embed/xyz'
     * ทำไม: เพื่อให้สามารถแสดงวิดีโอใน iframe ได้
     * พารามิเตอร์: url - URL YouTube รูปแบบต่างๆ
     * คืนค่า: embed URL หรือ null ถ้าแปลงไม่ได้
     */
    function toYouTubeEmbed(url) {
        if (!url) return null;
        try {
            const m = url.match(/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{11})/);
            if (m && m[1]) return 'https://www.youtube.com/embed/' + m[1];
            const q = new URL(url, window.location.href);
            if (q.searchParams && q.searchParams.get('v')) return 'https://www.youtube.com/embed/' + q.searchParams.get('v');
        } catch (err) {}
        return null;
    }

    /**
     * reIdTemplateElements - สุ่ม id ใหม่ให้ template elements
     * คืออะไร: ทำสำเนา array ของ elements และเปลี่ยน id ทั้งหมดให้เป็นค่าใหม่
     * ทำไม: เมื่อคัดลอก panel จะได้ elements ที่ id ไม่ซ้ำกับของเดิม
     * เมื่อไหร่: เมื่อ duplicate หรือ copy panel
     */
    function reIdTemplateElements(arr) {
        if (!arr || !Array.isArray(arr)) return arr;
        return arr.map(function(item) {
            const copy = JSON.parse(JSON.stringify(item));
            copy.id = uid();
            if (copy.templateElements && Array.isArray(copy.templateElements)) {
                copy.templateElements = reIdTemplateElements(copy.templateElements);
            }
            return copy;
        });
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 4: ฟังก์ชันค้นหา Element (Search Functions)
     * ===========================================================================================
     */

    /**
     * findElementRecursive - ค้นหา element จาก id
     * คืออะไร: ค้นหา element ที่ตรงกับ id ในโครงสร้างทั้งหมด (รวม nested)
     * ทำไม: element อาจอยู่ใน top-level หรือภายใน panel (templateElements)
     * วิธีการ: วน array และเรียกตัวเองสำหรับ templateElements
     * พารามิเตอร์:
     *    - id: รหัส element ที่ต้องการหา
     *    - list: array ที่จะค้นหา (default: state.elements)
     * คืนค่า: element object หรือ null
     */
    function findElementRecursive(id, list) {
        list = list || state.elements;
        for (var i = 0; i < list.length; i++) {
            var el = list[i];
            if (el.id === id) return el;
            if (el.templateElements && Array.isArray(el.templateElements)) {
                var found = findElementRecursive(id, el.templateElements);
                if (found) return found;
            }
        }
        return null;
    }

    /**
     * findElementRecursiveWithParent - ค้นหา element พร้อม parent
     * คืออะไร: ค้นหา element และคืนค่าทั้ง element, parent, และ list ที่อยู่
     * ทำไม: เมื่อต้องการทราบว่า element อยู่ใน panel ไหน
     * คืนค่า: { el: element, parent: parent_element, list: array } หรือ null
     */
    function findElementRecursiveWithParent(id, list, parent) {
        list = list || state.elements;
        for (var i = 0; i < list.length; i++) {
            var el = list[i];
            if (el.id === id) return {
                el: el,
                parent: parent || null,
                list: list
            };
            if (el.templateElements && Array.isArray(el.templateElements)) {
                var found = findElementRecursiveWithParent(id, el.templateElements, el);
                if (found) return found;
            }
            if (el.children && Array.isArray(el.children)) {
                var found = findElementRecursiveWithParent(id, el.children, el);
                if (found) return found;
            }
        }
        return null;
    }
</script>
