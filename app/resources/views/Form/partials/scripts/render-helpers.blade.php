{{--
/**
 * ===========================================================================================
 * ไฟล์: render-helpers.blade.php
 * ===========================================================================================
 * คืออะไร: ฟังก์ชันช่วยสร้าง HTML สำหรับแสดงผล element บน canvas
 *
 * ทำไมต้องมี: เมื่อสร้างหรือแก้ไขคำถาม ต้องมีตัวช่วยสร้าง HTML preview
 *            ที่แสดงให้ผู้สร้างเห็นว่าคำถามจะหน้าตาเป็นอย่างไร
 *
 * มาจากไหน: ถูกเรียกใช้ (include) ใน Create-survey.blade.php
 *            ทำงานร่วมกับ element-operations.blade.php (render() เรียกใช้)
 *
 * ฟังก์ชันหลัก:
 *    - renderChildPreview(c, displayNum, parentId): สร้าง HTML สำหรับ element ย่อยใน panel
 *    - renderPanelHTML(panel, prefix, parentArg): สร้าง HTML สำหรับ paneldynamic ทั้งก้อน
 *
 * การใช้งาน:
 *    - เรียกจาก render() เมื่อต้องแสดง panel และ children
 *    - รองรับการซ้อน panel (nested panels)
 *    - แสดง preview ที่ไม่สามารถโต้ตอบได้ (disabled)
 */
--}}
<script>
    /*
     * ===========================================================================================
     * ส่วนที่ 1: renderChildPreview - สร้าง HTML สำหรับ element ย่อยใน panel
     * ===========================================================================================
     * คืออะไร: สร้าง HTML แสดงตัวอย่าง element ที่อยู่ภายใน panel
     * 
     * ทำไมต้องมี: element ใน panel ต้องแสดงปุ่มควบคุมต่างกัน (moveChild แทน moveCard)
     *            และต้องแสดงหมายเลขลำดับแบบซ้อน เช่น 1.1, 1.2, 2.1
     * 
     * พารามิเตอร์:
     *    - c: object ของ element ย่อย
     *    - displayNum: หมายเลขแสดง เช่น "1.1", "1.2"
     *    - parentId: id ของ panel ที่เป็นแม่ (ใช้ผูกปุ่มควบคุม)
     * 
     * คืนค่า: string HTML ที่พร้อมใส่ใน DOM
     */
    function renderChildPreview(c, displayNum, parentId) {
        if (!c) return '';
        var s = '';
        
        /*
         * ส่วน 1.1: สร้าง Badge หมายเลข
         * คืออะไร: วงกลมแสดงหมายเลขคำถาม เช่น "1.1", "1.2"
         * ทำไม: ให้ผู้สร้างเห็นลำดับของคำถามย่อยใน panel
         * เงื่อนไข: ไม่แสดง badge สำหรับ element ที่เป็นแค่แสดง (displayOnly)
         */
        var childBadge = c.displayOnly ? '' :
            `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${displayNum}</span>`;
        
        /*
         * ส่วน 1.2: สร้าง Card Container
         * คืออะไร: กล่องหลักของคำถามย่อย
         * มีอะไร: กรอบ, พื้นหลังขาว, เส้นขอบโค้งมน, hover effect
         * ทำไม onclick: เมื่อคลิกจะเลือก element นี้เพื่อแก้ไขใน Properties panel
         */
        s +=
            `<div class="canvas-element p-6 rounded-lg border cursor-pointer relative group hover:shadow-md border-gray-200 ${selectedId === c.id ? 'selected' : ''}" data-child-id="${c.id}" data-parent-id="${parentId}" style="background-color: var(--color-secondary); ${selectedId === c.id ? 'border-color: var(--color-third); box-shadow: 0 0 0 1px var(--color-third);' : ''}" onclick="(function(ev){ ev.stopPropagation(); selectElement('${c.id}'); }).call(this,event)">`;
        
        /*
         * ส่วน 1.3: Header และปุ่มควบคุม
         * คืออะไร: ส่วนหัวของการ์ด ประกอบด้วย:
         *    - Badge + Label: ด้านซ้าย
         *    - ปุ่มควบคุม: ด้านขวา (แสดงเมื่อ hover)
         *
         * ปุ่มควบคุม:
         *    - Move Up/Down: เลื่อนตำแหน่งขึ้น/ลง (เรียก moveChild)
         *    - Duplicate: คัดลอก (เรียก duplicateChildElement)
         *    - Delete: ลบ (เรียก deleteChildElement)
         */
        var headerText = (c && c.type === 'textblock') ? '<span class="text-gray-500 italic">ข้อความ</span>' : (c.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>');
        s +=
            `<div class="flex justify-between items-start mb-3"><div class="flex items-start gap-3 min-w-0">${childBadge}<div class="text-sm text-gray-700 flex-1 min-w-0 break-words whitespace-normal [overflow-wrap:anywhere]">${headerText}</div></div><div class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition flex gap-2 items-center"><i data-lucide="grip-vertical" class="drag-handle-child w-4 h-4 text-gray-400 cursor-grab" title="ลากเพื่อจัดตำแหน่ง"></i>`;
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

        if (c.placeholder) {
            s += `<p class="pl-9 text-sm text-gray-500 mb-3 break-words whitespace-pre-line [overflow-wrap:anywhere]">${formatMultiline(c.placeholder)}</p>`;
        }

        if (c.type === 'textblock') {
            s += `<div class="pl-9 text-sm text-gray-700 leading-relaxed break-words whitespace-pre-line [overflow-wrap:anywhere]">${c.label ? formatMultiline(c.label) : '<span class="text-gray-400 italic">ข้อความ</span>'}</div>`;
            s += `</div>`;
            return s;
        }
        
        /*
         * ส่วน 1.4: Preview Content - แสดงตัวอย่าง input ตาม type
         * คืออะไร: แสดง UI ตัวอย่างของแต่ละ type (ไม่สามารถโต้ตอบได้)
         * ทำไม: ให้ผู้สร้างเห็นตัวอย่างคำถามก่อนบันทึก
         * เงื่อนไข: pointer-events-none ป้องกันการคลิก/พิมพ์ใน preview
         *
         * รองรับ types:
         *    - text, textarea: ช่องพิมพ์
         *    - select, multiselect: dropdown
         *    - radio, checkbox: ตัวเลือก
         *    - rating: ปุ่มคะแนน
         *    - slider: แถบเลื่อน
         *    - boolean: ใช่/ไม่ใช่
         *    - file: อัปโหลดไฟล์
         *    - image: แสดงรูปภาพ
         *    - video: แสดง YouTube embed
         *    - ranking: ลากจัดลำดับ
         */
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
            `<div class="w-full pt-4 pb-2"><div class="h-2 bg-gray-200 rounded-full relative"><div class="absolute left-1/2 w-4 h-4 rounded-full -top-1 border-2 border-white shadow" style="background-color: var(--color-primary);"></div></div><div class="flex justify-between text-xs text-gray-400 mt-2"><span>${c.min||0}</span><span>${c.max||100}</span></div></div>`;
        else if (c.type === 'boolean') s +=
            `<div class="flex items-center gap-6"><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${c.trueLabel||'ใช่'}</span></label><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${c.falseLabel||'ไม่ใช่'}</span></label></div>`;
        else if (c.type === 'file') s +=
            `<div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-400 bg-gray-50"><i data-lucide="upload-cloud" class="w-8 h-8 mb-2"></i><span>ลากไฟล์มาวาง หรือ คลิกเพื่ออัปโหลด</span></div>`;
        else if (c.type === 'image' || c.type === 'image_display') {
            // Logic for Width, Height, Columns and Fit
            var wStyle = c.imageWidth ? `width:${c.imageWidth}px;` : ''; 
            var hStyle = c.imageHeight ? `height:${c.imageHeight}px;` : '';
            var containerStyle = wStyle + hStyle;
            
            // Determine grid columns
            var gridColsClass = 'grid-cols-2 md:grid-cols-3'; // default
            if (c.imageCols) {
                gridColsClass = `grid-cols-${c.imageCols}`;
            }
            
            // Aspect ratio: use only if no width AND no height specified
            var aspectClass = (!c.imageWidth && !c.imageHeight) ? 'aspect-video' : '';
            
            // Image dimensions: use h-full only if container has height, otherwise use h-auto
            var imgHeightClass = c.imageHeight ? 'h-full' : 'h-auto';
            
            var fitClass = c.imageFit ? `object-${c.imageFit}` : 'object-cover';

            if (c.options && c.options.length) {
                var si = `<div class="grid ${gridColsClass} gap-4">`;
                c.options.forEach(function(src) {
                    si +=
                        `<div class="${aspectClass} bg-gray-100 rounded border border-gray-200 overflow-hidden relative group" style="${containerStyle}">
                            <img src="${src}" class="w-full ${imgHeightClass} ${fitClass}" onerror="this.src='https://placehold.co/600x400?text=Error'; this.classList.add('opacity-50');"/>
                         </div>`;
                });
                si += `</div>`;
                s += si;
            } else s +=
                `<div class="grid ${gridColsClass} gap-4"><div class="${aspectClass} bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400" style="${containerStyle}"><i data-lucide="image" class="w-6 h-6"></i></div><div class="${aspectClass} bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400" style="${containerStyle}"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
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
     * ===========================================================================================
     * ส่วนที่ 2: renderPanelHTML - สร้าง HTML สำหรับ Panel Dynamic
     * ===========================================================================================
     * คืออะไร: สร้าง HTML ของ panel ทั้งก้อน (รวม children)
     * 
     * ทำไมต้องมี: panel มีโครงสร้างซับซ้อน ต้องแสดง:
     *    - Header ของ panel
     *    - Children (templateElements) ในแต่ละ instance
     *    - Drop zone สำหรับเพิ่ม child ใหม่
     * 
     * พารามิเตอร์:
     *    - panel: object ของ paneldynamic
     *    - prefix: หมายเลขแสดง เช่น "1", "2"
     *    - parentArg (optional): id ของ panel แม่ (ถ้าเป็น nested panel)
     * 
     * คืนค่า: string HTML ที่พร้อมใส่ใน DOM
     */
    function renderPanelHTML(panel, prefix) {
        var html = '';
        
        /*
         * ส่วน 2.1: Panel Card Container
         * คืออะไร: กล่องหลักของ panel
         * มี: กรอบ, พื้นหลัง, hover effect, onclick สำหรับเลือก
         */
        html +=
            `<div class="canvas-element p-6 rounded-lg border cursor-pointer relative group hover:shadow-md border-gray-200 ${selectedId === panel.id ? 'selected' : ''}" data-panel-id="${panel.id}" style="background-color: var(--color-secondary); ${selectedId === panel.id ? 'border-color: var(--color-third); box-shadow: 0 0 0 1px var(--color-third);' : ''}" onclick="(function(ev){ ev.stopPropagation(); selectElement('${panel.id}'); }).call(this,event)">`;
        
        /*
         * ส่วน 2.2: Panel Header
         * คืออะไร: Badge + Label + ปุ่มควบคุม
         * เงื่อนไข: ถ้ามี parentArg จะใช้ปุ่ม moveChild, ถ้าไม่มีจะใช้ปุ่ม moveCard
         */
        html +=
            `<div class="flex justify-between items-start mb-4"><div class="flex items-start gap-3 min-w-0"><span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500 flex-shrink-0">${prefix}</span><h4 class="font-medium text-gray-800 text-lg flex-1 min-w-0 break-words whitespace-normal [overflow-wrap:anywhere]">${panel.label} ${panel.required ? '<span class="text-red-500">*</span>' : ''}</h4></div><div class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition flex gap-2 items-center">`;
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
        
        /*
         * ส่วน 2.3: Panel Instances - แสดงชุดคำถามย่อยตาม panelCount
         * คืออะไร: แสดง template (คำถามย่อย) ซ้ำตามจำนวนชุด
         * ทำไม: ถ้า panelCount = 2 จะแสดง "ชุดที่ 1" และ "ชุดที่ 2"
         */
        html += `<div class="pl-0 pointer-events-auto space-y-3">`;
        const instances = panel.panelCount || 1;  // จำนวนชุดที่ต้องแสดง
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
        
        /*
         * ส่วน 2.4: Drop Zone - พื้นที่รับการลากเพื่อเพิ่ม child
         * คืออะไร: พื้นที่เส้นประสำหรับลากคำถามใหม่มาใส่ใน panel
         * ทำไม: รองรับทั้งการย้าย element และการเพิ่มใหม่จาก toolbox
         */
        html +=
            `<div class="mt-3 p-3 border-dashed border-2 border-gray-100 rounded text-center text-sm text-gray-500" data-panel-drop="${panel.id}" ondragover="event.preventDefault(); this.classList.add('ring-2','ring-blue-300');" ondragleave="this.classList.remove('ring-2','ring-blue-300');" ondrop="(function(ev){ ev.preventDefault(); ev.stopPropagation(); this.classList.remove('ring-2','ring-blue-300'); const moved = ev.dataTransfer.getData('move-card'); if (moved) { moveCardToPanel(moved, '${panel.id}'); return; } const type = ev.dataTransfer.getData('type'); if (type) addChildElement('${panel.id}', type); }).call(this,event)">ลากเครื่องมือจากกล่องเครื่องมือมาวางที่นี่ เพื่อเพิ่มเป็นคำถามย่อยในชุด</div>`;
        html += `</div>`;
        html += `</div>`;
        return html;
    }
</script>
