{{--
/**
 * ===========================================================================================
 * ไฟล์: render-helpers.blade.php
 * ===========================================================================================
 * คืออะไร: ฟังก์ชันช่วยสร้าง HTML สำหรับแสดงตัวอย่าง element บน canvas
 * 
 * ทำไมต้องมี: แยกโค้ดการสร้าง HTML ออกมาเพื่อ:
 *              - ใช้ซ้ำได้ทั้ง element หลักและ element ใน panel
 *              - ลดความซับซ้อนของไฟล์อื่น
 *              - ง่ายต่อการแก้ไขรูปแบบการแสดงผล
 * 
 * มาจากไหน: ถูกเรียกจาก element-operations.blade.php และ child-panel-helpers.blade.php
 * 
 * ฟังก์ชันหลัก:
 *    - renderChildPreview(c, displayNum, parentId): สร้าง HTML ของ element ย่อย
 *    - renderPanelHTML(panel, prefix): สร้าง HTML ของ Panel Dynamic ทั้งก้อน
 * 
 * รองรับ Element Types:
 *    - text, textarea, select, multiselect
 *    - radio, checkbox, rating, slider
 *    - boolean, file, image, video, ranking
 */
--}}

<script>
    // ===========================================================================================
    // ส่วนที่ 1: renderChildPreview - สร้าง HTML ของ element ย่อย
    // ===========================================================================================
    
    /**
     * สร้าง HTML ของ element ย่อย (ใช้ภายใน panel)
     * @param c - object element ที่จะ render
     * @param displayNum - หมายเลขที่ใช้แสดง badge (เช่น 1.1, 1.2)
     * @param parentId - id ของ panel ที่เป็น parent
     * @returns string HTML
     */
    function renderChildPreview(c, displayNum, parentId) {
        if (!c) return '';
        var s = '';
        var childBadge = c.displayOnly ? '' :
            `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${displayNum}</span>`;
        s +=
            `<div class="canvas-element p-6 bg-white rounded-lg border cursor-pointer relative group hover:shadow-md ${selectedId === c.id ? 'selected border-blue-600 ring-1 ring-blue-200' : 'border-gray-200'}" data-child-id="${c.id}" onclick="(function(ev){ ev.stopPropagation(); selectElement('${c.id}'); }).call(this,event)">`;
        s +=
            `<div class="flex justify-between items-start mb-3"><div class="flex items-center gap-3">${childBadge}<div class="text-sm text-gray-700 truncate">${c.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'}</div></div><div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">`;
        // Move Up
        if (parentId) s +=
            `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="(function(ev){ ev.stopPropagation(); moveChild('${parentId}','${c.id}','up', ev); }).call(this,event)">&#9650;</button>`;
        else s += `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up">&#9650;</button>`;
        // Move Down
        if (parentId) s +=
            `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="(function(ev){ ev.stopPropagation(); moveChild('${parentId}','${c.id}','down', ev); }).call(this,event)">&#9660;</button>`;
        else s += `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down">&#9660;</button>`;
        // Duplicate
        if (parentId) s +=
            `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate" onclick="(function(ev){ ev.stopPropagation(); duplicateChildElement('${parentId}','${c.id}', ev); }).call(this,event)"><i data-lucide="copy" class="w-4 h-4"></i></button>`;
        else s +=
            `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate"><i data-lucide="copy" class="w-4 h-4"></i></button>`;
        // Delete
        if (parentId) s +=
            `<button class="p-1 hover:bg-red-50 rounded text-red-500" title="Delete" onclick="(function(ev){ ev.stopPropagation(); deleteChildElement('${parentId}','${c.id}', ev); }).call(this,event)"><i data-lucide="trash-2" class="w-4 h-4"></i></button>`;
        else s +=
            `<button class="p-1 hover:bg-red-50 rounded text-red-500" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>`;
        s += `</div></div>`;
        // แสดงตัวอย่าง input ตามชนิด โดยไม่อนุญาตให้ผู้ใช้โต้ตอบ (disabled)
        s += `<div class="pl-4 pointer-events-none opacity-80">`;
        if (c.type === 'text') s +=
            `<input type="text" class="w-full border-b border-gray-300 py-2 bg-transparent text-gray-600 placeholder-gray-300" placeholder="${c.placeholder||'คำตอบของคุณ...'}" disabled>`;
        else if (c.type === 'textarea') s +=
            `<textarea class="w-full border border-gray-300 rounded-md p-3 bg-gray-50 text-gray-600 placeholder-gray-300" rows="3" placeholder="${c.placeholder||'คำตอบของคุณ...'}" disabled></textarea>`;
        else if (c.type === 'select') s +=
            `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" disabled><option>กรุณาเลือก...</option></select><i data-lucide="chevron-down" class="absolute right-3 top-3 w-4 h-4 text-gray-400"></i></div>`;
        else if (c.type === 'multiselect') s +=
            `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" multiple disabled><option>ตัวเลือก 1</option><option>ตัวเลือก 2</option></select></div>`;
        else if (c.type === 'radio') {
            s += `<div class="space-y-3">`;
            (c.options || []).forEach(function(opt) {
                s +=
                    `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded-full border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
            });
            s += `</div>`;
        } else if (c.type === 'checkbox') {
            s += `<div class="space-y-3">`;
            (c.options || []).forEach(function(opt) {
                s +=
                    `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
            });
            s += `</div>`;
        } else if (c.type === 'rating') {
            s += `<div class="flex items-center justify-center gap-3">`;
            var startVal = c.start || 1;
            var maxVal = c.max || (startVal + 4);
            for (var i = startVal; i <= maxVal; i++) {
                s +=
                    `<div class="px-1"><div class="w-12 h-12 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 font-medium">${i}</div></div>`;
            }
            s += `</div>`;
        } else if (c.type === 'slider') s +=
            `<div class="w-full pt-4 pb-2"><div class="h-2 bg-gray-200 rounded-full relative"><div class="absolute left-1/2 w-4 h-4 bg-blue-600 rounded-full -top-1 border-2 border-white shadow"></div></div><div class="flex justify-between text-xs text-gray-400 mt-2"><span>${c.min||0}</span><span>${c.max||100}</span></div></div>`;
        else if (c.type === 'boolean') s +=
            `<div class="flex items-center gap-6"><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${c.trueLabel||'ใช่'}</span></label><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${c.falseLabel||'ไม่ใช่'}</span></label></div>`;
        else if (c.type === 'file') s +=
            `<div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-400 bg-gray-50"><i data-lucide="upload-cloud" class="w-8 h-8 mb-2"></i><span>ลากไฟล์มาวาง หรือ คลิกเพื่ออัปโหลด</span></div>`;
        else if (c.type === 'image') {
            if (c.options && c.options.length) {
                var si = `<div class="grid grid-cols-3 gap-4">`;
                c.options.forEach(function(src) {
                    si +=
                        `<div class="aspect-video bg-gray-100 rounded border border-gray-200 overflow-hidden"><img src="${src}" class="w-full h-full object-cover"/></div>`;
                });
                si += `</div>`;
                s += si;
            } else s +=
                `<div class="grid grid-cols-3 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
        } else if (c.type === 'video') {
            const emb = toYouTubeEmbed(c.videoUrl || '');
            if (emb) s +=
                `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>`;
            else s +=
                `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
        } else if (c.type === 'ranking') {
            s += `<div class="space-y-2">`;
            (c.options || ['Item A', 'Item B', 'Item C']).forEach(function(opt) {
                s +=
                    `<div class="flex items-center gap-3 p-3 bg-gray-50 border border-gray-200 rounded"><i data-lucide="grip-vertical" class="w-4 h-4 text-gray-400"></i><span class="text-gray-600">${opt}</span></div>`;
            });
            s += `</div>`;
        }
        s += `</div></div>`;
        return s;
    }

    /*
     * สร้าง HTML ของ panel ทั้งก้อน (top-level หรือ nested)
     * - `panel`: object paneldynamic
     * - `prefix`: หมายเลข prefix สำหรับแสดงลำดับ (เช่น 1, 1.1, 1.2)
     * - อาร์กิวเมนต์ที่สาม (parentArg) จะถูกส่งเมื่อเป็น panel ย่อย เพื่อผูกปุ่ม move/duplicate/delete ให้เรียก moveChild/duplicateChildElement
     *
     * ทำไมต้องแยกเป็นฟังก์ชัน: เพื่อให้สามารถเรียกใช้ซ้ำสำหรับ nested panels และคำนวณ prefix ได้ถูกต้อง
     */
    function renderPanelHTML(panel, prefix) {
        var html = '';
        html +=
            `<div class="canvas-element p-6 bg-white rounded-lg border cursor-pointer relative group hover:shadow-md ${selectedId === panel.id ? 'selected border-blue-600 ring-1 ring-blue-200' : 'border-gray-200'}" data-panel-id="${panel.id}" onclick="(function(ev){ ev.stopPropagation(); selectElement('${panel.id}'); }).call(this,event)">`;
        html +=
            `<div class="flex justify-between items-start mb-4"><div class="flex items-center gap-3"><span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${prefix}</span><h4 class="font-medium text-gray-800 text-lg whitespace-nowrap overflow-hidden truncate">${panel.label} ${panel.required ? '<span class="text-red-500">*</span>' : ''}</h4></div><div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">`;
        var parentArg = typeof arguments[2] !== 'undefined' ? arguments[2] : null;
        if (parentArg) {
            html +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="(function(ev){ ev.stopPropagation(); moveChild('${parentArg}','${panel.id}','up', ev); }).call(this,event)">&#9650;</button>`;
            html +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="(function(ev){ ev.stopPropagation(); moveChild('${parentArg}','${panel.id}','down', ev); }).call(this,event)">&#9660;</button>`;
            html +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate" onclick="(function(ev){ ev.stopPropagation(); duplicateChildElement('${parentArg}','${panel.id}', ev); }).call(this,event)"><i data-lucide="copy" class="w-4 h-4"></i></button>`;
            html +=
                `<button class="p-1 hover:bg-red-50 rounded text-red-500" title="Delete" onclick="(function(ev){ ev.stopPropagation(); deleteChildElement('${parentArg}','${panel.id}', ev); }).call(this,event)"><i data-lucide="trash-2" class="w-4 h-4"></i></button>`;
        } else {
            html +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${panel.id}','up', event)">&#9650;</button>`;
            html +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${panel.id}','down', event)">&#9660;</button>`;
            html +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate" onclick="duplicateElement('${panel.id}', event)"><i data-lucide="copy" class="w-4 h-4"></i></button>`;
            html +=
                `<button class="p-1 hover:bg-red-50 rounded text-red-500" title="Delete" onclick="deleteElement('${panel.id}', event)"><i data-lucide="trash-2" class="w-4 h-4"></i></button>`;
        }
        html += `</div></div>`;
        html += `<div class="pl-0 pointer-events-auto space-y-3">`;
        const instances = panel.panelCount || 1;
        for (var pi = 0; pi < instances; pi++) {
            html += `<div class="mt-2 p-0 bg-gray-50 rounded border border-gray-100">`;
            html +=
                `<div class="flex items-center justify-between text-sm text-gray-600 mb-2"><div>ชุดที่ ${pi + 1}</div></div>`;
            html += `<div class="space-y-2">`;
            html += (panel.templateElements || []).map(function(c, ci) {
                var childIndex = (panel.templateElements || []).slice(0, ci + 1).filter(function(x) {
                    return !x.isHeading;
                }).length;
                var pref = prefix + '.' + childIndex;
                if (c.type === 'paneldynamic') return renderPanelHTML(c, pref, panel.id);
                return renderChildPreview(c, pref, panel.id);
            }).join('');
            html += `</div>`;
            html += `</div>`;
        }
        html +=
            `<div class="mt-3 p-3 border-dashed border-2 border-gray-100 rounded text-center text-sm text-gray-500" data-panel-drop="${panel.id}" ondragover="event.preventDefault(); this.classList.add('ring-2','ring-blue-300');" ondragleave="this.classList.remove('ring-2','ring-blue-300');" ondrop="(function(ev){ ev.preventDefault(); ev.stopPropagation(); this.classList.remove('ring-2','ring-blue-300'); const moved = ev.dataTransfer.getData('move-card'); if (moved) { moveCardToPanel(moved, '${panel.id}'); return } const type = ev.dataTransfer.getData('type'); if (type) addChildElement('${panel.id}', type); }).call(this,event)">ลากเครื่องมือจากกล่องเครื่องมือมาวางที่นี่ เพื่อเพิ่มเป็นคำถามย่อยในชุด</div>`;
        html += `</div>`;
        html += `</div>`;
        return html;
    }
</script>
