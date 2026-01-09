{{--
/**
 * ===========================================================================================
 * ไฟล์: drag-drop.blade.php
 * ===========================================================================================
 * คืออะไร: ระบบลาก-วาง (Drag & Drop) สำหรับเพิ่มคำถามลง canvas
 * 
 * ทำไมต้องมี: ให้ผู้ใช้สามารถ:
 *              - ลากคำถามจาก toolbox มาวางบน canvas
 *              - แตะ (tap) เพื่อเพิ่มคำถาม (สำหรับมือถือ)
 *              - ย้ายลำดับคำถามโดยการลาก
 *              - วางคำถามในตำแหน่งที่ต้องการ
 * 
 * มาจากไหน: ทำงานร่วมกับ toolbox-sidebar.blade.php และ canvas.blade.php
 * 
 * ฟังก์ชันหลัก:
 *    - dragstart: เริ่มลาก element
 *    - dragover: ระหว่างลาก (แสดงตำแหน่งที่จะวาง)
 *    - drop: วาง element
 *    - getDropIndexFromEvent(e): คำนวณตำแหน่งที่จะแทรก
 * 
 * Helper Functions:
 *    - uid(): สร้าง ID แบบสุ่ม
 *    - toYouTubeEmbed(url): แปลง YouTube URL เป็น embed
 *    - reIdTemplateElements(arr): สร้าง ID ใหม่สำหรับ template
 *    - findElementRecursive(id): ค้นหา element แบบ recursive
 *    - findElementRecursiveWithParent(id): ค้นหาพร้อม parent
 */
--}}

<script>
    // ===========================================================================================
    // ส่วนที่ 1: Drag & Drop Events สำหรับ Toolbox Items
    // ===========================================================================================
    // คืออะไร: เปิดการใช้งาน dragstart/dragover/drop เพื่อให้สามารถลากเครื่องมือจากกล่องเครื่องมือ
    // ทำไม: ให้ UI แบบลากแล้ววางสำหรับการสร้างแบบประเมินที่เป็นมิตรกับผู้ใช้ทั้งบนเดสก์ท็อปและมือถือ
    document.querySelectorAll('.draggable-item').forEach(item => {
        item.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('type', item.dataset.type);
            e.dataTransfer.effectAllowed = 'copy';
        });

        // แตะเพื่อเพิ่ม (สำหรับมือถือ): เมื่อแตะไอเท็มใน toolbox ให้เพิ่มองค์ประกอบลงในหน้า
        // คืออะไร: รองรับทั้งการลากบนเดสก์ท็อปและการแตะเพื่อเพิ่มบนอุปกรณ์สัมผัส
        // ทำไม: ผู้ใช้มือถือมักไม่สะดวกลาก จึงต้องมีทางเลือกแบบแตะ
        item.addEventListener('click', (e) => {
            const type = item.dataset.type;
            if (type) {
                // ตรวจสอบว่ามี panel ที่เลือกหรือไม่ หากมีให้เพิ่มเป็นลูกของ panel นั้น
                // คืออะไร: ถ้าผู้ใช้เลือก paneldynamic ให้เพิ่มคำถามเป็น child ของ panel แทนการเพิ่มเป็นรายการหลัก
                // ทำไม: เพื่อรองรับโครงสร้างคำถามแบบมีซับรายการภายใน panel
                const selectedPanel = state.elements.find(x => x.id === selectedId && x.type === 'paneldynamic');
                if (selectedPanel) {
                    addChildElement(selectedPanel.id, type);
                } else {
                    addElement(type);
                }
                
                // บนมือถือ: ปิดแถบเครื่องมือหลังเพิ่ม เพื่อให้พื้นที่ canvas กว้างขึ้น
                if (window.innerWidth < 1024) {
                    const toolboxSidebar = document.getElementById('toolboxSidebar');
                    if (toolboxSidebar) {
                        toolboxSidebar.classList.add('hidden');
                        toolboxSidebar.classList.remove('flex');
                    }
                }
                
                // เลื่อนหน้าไปยังองค์ประกอบที่เพิ่มใหม่เพื่อให้ผู้ใช้เห็นทันที
                setTimeout(() => {
                    const dropZone = document.getElementById('dropZone');
                    if (dropZone && dropZone.lastElementChild) {
                        dropZone.lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }, 100);
            }
        });
    });

    // คำนวนตำแหน่งที่จะวาง (index) โดยอิงตำแหน่ง Y ของเมาส์เทียบกับการ์ดคำถาม
    // คืออะไร: หาดัชนีที่สอดคล้องกับตำแหน่งที่ผู้ใช้ต้องการแทรกองค์ประกอบ
    // ทำไม: เพื่อให้การวางลงในตำแหน่งที่ผู้ใช้ตั้งใจ (ก่อน/หลังการ์ดที่ต้องการ)
    function getDropIndexFromEvent(e) {
        const cards = Array.from(dropZone.querySelectorAll('.canvas-element'));
        if (cards.length === 0) return 0;
        for (let i = 0; i < cards.length; i++) {
            const rect = cards[i].getBoundingClientRect();
            const midY = rect.top + rect.height / 2;
            if (e.clientY < midY) return i;
        }
        return cards.length;
    }

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('bg-blue-50/50');
        // แสดงตัวชี้ตำแหน่งการแทรก (ตัวเลือกเสริม)
        const idx = getDropIndexFromEvent(e);
        dropZone.dataset.insertIndex = String(idx);
    });

    dropZone.addEventListener('dragleave', (e) => {
        // ลบพื้นหลังเฉพาะเมื่อออกจาก dropZone จริง ๆ (ไม่ลบเมื่อย้ายไปยังลูกของ dropZone)
        if (!dropZone.contains(e.relatedTarget)) {
            dropZone.classList.remove('bg-blue-50/50');
            delete dropZone.dataset.insertIndex;
        }
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('bg-blue-50/50');
        const insertAt = typeof dropZone.dataset.insertIndex !== 'undefined' ? parseInt(dropZone.dataset.insertIndex, 10) : undefined;
        delete dropZone.dataset.insertIndex;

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

    // สร้าง id แบบสุ่มสำหรับองค์ประกอบใน canvas
    function uid() {
        return 'q_' + Math.random().toString(36).substr(2, 9);
    }

    // แปลงลิงก์ YouTube ให้เป็น URL แบบ embed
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

    // ทำสำเนา template elements และสุ่ม id ใหม่ให้แต่ละชิ้น
    // คืออะไร: ใช้เมื่อคัดลอก template ของ panel เพื่อไม่ให้ id ซ้ำกัน
    // ทำไม: ป้องกันปัญหา id ซ้ำที่อาจทำให้การเลือก/แก้ไขสับสน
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

    // ค้นหาองค์ประกอบแบบรีเคอร์ซีฟตาม id
    // คืออะไร: เดินโครงสร้าง state.elements และ templateElements เพื่อหา element ที่ต้องการ
    // ทำไม: จำเป็นเมื่อต้องการเข้าถึงหรือแก้ไของค์ประกอบที่อาจอยู่ในซับลิสต์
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
