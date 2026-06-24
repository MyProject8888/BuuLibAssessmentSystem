/* ════════════════════════════════════════════════════════════════════════
 * SUBDASHBOARD — สคริปต์ฝั่งหน้าเว็บของหน้า "แบบประเมินรายฟอร์ม"
 * (เดิมเป็น inline <script> ใน Subdashboard.blade.php — ย้ายออกมาเพื่อให้ไฟล์เล็กลง)
 *
 * ต้องมี window.SUBDASH_CONFIG (ฉีดจาก blade) = { graphUrl, startInput, endInput, hasForm }
 * และต้องมี window.ApexCharts (bundle จาก app.js)
 *
 * ── ภาพรวม FLOW การทำงาน ────────────────────────────────────────────────
 *   [1] โหลดหน้า → loadQuestions() ดึงรายการคำถามจาก graph API
 *   [2] ผู้ใช้คลิก "Tool Type card" → initToolCards() กรองคำถามตามชนิด
 *   [3] renderContent() → renderQuestionList() แสดงคำถามเป็นรายการให้ "ติ๊กเลือก"
 *   [4] ผู้ใช้กด "ดูผลลัพธ์" → เปิดส่วนผลลัพธ์ แล้ว renderResults() ตามโหมด
 *         • Group → กราฟ Stacked Bar (แนวตั้ง) รวมทุกข้อ — ต้อง type/จำนวนตัวเลือกตรงกัน
 *         • List  → กราฟรายข้อ (donut / bar ตามชนิด Tool)
 *   [5] ปุ่ม Group/List ที่ส่วนหัว = สลับ "วิธีแสดงผลลัพธ์" (re-render ทันทีถ้าเปิดอยู่)
 * ════════════════════════════════════════════════════════════════════════ */
(function () {
'use strict';

// ─── Config (ฉีดจาก blade ผ่าน window.SUBDASH_CONFIG) ─────────────────────
const CONFIG      = window.SUBDASH_CONFIG ?? {};
const GRAPH_URL   = CONFIG.graphUrl   ?? '';
const START_INPUT = CONFIG.startInput ?? '';
const END_INPUT   = CONFIG.endInput   ?? '';

// ─── Tool-type colour map (mirrors blade) ────────────────────────────────
const TYPE_META = {
    radio:      { label: 'Radio',    color: '#3b82f6', types: ['radio'] },
    rating:     { label: 'Rating',   color: '#8b5cf6', types: ['rating'] },
    boolean:    { label: 'Yes/No',   color: '#ef4444', types: ['boolean'] },
    checkbox:   { label: 'Checkbox', color: '#10b981', types: ['checkbox'] },
    select:     { label: 'Dropdown', color: '#6366f1', types: ['select','multiselect'] },
    multiselect:{ label: 'Dropdown', color: '#6366f1', types: ['select','multiselect'] },
    ranking:    { label: 'Ranking',  color: '#f59e0b', types: ['ranking'] },
    text:       { label: 'Text',     color: '#14b8a6', types: ['text','textarea'] },
};
// Reverse map: raw type string → tool-card key
const TYPE_TO_KEY = {
    radio:'radio', rating:'rating', boolean:'boolean',
    checkbox:'checkbox', select:'select', multiselect:'select', ranking:'ranking',
    text:'text', textarea:'text'
};
// คำถามชนิดข้อความอิสระ — แสดงเป็นรายการคำตอบ + กราฟความถี่ (ไม่ใช่กราฟตัวเลือก)
function isTextType(t) { return t === 'text' || t === 'textarea'; }

// ─── State ───────────────────────────────────────────────────────────────
let allQuestions       = [];   // [{id,label,type,options,parentPanelId,page}]
let selectedKeys       = new Set();   // tool-type keys ที่เลือก (radio/rating/…)
let selectedQuestionIds= new Set();   // question id ที่ติ๊กไว้ในรายการหัวข้อ
let resultsMode        = 'group';   // วิธีแสดง "ผลลัพธ์": 'group'=Stacked Bar รวม | 'list'=กราฟรายข้อ
let ratingView         = 'table';   // sub-mode ของ Group เมื่อเลือก Rating ล้วน: 'table'|'stacked'|'pie'
let resultCharts       = [];        // ApexCharts instances ที่กำลังแสดงใน §4 (ไว้ destroy)
const chartDataCache   = {};        // questionId → {labels,data}  (กัน fetch ซ้ำ)

// ─── DOM refs ────────────────────────────────────────────────────────────
const emptyState     = document.getElementById('emptyState');
const contentLoading = document.getElementById('contentLoading');
const qGroupView     = document.getElementById('qGroupView');
const qListView      = document.getElementById('qListView');
const selectedCount  = document.getElementById('selectedCount');
const viewResultsBtn = document.getElementById('viewResultsBtn');
const resultsSection = document.getElementById('resultsSection');
const chartsContainer= document.getElementById('chartsContainer');
const resultsModeBadge = document.getElementById('resultsModeBadge');
const typeTagsRow    = document.getElementById('typeTagsRow');

// palette เดียวกับ tool-type cards เพื่อความสม่ำเสมอ
const PALETTE = ['#3b82f6','#8b5cf6','#ef4444','#10b981','#f59e0b','#06b6d4','#ec4899','#84cc16','#f97316','#6366f1'];

// ════════════════════════════════════════════════════════════════════════
// 1. LOAD QUESTIONS from graph API (on page load)
// ════════════════════════════════════════════════════════════════════════
async function loadQuestions() {
    showInlineLoading();
    try {
        const res  = await fetch(GRAPH_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const json = await res.json();
        allQuestions = json.questions ?? [];
    } catch (_) {
        allQuestions = [];
    }
    hideInlineLoading();

    // ── Pre-select tool types จาก URL parameter ?types=radio,checkbox ──
    // ส่งมาจาก dashboard เมื่อผู้ใช้เลือก type filter ก่อน click form
    const urlTypes = (new URLSearchParams(window.location.search).get('types') ?? '')
        .split(',').filter(Boolean);

    urlTypes.forEach(function (key) {
        const btn = document.querySelector('.tool-card[data-key="' + key + '"]:not([disabled])');
        if (btn && !selectedKeys.has(key)) {
            selectedKeys.add(key);
            activateCard(btn);
        }
    });

    renderContent();
    if (urlTypes.length > 0) renderTypeTags();
    window.hideLoading && window.hideLoading(); // dismiss page overlay
}

// ════════════════════════════════════════════════════════════════════════
// 2. TOOL-TYPE CARD TOGGLE
// ════════════════════════════════════════════════════════════════════════
function initToolCards() {
    document.querySelectorAll('.tool-card:not([disabled])').forEach(btn => {
        btn.addEventListener('click', function () {
            const key = this.dataset.key;
            if (selectedKeys.has(key)) {
                selectedKeys.delete(key);
                deactivateCard(this);
            } else {
                selectedKeys.add(key);
                activateCard(this);
            }
            renderContent();
            renderTypeTags();
            closeResults();
        });
    });
}

function activateCard(btn) {
    const color      = btn.dataset.color      ?? '#4361ee';
    const colorLight = btn.dataset.colorLight ?? '#eef2ff';
    btn.style.borderColor     = color;
    btn.style.backgroundColor = colorLight;
    const wrap = btn.querySelector('.tool-icon-wrap');
    if (wrap) wrap.style.backgroundColor = color;
    const svg  = btn.querySelector('.tool-icon-svg');
    if (svg)  svg.style.color = '#fff';
}

function deactivateCard(btn) {
    btn.style.borderColor     = '';
    btn.style.backgroundColor = '';
    const wrap = btn.querySelector('.tool-icon-wrap');
    if (wrap) wrap.style.backgroundColor = '';
    const svg  = btn.querySelector('.tool-icon-svg');
    if (svg)  svg.style.color = '';
}

// ════════════════════════════════════════════════════════════════════════
// 3. RENDER CONTENT — แสดง "รายการหัวข้อ" ให้ติ๊กเลือก (ใช้ร่วมทั้ง 2 โหมด)
//    ผู้ใช้เลือก tool type → ติ๊กหัวข้อที่ต้องการ → กด "ดูผลลัพธ์"
//    การแสดงผลลัพธ์ (Group=Stacked Bar / List=กราฟรายข้อ) อยู่ที่ §4-5
// ════════════════════════════════════════════════════════════════════════
function renderContent() {
    if (selectedKeys.size === 0) {
        clearGroupView();
        showEmptyState();
        return;
    }

    const wantedTypes = new Set();
    selectedKeys.forEach(k => (TYPE_META[k]?.types ?? []).forEach(t => wantedTypes.add(t)));
    const filtered = allQuestions.filter(q => wantedTypes.has(q.type));

    hideEmptyState();
    renderQuestionList(filtered);
}

// ── ล้างกล่องรายการหัวข้อ ─────────────────────────────────────────────────
function clearGroupView() {
    if (qGroupView) qGroupView.innerHTML = '';
}

// ════════════════════════════════════════════════════════════════════════
// 3.1  รายการหัวข้อ — แสดงคำถามเป็น "รายหัวข้อ" ให้ผู้ใช้ติ๊กเลือก
//      แต่ละแถว: checkbox · ชื่อหัวข้อ · หน้าที่ · จำนวนตัวเลือก · ป้ายชนิด
// ════════════════════════════════════════════════════════════════════════
function renderQuestionList(targets) {
    clearGroupView();
    qGroupView.classList.remove('hidden');
    qListView.classList.add('hidden');

    if (targets.length === 0) {
        qGroupView.innerHTML = '<p class="text-xs text-gray-400 text-center py-8">ไม่มีคำถามในประเภทที่เลือก</p>';
        updateSelection();
        return;
    }

    // ตัด id ที่ไม่อยู่ในรายการปัจจุบันออกจากการเลือก (กันค้างจาก type เดิม)
    const visibleIds = new Set(targets.map(q => String(q.id)));
    selectedQuestionIds.forEach(id => { if (!visibleIds.has(String(id))) selectedQuestionIds.delete(id); });

    const rows = targets.map(q => {
        const key       = TYPE_TO_KEY[q.type] ?? q.type;
        const color     = TYPE_META[key]?.color ?? '#6b7280';
        const typeLabel = TYPE_META[key]?.label ?? q.type;
        const optCount  = Array.isArray(q.options) ? q.options.length : 0;
        const page      = q.page ?? 1;
        const checked   = selectedQuestionIds.has(String(q.id)) ? 'checked' : '';
        return `
            <label class="q-row flex items-center gap-3 px-4 py-3 rounded-lg border border-gray-200
                          bg-white hover:bg-blue-50 cursor-pointer transition-colors">
                <input type="checkbox" class="q-check w-4 h-4 accent-blue-600 flex-shrink-0"
                       value="${esc(q.id)}" ${checked}>
                <span class="flex-1 min-w-0 text-sm font-medium text-gray-800 truncate">${esc(q.label)}</span>
                <span class="text-xs text-gray-400 flex-shrink-0">หน้าที่ : ${page}</span>
                ${isTextType(q.type) ? '' : `<span class="text-xs flex-shrink-0" style="color:#f59e0b;">(จำนวนตัวเลือก : ${optCount})</span>`}
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full text-white flex-shrink-0"
                      style="background:${color};">${typeLabel}</span>
            </label>`;
    }).join('');

    qGroupView.innerHTML = `
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-semibold text-gray-700">
                คำถามทั้งหมด (${targets.length} ข้อ)
            </span>
            <label class="inline-flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                <input type="checkbox" id="qSelectAll" class="w-4 h-4 accent-blue-600">
                เลือกทั้งหมด
            </label>
        </div>
        <div class="space-y-2">${rows}</div>`;

    // ── per-row checkbox ──
    qGroupView.querySelectorAll('.q-check').forEach(cb => {
        cb.addEventListener('change', function () {
            if (this.checked) selectedQuestionIds.add(this.value);
            else              selectedQuestionIds.delete(this.value);
            syncSelectAll(targets);
            updateSelection();
            closeResults();
        });
    });

    // ── select all ──
    const selectAll = document.getElementById('qSelectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            qGroupView.querySelectorAll('.q-check').forEach(cb => {
                cb.checked = selectAll.checked;
                if (selectAll.checked) selectedQuestionIds.add(cb.value);
                else                   selectedQuestionIds.delete(cb.value);
            });
            updateSelection();
            closeResults();
        });
    }

    syncSelectAll(targets);
    updateSelection();
}

// อัปเดตสถานะ checkbox "เลือกทั้งหมด" ให้ตรงกับการเลือกจริง
function syncSelectAll(targets) {
    const selectAll = document.getElementById('qSelectAll');
    if (!selectAll) return;
    const allChecked = targets.length > 0 && targets.every(q => selectedQuestionIds.has(String(q.id)));
    selectAll.checked = allChecked;
}

// อัปเดตตัวนับ + สถานะปุ่ม "ดูผลลัพธ์" (ปุ่มแสดงเสมอเมื่อมีรายการให้เลือก)
function updateSelection() {
    selectedCount.textContent = selectedQuestionIds.size;
    viewResultsBtn.classList.remove('hidden');
    viewResultsBtn.disabled = selectedQuestionIds.size === 0;
}

// ════════════════════════════════════════════════════════════════════════
// 4. VIEW TOGGLE  (Group / List)  — เลือก "วิธีแสดงผลลัพธ์"
//    มีปุ่ม 2 ชุด (ส่วนหัว + ส่วนผลลัพธ์) ใช้ data-view-mode ร่วมกัน
//    Group → กราฟ Stacked Bar รวมทุกข้อที่เลือก
//    List  → กราฟรายข้อ เลือกชนิดกราฟให้เหมาะกับ Tool ของแต่ละข้อ
//    ถ้ากำลังแสดงผลลัพธ์อยู่ การสลับโหมดจะ re-render ผลลัพธ์ใหม่ทันที
// ════════════════════════════════════════════════════════════════════════
function initViewToggle() {
    // ทุกปุ่มที่มี data-view-mode (ทั้งชุดส่วนหัวและส่วนผลลัพธ์)
    const toggleButtons = document.querySelectorAll('.view-toggle-btn');
    if (!toggleButtons.length) return;

    toggleButtons.forEach(btn => {
        btn.addEventListener('click', () => switchMode(btn.dataset.viewMode));
    });

    highlightActiveToggle();   // ไฮไลต์โหมดเริ่มต้น (group)
}

// สลับโหมด แล้ว (ถ้าผลลัพธ์เปิดอยู่) วาดใหม่
function switchMode(mode) {
    if (resultsMode === mode) return;
    resultsMode = mode;
    highlightActiveToggle();
    if (!resultsSection.classList.contains('hidden')) renderResults();
}

// ทาสีปุ่มทุกชุดให้ตรงกับโหมดปัจจุบัน
//   • ปุ่ม active   = พื้นหลังสีเหลือง (แบบปุ่ม "กลับ") ตัวอักษรเข้ม
//   • ปุ่ม inactive = พื้นหลังจาง ๆ ตามบริบท (dark = บนแถบสีเข้ม, light = บนพื้นขาว)
function highlightActiveToggle() {
    document.querySelectorAll('.view-toggle-btn').forEach(btn => {
        const isActive = btn.dataset.viewMode === resultsMode;
        if (isActive) {
            btn.style.background = 'var(--color-primary, #F5A623)';
            btn.style.color      = '#111';
        } else if (btn.dataset.viewCtx === 'light') {
            btn.style.background = '#f3f4f6';   // gray-100 (บนพื้นขาว)
            btn.style.color      = '#6b7280';   // gray-500
        } else {
            btn.style.background = 'rgba(255,255,255,0.18)';  // บนแถบสีเข้ม
            btn.style.color      = '#fff';
        }
    });
}

// ════════════════════════════════════════════════════════════════════════
// 5. RESULTS — แสดงกราฟผลลัพธ์ (ApexCharts)
// ════════════════════════════════════════════════════════════════════════
//
// ลำดับการทำงานเมื่อกด "ดูผลลัพธ์" (หรือสลับโหมด Group/List ขณะผลลัพธ์เปิดอยู่):
//   ขั้นที่ 1) ดึงหัวข้อที่ติ๊กเลือก                → getSelectedQuestions()
//   ขั้นที่ 2) ถ้าเป็นโหมด Group → ตรวจ "จำนวนตัวเลือกเท่ากันไหม"
//               • ไม่เท่ากัน → เด้ง popup เตือน + ปิดกล่องผลลัพธ์ (ไม่วาดกราฟ)
//               • เท่ากัน    → ไปวาดกราฟ Stacked Bar รวมทุกข้อ
//   ขั้นที่ 3) ถ้าเป็นโหมด List → วาดกราฟแยกทีละข้อ (donut/bar ตามชนิด Tool)
// ════════════════════════════════════════════════════════════════════════
function initResultsBtn() {
    viewResultsBtn.addEventListener('click', renderResults);
    document.getElementById('closeResultsBtn').addEventListener('click', closeResults);
    initOptionWarning();
}

// ดึงหัวข้อที่ผู้ใช้ติ๊กเลือกไว้ (กรองจากคำถามทั้งหมด)
function getSelectedQuestions() {
    return allQuestions.filter(q => selectedQuestionIds.has(String(q.id)));
}

// helper: จัดกลุ่ม array ตาม key → Map<key, item[]>
function groupBy(items, keyFn) {
    const map = new Map();
    items.forEach(it => {
        const k = keyFn(it);
        if (!map.has(k)) map.set(k, []);
        map.get(k).push(it);
    });
    return map;
}

// ตัวควบคุมหลัก: ตัดสินใจว่าจะวาดผลลัพธ์แบบไหน
function renderResults() {
    const selected = getSelectedQuestions();
    if (selected.length === 0) return;   // ยังไม่ได้เลือกอะไร → ไม่ต้องทำอะไร

    // ── โหมด List หรือมีคำถามชนิดข้อความ → แสดงรายข้อ ──
    //    (Text รวมเป็น Stacked Bar ไม่ได้ จึงบังคับให้แสดงรายข้อเสมอ)
    if (resultsMode === 'list' || selected.some(q => isTextType(q.type))) {
        openResultsSection();
        setResultsBadge();
        renderPerQuestionCharts(selected);
        return;
    }

    // ── โหมด Group: ต้องจำนวนตัวเลือกเท่ากันทุกข้อก่อน (ทั้ง Rating และทั่วไป) ──
    const check = validateGroupCombinable(selected);
    if (!check.ok) {
        closeResults();            // ปิดกล่องผลลัพธ์ ไม่ให้เหลือกล่องเปล่า
        showOptionWarning(check);  // เด้ง popup แจ้งเตือน
        return;
    }

    openResultsSection();
    // Rating ล้วน → ทูลบาร์ 3 ปุ่ม (ตาราง/Stacked/Pie) · ไม่งั้น → Stacked Bar
    if (isAllRating(selected)) {
        renderRatingGroup(selected);
    } else {
        setResultsBadge();
        renderGroupStacked(selected);
    }
}

// หัวข้อที่เลือก เป็น Rating ทั้งหมดไหม
function isAllRating(questions) {
    return questions.length > 0 && questions.every(q => q.type === 'rating');
}

// เปิดกล่องผลลัพธ์ (เลื่อนจอมาให้เห็นเฉพาะตอนเพิ่งเปิด)
function openResultsSection() {
    const wasHidden = resultsSection.classList.contains('hidden');
    resultsSection.classList.remove('hidden');
    if (wasHidden) resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// อัปเดตป้ายบอกโหมดที่ส่วนหัวผลลัพธ์
function setResultsBadge() {
    if (!resultsModeBadge) return;
    resultsModeBadge.textContent = resultsMode === 'group'
        ? 'รวม (Stacked Bar)' : 'รายข้อ';
}

function closeResults() {
    resultsSection.classList.add('hidden');
    destroyResultCharts();
    chartsContainer.innerHTML = '';
}

// destroy ApexCharts ทุกตัวที่กำลังแสดง
function destroyResultCharts() {
    resultCharts.forEach(c => { try { c.destroy(); } catch(_){} });
    resultCharts = [];
}

// สร้างกราฟใน host แล้วจำ instance ไว้ (เพื่อ destroy ตอนปิด/สลับโหมด)
function mountChart(host, opts) {
    const chart = new ApexCharts(host, opts);
    chart.render();
    resultCharts.push(chart);
}

// ── ดึงข้อมูลกราฟของคำถาม (มี cache กัน fetch ซ้ำ) → {labels,data} ─────────
async function getChartData(questionId) {
    if (chartDataCache[questionId]) return chartDataCache[questionId];
    try {
        const res  = await fetch(`${GRAPH_URL}?questionId=${encodeURIComponent(questionId)}`,
                                 { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const json = await res.json();
        const cd   = json.chart ?? {};
        const out  = { labels: cd.labels ?? [], data: cd.data ?? [],
                       responses: cd.responses ?? [], total: cd.total ?? 0 };
        chartDataCache[questionId] = out;
        return out;
    } catch (_) {
        return { labels: [], data: [], responses: [], total: 0 };
    }
}

// ── ค่าเฉลี่ยแบบถ่วงน้ำหนัก ของคำตอบ 1 ข้อ ───────────────────────────────
//   labels = ชื่อตัวเลือก, data = จำนวนครั้งที่เลือกแต่ละตัวเลือก
//   ค่าของตัวเลือก: ถ้า label เป็นตัวเลข (เช่น Rating 1–5) ใช้เลขนั้น
//   ถ้าไม่ใช่ตัวเลข ใช้ลำดับ (ตัวเลือกที่ 1,2,3,…) แทน
//   ค่าเฉลี่ย = Σ(ค่าตัวเลือก × จำนวนครั้ง) ÷ จำนวนครั้งทั้งหมด
function weightedMean(labels, data) {
    let total = 0, sum = 0;
    data.forEach((count, i) => {
        const num   = parseFloat(labels[i]);
        const value = isFinite(num) ? num : (i + 1);
        sum   += value * count;
        total += count;
    });
    return total > 0 ? sum / total : 0;
}

// ════════════════════════════════════════════════════════════════════════
// 5.1  GROUP MODE — Stacked Bar รวมทุกข้อที่เลือกในกราฟเดียว
//      เงื่อนไข: ทุกข้อต้องมี "จำนวนตัวเลือกเท่ากัน" (ตรวจใน renderResults แล้ว)
//      แนวคิด: 1 แท่ง = 1 คำถาม · แต่ละสีที่ซ้อนกัน = ตัวเลือกลำดับที่ 1,2,3,…
//      ค่าเฉลี่ยรายข้อ (weightedMean) แสดงเป็นป้ายบนยอดแท่งแต่ละข้อ
// ════════════════════════════════════════════════════════════════════════
async function renderGroupStacked(selected) {
    // หมายเหตุ: renderResults() ตรวจ "จำนวนตัวเลือกเท่ากัน" มาก่อนแล้ว
    // มาถึงตรงนี้ = รวมกราฟได้แน่นอน

    chartsContainer.innerHTML = loadingBox();
    destroyResultCharts();

    // ดึงข้อมูลคำตอบของทุกข้อที่เลือก (เก็บเฉพาะข้อที่มีคำตอบ)
    const qData = await fetchQuestionsData(selected);
    if (qData.length === 0) { chartsContainer.innerHTML = msgBox('ยังไม่มีคำตอบ'); return; }

    // กราฟ Stacked Bar แนวตั้ง (ค่าเฉลี่ยแสดงบนยอดแท่งใน drawStackedBar)
    chartsContainer.innerHTML = `
        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <div id="apex-group"></div>
        </div>`;
    drawStackedBar(document.getElementById('apex-group'), qData);
}

// ── ดึงข้อมูลกราฟของหลายข้อพร้อมกัน → [{q, labels, data}, …] (เฉพาะข้อที่มีคำตอบ) ──
async function fetchQuestionsData(questions) {
    const out = [];
    for (const q of questions) {
        const cd = await getChartData(q.id);
        if (cd.labels.length) out.push({ q, ...cd });
    }
    return out;
}

// ── วาด Stacked Bar แนวตั้งลงใน host (1 แท่ง = 1 คำถาม, สีซ้อน = ตัวเลือกที่ 1,2,3,…) ──
function drawStackedBar(host, qData) {
    if (!host) return;
    const optCount   = Math.max(...qData.map(d => d.labels.length));
    const series     = Array.from({ length: optCount }, (_, i) => ({
        name: `ตัวเลือกที่ ${i + 1}`,
        data: qData.map(d => d.data[i] ?? 0),
    }));
    const categories = qData.map(d => clip(d.q.label, 24));
    // ค่าเฉลี่ยถ่วงน้ำหนักของแต่ละข้อ — ใช้แสดงเป็นป้ายบนยอดแท่ง (ตัวเลข + %)
    const means      = qData.map(d => weightedMean(d.labels, d.data));

    const chart = new ApexCharts(host, {
        chart  : { type: 'bar', stacked: true, height: 420,
                   fontFamily: 'inherit', toolbar: { show: false } },
        series : series,
        colors : PALETTE.slice(0, optCount),
        // horizontal:false = แท่งแนวตั้ง · total.formatter = ป้าย "ค่าเฉลี่ย (%)" บนยอดแท่ง
        plotOptions: { bar: {
            horizontal: false, borderRadius: 4, columnWidth: '55%',
            dataLabels: { total: {
                enabled: true,
                // o.dataPointIndex = ลำดับแท่ง → ดึงค่าเฉลี่ยของข้อนั้น · % เทียบคะแนนเต็ม (optCount)
                formatter: (_total, o) => {
                    const m = means[o.dataPointIndex] ?? 0;
                    return `${m.toFixed(2)} (${(m / optCount * 100).toFixed(0)}%)`;
                },
                style: { fontSize: '12px', fontWeight: 700, color: '#374151' },
            }},
        }},
        dataLabels : { enabled: false },
        xaxis  : {
            categories,
            labels: { style: { fontSize: '12px' }, rotate: -25, rotateAlways: categories.length > 4, trim: true },
        },
        yaxis  : { labels: { formatter: (v) => Math.round(v) } },
        legend : { position: 'top', fontSize: '12px' },
        grid   : { borderColor: '#E5E7EB', strokeDashArray: 4 },
        tooltip: {
            // tooltip แสดง label จริงของตัวเลือกในข้อนั้น (ไม่ใช่ "ตัวเลือกที่ N")
            y: { formatter: (val, opts) => {
                const d = qData[opts.dataPointIndex];
                const realLabel = d?.labels[opts.seriesIndex] ?? '';
                return `${realLabel}: ${val} ครั้ง`;
            }}
        },
    });
    chart.render();
    resultCharts.push(chart);

    // อธิบายวิธีคำนวณค่าเฉลี่ย + % ใต้กราฟ
    host.insertAdjacentHTML('afterend', `
        <p class="text-xs text-gray-400 mt-3 leading-relaxed">
            * ตัวเลขบนยอดแท่ง = <b>ค่าเฉลี่ย</b> ของข้อนั้น และ <b>%</b> เทียบคะแนนเต็ม (${optCount})<br>
            ค่าเฉลี่ย = Σ(คะแนนตัวเลือก × จำนวนคนที่เลือก) ÷ จำนวนคนตอบ
            &nbsp;·&nbsp; % = (ค่าเฉลี่ย ÷ ${optCount}) × 100
        </p>`);
}

// ════════════════════════════════════════════════════════════════════════
// 5.1.1  RATING GROUP — เมื่อเลือก Rating ล้วน + อยู่โหมด Group
//         มีทูลบาร์ 3 ปุ่มให้เลือกวิธีแสดง:
//           • ตารางค่าเฉลี่ย  → N / ค่าเฉลี่ย / SD / แปลผล + แถวรวม
//           • กราฟ Stacked Bar → แท่งซ้อนรวมทุกข้อ + ค่าเฉลี่ยรวม
//           • Pie รายข้อ       → โดนัทการกระจายคำตอบของแต่ละข้อ
// ════════════════════════════════════════════════════════════════════════
async function renderRatingGroup(selected) {
    destroyResultCharts();
    // ทูลบาร์ 3 ปุ่ม (อยู่นอก #rating-body จึงไม่ถูกล้างตอนสลับ sub-mode)
    chartsContainer.innerHTML = `
        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm mb-4">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-sm font-medium text-gray-500 mr-1">แสดงผลแบบ</span>
                ${ratingTabBtnHTML('table',   'ตารางค่าเฉลี่ย')}
                ${ratingTabBtnHTML('stacked', 'กราฟ Stacked Bar')}
                ${ratingTabBtnHTML('pie',     'Pie รายข้อ')}
            </div>
        </div>
        <div id="rating-body"></div>`;

    chartsContainer.querySelectorAll('.rating-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            ratingView = btn.dataset.ratingView;
            highlightRatingTabs();
            renderRatingBody(selected);
        });
    });

    highlightRatingTabs();
    await renderRatingBody(selected);
}

// HTML ปุ่ม sub-mode 1 ปุ่ม
function ratingTabBtnHTML(view, label) {
    return `<button type="button" data-rating-view="${view}"
                class="rating-tab inline-flex items-center px-3 py-1.5 rounded-lg
                       text-xs font-semibold transition-colors">${esc(label)}</button>`;
}

// ทาสีปุ่ม sub-mode ให้ตรงกับ ratingView (active = เหลืองแบบปุ่ม "กลับ") + อัปเดต badge
function highlightRatingTabs() {
    chartsContainer.querySelectorAll('.rating-tab').forEach(btn => {
        const active = btn.dataset.ratingView === ratingView;
        btn.style.background = active ? 'var(--color-primary, #F5A623)' : '#f3f4f6';
        btn.style.color      = active ? '#111' : '#6b7280';
    });
    if (resultsModeBadge) {
        const name = { table: 'ตารางค่าเฉลี่ย', stacked: 'Stacked Bar', pie: 'Pie รายข้อ' }[ratingView] ?? '';
        resultsModeBadge.textContent = 'Rating · ' + name;
    }
}

// ดึงข้อมูล + คำนวณสถิติ แล้ววาดเนื้อหาตาม sub-mode ปัจจุบัน
async function renderRatingBody(selected) {
    const body = document.getElementById('rating-body');
    if (!body) return;
    body.innerHTML = loadingBox();
    destroyResultCharts();

    const qData = await fetchQuestionsData(selected);
    if (qData.length === 0) { body.innerHTML = msgBox('ยังไม่มีคำตอบ'); return; }

    // stats[i] = {q, labels, data, n, mean, sd, level}
    const stats = qData.map(d => ({ ...d, ...ratingStats(d.labels, d.data) }));

    if (ratingView === 'table')        renderRatingTable(body, stats);
    else if (ratingView === 'stacked') renderRatingStacked(body, stats);
    else                               renderRatingPie(body, stats);
}

// ── สถิติของ 1 ข้อ: N, ค่าเฉลี่ย, SD (population), ระดับการแปลผล ──
function ratingStats(labels, data) {
    const mean = weightedMean(labels, data);
    let n = 0, varSum = 0;
    data.forEach((count, i) => {
        const x = isFinite(parseFloat(labels[i])) ? parseFloat(labels[i]) : (i + 1);
        n      += count;
        varSum += count * (x - mean) ** 2;
    });
    const sd = n > 0 ? Math.sqrt(varSum / n) : 0;
    return { n, mean, sd, level: interpretMean(mean) };
}

// แปลผลค่าเฉลี่ยตามเกณฑ์ Likert 5 ระดับมาตรฐาน
function interpretMean(m) {
    if (m >= 4.21) return 'มากที่สุด';
    if (m >= 3.41) return 'มาก';
    if (m >= 2.61) return 'ปานกลาง';
    if (m >= 1.81) return 'น้อย';
    return 'น้อยที่สุด';
}

// สีป้ายแปลผล: เขียว=ดี, เหลือง=กลาง, แดง=ต่ำ
function ratingLevelColor(level) {
    if (level === 'มากที่สุด' || level === 'มาก') return '#10b981';
    if (level === 'ปานกลาง') return '#f59e0b';
    return '#ef4444';
}

// ค่าเฉลี่ยของ array ตัวเลข
function avg(arr) { return arr.length ? arr.reduce((a, b) => a + b, 0) / arr.length : 0; }

// ── (1) ตารางค่าเฉลี่ยรายข้อ + แถวสรุปรวม ──
function renderRatingTable(host, stats) {
    const rows = stats.map(s => `
        <tr class="border-t border-gray-100">
            <td class="px-4 py-3 text-sm text-gray-800">${esc(s.q.label)}</td>
            <td class="px-4 py-3 text-center">
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full text-white"
                      style="background:#8b5cf6;">Rating</span>
            </td>
            <td class="px-4 py-3 text-center text-sm text-gray-700">${s.n}</td>
            <td class="px-4 py-3 text-center text-sm font-semibold text-gray-800">${s.mean.toFixed(2)}</td>
            <td class="px-4 py-3 text-center text-sm text-gray-700">${s.sd.toFixed(2)}</td>
            <td class="px-4 py-3 text-center">
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full text-white"
                      style="background:${ratingLevelColor(s.level)};">${s.level}</span>
            </td>
        </tr>`).join('');

    const meanO  = avg(stats.map(s => s.mean));
    const sdO    = avg(stats.map(s => s.sd));
    const nO     = Math.max(...stats.map(s => s.n));
    const levelO = interpretMean(meanO);

    host.innerHTML = `
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 bg-blue-600 text-white font-semibold text-sm flex items-center justify-between">
                <span>ตารางสรุปค่าเฉลี่ยรายข้อ</span>
                <span class="text-xs font-normal" style="color:#dbeafe;">แสดง ${stats.length} ข้อ</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr class="text-xs font-semibold text-gray-500">
                            <th class="px-4 py-2 text-left">หัวข้อคำถาม</th>
                            <th class="px-4 py-2 text-center">Tool</th>
                            <th class="px-4 py-2 text-center">N (คน)</th>
                            <th class="px-4 py-2 text-center">ค่าเฉลี่ย</th>
                            <th class="px-4 py-2 text-center">SD</th>
                            <th class="px-4 py-2 text-center">แปลผล</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                    <tfoot>
                        <tr class="font-semibold" style="background:#fffbeb;border-top:2px solid #e5e7eb;">
                            <td class="px-4 py-3 text-sm text-gray-800">รวม / เฉลี่ยรวม</td>
                            <td></td>
                            <td class="px-4 py-3 text-center text-sm text-gray-700">${nO}</td>
                            <td class="px-4 py-3 text-center text-sm text-gray-900">${meanO.toFixed(2)}</td>
                            <td class="px-4 py-3 text-center text-sm text-gray-700">${sdO.toFixed(2)}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full text-white"
                                      style="background:${ratingLevelColor(levelO)};">${levelO}</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>`;
}

// ── (2) Stacked Bar รวมทุกข้อ + ค่าเฉลี่ยรวม ──
//      (renderResults() เช็คจำนวนตัวเลือกเท่ากันมาก่อนแล้ว)
function renderRatingStacked(host, stats) {
    // ค่าเฉลี่ยรายข้อแสดงบนยอดแท่งใน drawStackedBar แล้ว จึงไม่มีบล็อกค่าเฉลี่ยด้านบน
    host.innerHTML = `
        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <div id="apex-rating-stacked"></div>
        </div>`;
    drawStackedBar(document.getElementById('apex-rating-stacked'), stats);
}

// ── (3) Pie/Donut รายข้อ — การกระจายคำตอบของแต่ละข้อ ──
function renderRatingPie(host, stats) {
    host.innerHTML = '<div class="space-y-4" id="rating-pie-list"></div>';
    const list = document.getElementById('rating-pie-list');

    stats.forEach(s => {
        const safeId = safeAttr(s.q.id);
        const card = document.createElement('div');
        card.className = 'bg-white border border-gray-200 rounded-xl p-5 shadow-sm';
        card.innerHTML = `
            <div class="flex items-center gap-2 mb-3">
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full text-white"
                      style="background:#8b5cf6;">Rating</span>
                <h4 class="font-semibold text-sm text-gray-800 truncate">${esc(s.q.label)}</h4>
                <span class="ml-auto text-xs text-gray-500">เฉลี่ย
                    <b class="text-blue-600">${s.mean.toFixed(2)}</b></span>
            </div>
            <div id="pie-${safeId}"></div>`;
        list.appendChild(card);

        const chart = new ApexCharts(document.getElementById(`pie-${safeId}`), buildDonutOptions(s));
        chart.render();
        resultCharts.push(chart);
    });
}

// ตรวจว่ารวมเป็นกราฟเดียวได้ไหม → {ok, groups:Map<optionCount, question[]>}
// กฎเดียว ใช้กับ "ทุก Tool type": ทุกข้อต้องมี "จำนวนตัวเลือก" เท่ากัน
// (รวมข้ามชนิดได้ ถ้าจำนวนตัวเลือกตรงกัน — เช่น Yes/No 2 ตัวเลือก กับ Radio 2 ตัวเลือก)
// ถ้าจำนวนตัวเลือกไม่เท่ากัน → รวม/หาค่าเฉลี่ยในกราฟเดียวไม่ได้ → แจ้งเตือน
function validateGroupCombinable(questions) {
    const byCount = groupBy(questions, q => (q.options?.length ?? 0));
    if (byCount.size > 1) return { ok: false, groups: byCount };
    return { ok: true };
}

// ════════════════════════════════════════════════════════════════════════
// 5.2  LIST MODE — กราฟรายข้อ แสดงเป็น Horizontal Bar ทุก Tool type
//      (Text แยกไป renderTextResult · Rating ล้วนในโหมด Group ยังมีตาราง/Pie แยกต่างหาก)
// ════════════════════════════════════════════════════════════════════════
async function renderPerQuestionCharts(selected) {
    chartsContainer.innerHTML = loadingBox();
    destroyResultCharts();
    chartsContainer.innerHTML = '';

    for (const q of selected) {
        const key       = TYPE_TO_KEY[q.type] ?? q.type;
        const color     = TYPE_META[key]?.color ?? '#6b7280';
        const typeLabel = TYPE_META[key]?.label ?? q.type;
        const safeId    = safeAttr(q.id);

        const card = document.createElement('div');
        card.className = 'bg-white border border-gray-200 rounded-xl p-5 shadow-sm';
        card.innerHTML = `
            <div class="flex items-center gap-2 mb-4">
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full text-white flex-shrink-0"
                      style="background:${color};">${typeLabel}</span>
                <h4 class="font-semibold text-sm text-gray-800 truncate">${esc(q.label)}</h4>
            </div>
            <div id="apex-${safeId}"></div>`;
        chartsContainer.appendChild(card);

        const cd   = await getChartData(q.id);
        const host = document.getElementById(`apex-${safeId}`);
        if (!host) continue;

        // ข้อความอิสระ: แยกแสดงตามโหมด (List = รายการ · Group = กราฟ) ใน renderTextResult
        if (isTextType(q.type)) { renderTextResult(host, cd); continue; }

        if (!cd.labels.length) { host.innerHTML = msgBox('ยังไม่มีคำตอบ'); continue; }

        // โหมด List แสดงเป็น Horizontal Bar ทุก Tool type
        mountChart(host, buildBarOptions(cd, q.type));
    }
}

// ── แสดงผลคำถามชนิดข้อความ (text/textarea) ──────────────────────────────────
//   ทำอะไร: เลือกวิธีแสดงคำตอบข้อความตามโหมดที่ผู้ใช้กด
//   ขั้นตอน:
//     • โหมด List  → แสดงคำตอบทั้งหมดเป็นรายการ (แบบ Google Form)
//     • โหมด Group → แยกกลุ่มที่ backend จัดมาให้:
//         - กลุ่มที่ซ้ำ/คล้ายกัน (count ≥ 2) → กราฟ stacked bar แนวตั้ง
//         - คำตอบเดี่ยว (count = 1)         → รายการ "คำตอบอื่นๆ"
//   ข้อมูล cd: { labels[], data[], responses[], total }  (จาก buildTextChart)
function renderTextResult(host, cd) {
    const total = cd.total ?? (cd.responses ? cd.responses.length : 0);
    if (!total) { host.innerHTML = msgBox('ยังไม่มีคำตอบ'); return; }

    if (resultsMode === 'list') {
        host.insertAdjacentHTML('beforeend', textListHTML(`คำตอบทั้งหมด (${total})`, cd.responses));
        return;
    }

    // Group: แยกกลุ่มที่ซ้ำ/คล้าย (→ กราฟ) ออกจากคำตอบเดี่ยว (→ รายการ)
    const dupLabels = [], dupData = [], uniques = [];
    cd.labels.forEach((lab, i) => {
        (cd.data[i] ?? 0) >= 2 ? (dupLabels.push(lab), dupData.push(cd.data[i])) : uniques.push(lab);
    });

    if (dupLabels.length) {
        host.insertAdjacentHTML('beforeend',
            '<p class="text-xs font-semibold text-gray-500 mb-2">คำตอบที่ซ้ำ/คล้ายกัน</p><div></div>');
        mountChart(host.lastElementChild, buildTextStackedOptions(dupLabels, dupData));
    }

    if (uniques.length) {
        host.insertAdjacentHTML('beforeend', textListHTML(`คำตอบอื่นๆ (${uniques.length})`, uniques));
    }
}

// Stacked Bar แนวตั้งสำหรับคำตอบข้อความที่ซ้ำ/คล้ายกัน
//   1 แท่งเดียว · แต่ละสีที่ซ้อนกัน = 1 คำตอบ (สูงตามจำนวนครั้งที่ตอบ)
function buildTextStackedOptions(labels, data) {
    return {
        chart  : { type: 'bar', stacked: true, height: 360, fontFamily: 'inherit', toolbar: { show: false } },
        series : labels.map((lab, i) => ({ name: clip(lab, 30), data: [data[i]] })),
        colors : PALETTE,
        plotOptions: { bar: { horizontal: false, borderRadius: 4, columnWidth: '40%' } },
        dataLabels : { enabled: true },
        xaxis  : { categories: ['คำตอบที่ซ้ำ/คล้ายกัน'], labels: { style: { fontSize: '12px' } } },
        yaxis  : { labels: { formatter: (v) => Math.round(v) } },
        legend : { position: 'top', fontSize: '12px' },
        grid   : { borderColor: '#E5E7EB', strokeDashArray: 4 },
        // tooltip โชว์ข้อความเต็มของคำตอบนั้น (legend ตัดให้สั้น)
        tooltip: { y: { formatter: (val, opts) => `${labels[opts.seriesIndex]}: ${val} ครั้ง` } },
    };
}

// กล่องรายการคำตอบข้อความ (เลื่อนดูได้ · รองรับข้อความหลายบรรทัด)
function textListHTML(title, items) {
    return `
        <div class="mt-4">
            <p class="text-xs font-semibold text-gray-500 mb-2">${esc(title)}</p>
            <div class="max-h-72 overflow-y-auto space-y-1.5 pr-1">
                ${items.map(r => `
                    <div class="text-sm text-gray-700 bg-gray-50 border border-gray-100 rounded-lg
                                px-3 py-2 whitespace-pre-wrap break-words">${esc(r)}</div>`).join('')}
            </div>
        </div>`;
}

// ── ApexCharts option builders ────────────────────────────────────────────
function buildDonutOptions(cd) {
    return {
        chart : { type: 'donut', height: 300, fontFamily: 'inherit' },
        series: cd.data,
        labels: cd.labels,
        colors: PALETTE.slice(0, cd.labels.length),
        legend: { position: 'right', fontSize: '12px' },
        dataLabels: { enabled: true, formatter: (p) => `${p.toFixed(0)}%` },
        plotOptions: { pie: { donut: { size: '60%' } } },
        tooltip: { y: { formatter: (val) => `${val} ครั้ง` } },
        responsive: [{ breakpoint: 640, options: { legend: { position: 'bottom' } } }],
    };
}

function buildBarOptions(cd, type) {
    // ranking ใช้ "คะแนนเฉลี่ย", อื่นๆ ใช้ "จำนวนครั้ง"
    const unit = (type === 'ranking') ? 'คะแนน' : 'ครั้ง';
    return {
        chart  : { type: 'bar', height: Math.max(240, cd.labels.length * 42 + 60),
                   fontFamily: 'inherit', toolbar: { show: false } },
        series : [{ name: unit, data: cd.data }],
        colors : PALETTE.slice(0, cd.labels.length),
        plotOptions: { bar: { horizontal: true, borderRadius: 4, distributed: true, barHeight: '60%' } },
        dataLabels : { enabled: true },
        xaxis  : { categories: cd.labels, labels: { style: { fontSize: '12px' } } },
        legend : { show: false },
        grid   : { borderColor: '#E5E7EB', strokeDashArray: 4 },
        tooltip: { y: { formatter: (val) => `${val} ${unit}` } },
    };
}

// ════════════════════════════════════════════════════════════════════════
// 5.3  OPTION WARNING — กล่องแจ้งเตือน "จำนวนตัวเลือกไม่เท่ากัน"
//      คือ popup ที่เด้งเตือนตอนกด "ดูผลลัพธ์" โหมด Group แล้วคำถามที่เลือก
//      มีจำนวนตัวเลือกไม่เท่ากัน จึงรวมเป็นกราฟ Stacked Bar เดียวไม่ได้
//        • initOptionWarning()  — ผูกปุ่มปิด/พื้นหลัง/Esc (เรียกครั้งเดียวตอนเริ่ม)
//        • showOptionWarning()  — แสดง popup + สรุปกลุ่มจำนวนตัวเลือก
//        • closeOptionWarning() — ปิด popup
// ════════════════════════════════════════════════════════════════════════
function initOptionWarning() {
    // สร้าง modal เตรียมไว้ตั้งแต่ต้น (ถ้ายังไม่มีใน DOM) + ผูกปุ่มปิด/Esc
    ensureOptionWarningModal();
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeOptionWarning();
    });
}

// ── สร้าง popup เองด้วย JS ถ้ายังไม่มีใน DOM แล้ว append ใต้ <body> ──
//    ทำแบบนี้เพื่อ "การันตี" ว่า popup โผล่แน่นอน ไม่ต้องพึ่ง partial/ลำดับ class
//    และหนีกรอบ overflow/stacking ของ .content ที่อาจบังไว้
function ensureOptionWarningModal() {
    let modal = document.getElementById('option-warning-modal');
    if (modal) {
        if (modal.parentElement !== document.body) document.body.appendChild(modal);
        return modal;
    }

    modal = document.createElement('div');
    modal.id = 'option-warning-modal';
    modal.style.cssText = 'display:none;position:fixed;inset:0;z-index:99999;' +
                          'align-items:center;justify-content:center;padding:1rem;';
    modal.innerHTML = `
        <div id="option-warning-backdrop"
             style="position:absolute;inset:0;background:rgba(0,0,0,.5);backdrop-filter:blur(2px);"></div>
        <div id="option-warning-card"
             style="position:relative;width:100%;max-width:28rem;background:#fff;border-radius:1rem;
                    box-shadow:0 25px 50px -12px rgba(0,0,0,.35);overflow:hidden;
                    transform:scale(.95);opacity:0;transition:transform .2s ease,opacity .2s ease;">
            <div style="height:6px;background:linear-gradient(90deg,#f59e0b,#ef4444);"></div>
            <div style="padding:1.5rem;text-align:center;">
                <div style="margin:0 auto 1rem;width:4rem;height:4rem;border-radius:9999px;
                            display:flex;align-items:center;justify-content:center;background:#fef3c7;">
                    <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#f59e0b" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94
                                 a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                    </svg>
                </div>
                <h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin-bottom:.5rem;">
                    ไม่สามารถแสดงกราฟรวมได้
                </h3>
                <p style="font-size:.875rem;color:#4b5563;margin-bottom:1rem;line-height:1.6;">
                    คำถามที่เลือกมี <b style="color:#1f2937;">จำนวนตัวเลือกไม่เท่ากัน</b>
                    จึงไม่สามารถนำมาคำนวณค่าเฉลี่ยและรวมเป็นกราฟ Stacked Bar เดียวกันได้
                </p>
                <div id="option-warning-detail"
                     style="text-align:left;background:#f9fafb;border-radius:.75rem;padding:1rem;margin-bottom:1.25rem;
                            max-height:18rem;overflow-y:auto;"></div>
                <p style="font-size:.75rem;color:#9ca3af;margin-bottom:1.25rem;">
                    เลือกเฉพาะคำถามที่มี “จำนวนตัวเลือกเท่ากัน” หรือสลับไปโหมด “List” เพื่อดูกราฟรายข้อ
                </p>
                <button type="button" id="option-warning-close"
                        style="width:100%;padding:.625rem;border-radius:.5rem;color:#fff;font-weight:600;
                               font-size:.875rem;background:#f59e0b;border:none;cursor:pointer;">
                    เข้าใจแล้ว
                </button>
            </div>
        </div>`;
    document.body.appendChild(modal);

    // ผูก event ปิด: ปุ่ม + คลิกพื้นหลัง
    modal.querySelector('#option-warning-close').addEventListener('click', closeOptionWarning);
    modal.querySelector('#option-warning-backdrop').addEventListener('click', closeOptionWarning);
    return modal;
}

// แสดง popup พร้อมสรุปกลุ่มตาม "จำนวนตัวเลือก" ที่ไม่ตรงกัน
// check = {groups:Map<optionCount, question[]>}
function showOptionWarning(check) {
    const modal  = ensureOptionWarningModal();
    const card   = modal.querySelector('#option-warning-card');
    const detail = modal.querySelector('#option-warning-detail');

    if (detail) {
        // จัดกลุ่มตาม "จำนวนตัวเลือก" · ในแต่ละกลุ่มแจกแจงเป็นรายข้อ (Tool type + ชื่อคำถาม)
        detail.innerHTML = [...check.groups.entries()]
            .sort((a, b) => a[0] - b[0])
            .map(([count, qs]) => {
                const items = qs.map(q => {
                    const meta  = TYPE_META[TYPE_TO_KEY[q.type] ?? q.type];
                    const label = meta?.label ?? q.type;
                    const color = meta?.color ?? '#6b7280';
                    return `
                        <div style="display:flex;align-items:center;gap:.4rem;padding:.15rem 0;">
                            <span style="flex-shrink:0;padding:.05rem .45rem;border-radius:9999px;font-size:.65rem;
                                         font-weight:700;color:#fff;background:${color};">${esc(label)}</span>
                            <span style="color:#4b5563;font-size:.8rem;word-break:break-word;">${esc(clip(q.label, 50))}</span>
                        </div>`;
                }).join('');
                return `
                    <div style="margin-bottom:.75rem;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.35rem;">
                            <span style="color:#374151;font-size:.875rem;">จำนวนตัวเลือก
                                <b style="color:#111827;">${count}</b>
                            </span>
                            <span style="flex-shrink:0;padding:.125rem .5rem;border-radius:9999px;font-size:.75rem;
                                         font-weight:600;color:#fff;background:#f59e0b;">${qs.length} คำถาม</span>
                        </div>
                        <div style="padding-left:.5rem;border-left:2px solid #e5e7eb;margin-left:.15rem;">${items}</div>
                    </div>`;
            })
            .join('');
    }

    // เปิด popup (เห็นชัดเต็มจอ) + animate การ์ดเข้า
    modal.style.display = 'flex';
    requestAnimationFrame(() => {
        if (card) { card.style.transform = 'scale(1)'; card.style.opacity = '1'; }
    });
}

// ปิด popup พร้อม animate ออก
function closeOptionWarning() {
    const modal = document.getElementById('option-warning-modal');
    if (!modal || modal.style.display === 'none') return;
    const card = modal.querySelector('#option-warning-card');
    if (card) { card.style.transform = 'scale(.95)'; card.style.opacity = '0'; }
    setTimeout(() => { modal.style.display = 'none'; }, 200);
}

// ════════════════════════════════════════════════════════════════════════
// 6. RESET
// ════════════════════════════════════════════════════════════════════════
function initReset() {
    document.getElementById('resetFilters').addEventListener('click', function () {
        document.getElementById('filterStartDate').value = START_INPUT;
        document.getElementById('filterEndDate').value   = END_INPUT;
        document.getElementById('filterStatus').value    = '';

        selectedKeys.clear();
        document.querySelectorAll('.tool-card').forEach(deactivateCard);
        renderTypeTags();
        renderContent();
        closeResults();
    });
}

// ════════════════════════════════════════════════════════════════════════
// 7. KEBAB MENU
// ════════════════════════════════════════════════════════════════════════
function initKebab() {
    const btn  = document.getElementById('kebabBtn');
    const menu = document.getElementById('kebabMenu');
    if (!btn || !menu) return;
    btn.addEventListener('click', e => { e.stopPropagation(); menu.classList.toggle('hidden'); });
    document.addEventListener('click',   () => menu.classList.add('hidden'));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') menu.classList.add('hidden'); });
}

// ════════════════════════════════════════════════════════════════════════
// HELPERS
// ════════════════════════════════════════════════════════════════════════
function showInlineLoading() {
    emptyState.classList.add('hidden');
    contentLoading.classList.remove('hidden');
    contentLoading.classList.add('flex');
    qGroupView.classList.add('hidden');
    qListView.classList.add('hidden');
}
function hideInlineLoading() {
    contentLoading.classList.add('hidden');
    contentLoading.classList.remove('flex');
}
function showEmptyState() {
    emptyState.classList.remove('hidden');
    qGroupView.classList.add('hidden');
    qListView.classList.add('hidden');
    selectedQuestionIds.clear();
    selectedCount.textContent = 0;
    viewResultsBtn.disabled   = true;
    viewResultsBtn.classList.add('hidden');
}
function hideEmptyState() {
    emptyState.classList.add('hidden');
}

function renderTypeTags() {
    typeTagsRow.innerHTML = '';
    selectedKeys.forEach(k => {
        const meta = TYPE_META[k];
        if (!meta) return;
        const tag = document.createElement('span');
        tag.className = 'text-xs font-medium px-2 py-0.5 rounded-full';
        tag.style.backgroundColor = hex(meta.color, 0.14);
        tag.style.color           = meta.color;
        tag.textContent           = meta.label;
        typeTagsRow.appendChild(tag);
    });
}

// hex color + alpha → rgba string
function hex(h, a) {
    const r = parseInt(h.slice(1,3),16);
    const g = parseInt(h.slice(3,5),16);
    const b = parseInt(h.slice(5,7),16);
    return `rgba(${r},${g},${b},${a})`;
}

function esc(s) {
    return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function safeAttr(s) {
    return String(s ?? '').replace(/[^a-zA-Z0-9_-]/g, '_');
}
// ตัดข้อความยาวให้สั้นลง (ใส่ … ท้าย)
function clip(s, n) {
    s = String(s ?? '');
    return s.length > n ? s.slice(0, n - 1) + '…' : s;
}
// กล่องข้อความ / spinner ในส่วนผลลัพธ์
function msgBox(text) {
    return `<p class="text-sm text-gray-400 text-center py-8">${esc(text)}</p>`;
}
function loadingBox() {
    return `<div class="flex items-center justify-center py-10">
                <div class="w-9 h-9 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
            </div>`;
}

// ════════════════════════════════════════════════════════════════════════
// BOOT
// ════════════════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function () {
    initToolCards();
    initViewToggle();
    initResultsBtn();
    initReset();
    initKebab();

    if (typeof initEditDeniedHandler === 'function') initEditDeniedHandler();

    // Show loading overlay while questions are being fetched
    window.showLoading && window.showLoading();

    if (CONFIG.hasForm) {
        loadQuestions();
    } else {
        window.hideLoading && window.hideLoading();
    }
});

})();
