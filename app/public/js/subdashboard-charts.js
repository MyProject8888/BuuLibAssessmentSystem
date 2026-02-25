/**
 * Subdashboard Charts - Column and Pie Chart Logic
 * ไฟล์นี้จัดการกราฟใน Subdashboard
 */

// ===== Column Chart (Radio, Select, Boolean, Rating) =====
function initColumnChart(graphUrl, onLoadedCallback) {
    const chartEl = document.querySelector('#column-chart');
    const selectEl = document.getElementById('chartQuestionSelect');
    const totalEl = document.getElementById('chartTotalResponses');
    const percentEl = document.getElementById('chartPercentage');
    const typeEl = document.getElementById('chartQuestionType');

    if (!chartEl || typeof ApexCharts === 'undefined') {
        console.warn('ApexCharts or chart element not available');
        return;
    }

    let currentChart = null;
    let currentQuestionType = '';
    const colors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#06B6D4', '#84CC16'];

    const typeMap = {
        'radio': 'Radio (ตัวเลือกเดียว)',
        'select': 'Dropdown (เลือกจากรายการ)',
        'boolean': 'Yes/No (ใช่/ไม่ใช่)',
        'rating': 'Rating Scale (ระดับคะแนน)',
        'checkbox': 'Checkbox (หลายตัวเลือก)',
        'multiselect': 'Multi Select (หลายตัวเลือก)'
    };

    function renderColumnChart(labels, data, questionType) {
        // Sort data from highest to lowest (เรียงจากมากไปน้อย)
        if (labels.length > 0 && data.length > 0) {
            const combined = labels.map((label, i) => ({ label, value: data[i] || 0 }));
            combined.sort((a, b) => b.value - a.value);
            labels = combined.map(item => item.label);
            data = combined.map(item => item.value);
        }

        const total = data.reduce((a, b) => a + b, 0);
        const maxVal = Math.max(...data, 1);
        const percentage = total > 0 ? Math.round((maxVal / total) * 100) : 0;

        if (totalEl) totalEl.textContent = total.toLocaleString();
        if (percentEl) percentEl.textContent = percentage + '%';
        if (typeEl) typeEl.textContent = 'ประเภท: ' + (typeMap[questionType] || questionType || '-');

        const options = {
            chart: {
                type: 'bar', height: '100%', toolbar: { show: false }, fontFamily: 'inherit',
                animations: { enabled: true, easing: 'easeinout', speed: 500 }
            },
            series: [{ name: 'จำนวนคำตอบ', data: data }],
            colors: colors.slice(0, labels.length),
            plotOptions: {
                bar: { distributed: true, borderRadius: 6, columnWidth: '60%', dataLabels: { position: 'top' } }
            },
            dataLabels: {
                enabled: true,
                formatter: val => val > 0 ? val : '',
                offsetY: -20,
                style: { fontSize: '12px', fontWeight: 'bold', colors: ['#374151'] }
            },
            legend: { show: false },
            xaxis: {
                categories: labels,
                labels: { style: { fontSize: '12px', colors: '#6B7280' }, rotate: labels.length > 5 ? -45 : 0, rotateAlways: labels.length > 5 },
                axisBorder: { show: false }, axisTicks: { show: false }
            },
            yaxis: {
                labels: { style: { fontSize: '12px', colors: '#6B7280' }, formatter: val => Math.floor(val) }
            },
            grid: { borderColor: '#E5E7EB', strokeDashArray: 4, yaxis: { lines: { show: true } }, xaxis: { lines: { show: false } } },
            tooltip: {
                enabled: true,
                y: { formatter: val => { const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0; return val + ' คำตอบ (' + pct + '%)'; } }
            },
            states: { hover: { filter: { type: 'darken', value: 0.9 } } }
        };

        if (currentChart) { try { currentChart.destroy(); } catch (e) {} }
        currentChart = new ApexCharts(chartEl, options);
        currentChart.render();
    }

    function loadGraph(questionId = null, isInitialLoad = false) {
        const url = questionId ? (graphUrl + '?questionId=' + encodeURIComponent(questionId)) : graphUrl;
        fetch(url, { credentials: 'same-origin' })
            .then(r => r.json())
            .then(json => {
                if (json.questions && json.questions.length) {
                    const singleChoiceQuestions = json.questions.filter(q => 
                        q.type === 'radio' || q.type === 'select' || q.type === 'boolean' || q.type === 'rating'
                    );

                    if (selectEl.options.length <= 1 || selectEl.options[0].textContent === 'โหลดคำถาม...') {
                        selectEl.innerHTML = '';
                        if (singleChoiceQuestions.length === 0) {
                            selectEl.innerHTML = '<option>ไม่มีคำถามประเภท Radio/Dropdown/Yes-No/Rating</option>';
                            renderColumnChart([], [], '');
                            if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                            return;
                        }
                        singleChoiceQuestions.forEach(q => {
                            const opt = document.createElement('option');
                            opt.value = q.id;
                            opt.textContent = q.label + ' (' + q.type + ')';
                            opt.dataset.type = q.type;
                            selectEl.appendChild(opt);
                        });
                    }

                    const selectedOpt = selectEl.options[selectEl.selectedIndex];
                    currentQuestionType = selectedOpt ? (selectedOpt.dataset.type || '') : '';
                    const targetId = questionId || (singleChoiceQuestions[0] ? singleChoiceQuestions[0].id : null);
                    
                    if (targetId) {
                        const matchQ = singleChoiceQuestions.find(q => q.id === targetId);
                        currentQuestionType = matchQ ? matchQ.type : '';
                    }

                    if (targetId && json.chart && json.chart.questionId === targetId) {
                        renderColumnChart(json.chart.labels || [], json.chart.data || [], currentQuestionType);
                        if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                    } else if (targetId) {
                        fetch(graphUrl + '?questionId=' + encodeURIComponent(targetId), { credentials: 'same-origin' })
                            .then(r => r.json())
                            .then(d => {
                                renderColumnChart(d.chart?.labels || [], d.chart?.data || [], currentQuestionType);
                                if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                            });
                    } else {
                        renderColumnChart([], [], '');
                        if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                    }
                } else {
                    selectEl.innerHTML = '<option>ไม่มีคำถามที่สรุปได้</option>';
                    renderColumnChart([], [], '');
                    if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                }
            })
            .catch(err => {
                console.error('Failed to load graph:', err);
                if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
            });
    }

    selectEl.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        currentQuestionType = selectedOpt ? (selectedOpt.dataset.type || '') : '';
        loadGraph(this.value, false);
    });

    loadGraph(null, true);
}

// ===== Bar Chart (Ranking) =====
function initBarChart(graphUrl, onLoadedCallback) {
    const barChartEl = document.querySelector('#bar-chart');
    const barSelectEl = document.getElementById('barQuestionSelect');
    const barTotalEl = document.getElementById('barTotalResponses');
    const barTypeEl = document.getElementById('barQuestionType');

    if (!barChartEl || typeof ApexCharts === 'undefined') {
        console.warn('ApexCharts or bar chart element not available');
        return;
    }

    let currentBarChart = null;
    const barColors = ['#10B981', '#34D399', '#6EE7B7', '#A7F3D0', '#D1FAE5', '#059669', '#047857', '#065F46'];

    function renderBarChart(labels, data, questionType) {
        // Sort data from highest to lowest (เรียงจากมากไปน้อย)
        if (labels.length > 0 && data.length > 0) {
            const combined = labels.map((label, i) => ({ label, value: data[i] || 0 }));
            combined.sort((a, b) => b.value - a.value);
            labels = combined.map(item => item.label);
            data = combined.map(item => item.value);
        }

        const total = data.reduce((a, b) => a + b, 0);

        if (barTotalEl) barTotalEl.textContent = total.toLocaleString();
        if (barTypeEl) barTypeEl.textContent = 'ประเภท: Ranking (เรียงลำดับ)';

        // สร้าง series data แบบ {x: label, y: value} เพื่อให้แกนซ้ายแสดงชื่อคำตอบ
        const seriesData = labels.map((label, i) => ({
            x: label,
            y: data[i] || 0
        }));

        const options = {
            chart: {
                type: 'bar', height: '100%', toolbar: { show: false }, fontFamily: 'inherit',
                animations: { enabled: true, easing: 'easeinout', speed: 500 }
            },
            series: [{ name: 'คะแนนรวม', data: seriesData }],
            colors: barColors.slice(0, labels.length),
            plotOptions: {
                bar: { 
                    horizontal: true, 
                    distributed: true, 
                    borderRadius: 6, 
                    barHeight: '60%', 
                    dataLabels: { position: 'center' } 
                }
            },
            dataLabels: {
                enabled: true,
                formatter: val => val > 0 ? val : '',
                style: { fontSize: '12px', fontWeight: 'bold', colors: ['#fff'] }
            },
            legend: { show: false },
            xaxis: {
                labels: { style: { fontSize: '12px', colors: '#6B7280' }, formatter: val => Number(val).toFixed(2) },
                axisBorder: { show: false }, axisTicks: { show: false }
            },
            yaxis: {
                labels: { 
                    style: { fontSize: '12px', colors: '#6B7280' },
                    maxWidth: 150
                }
            },
            grid: { borderColor: '#E5E7EB', strokeDashArray: 4, xaxis: { lines: { show: true } }, yaxis: { lines: { show: false } } },
            tooltip: {
                enabled: true,
                y: { formatter: val => { const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0; return val + ' คะแนน (' + pct + '%)'; } }
            },
            states: { hover: { filter: { type: 'darken', value: 0.9 } } }
        };

        if (currentBarChart) { try { currentBarChart.destroy(); } catch (e) {} }
        currentBarChart = new ApexCharts(barChartEl, options);
        currentBarChart.render();
    }

    function loadBarGraph(questionId = null, isInitialLoad = false) {
        const url = questionId ? (graphUrl + '?questionId=' + encodeURIComponent(questionId)) : graphUrl;
        fetch(url, { credentials: 'same-origin' })
            .then(r => r.json())
            .then(json => {
                if (json.questions && json.questions.length) {
                    const rankingQuestions = json.questions.filter(q => q.type === 'ranking');

                    if (barSelectEl.options.length <= 1 || barSelectEl.options[0].textContent === 'โหลดคำถาม...') {
                        barSelectEl.innerHTML = '';
                        if (rankingQuestions.length === 0) {
                            barSelectEl.innerHTML = '<option>ไม่มีคำถามประเภท Ranking</option>';
                            renderBarChart([], [], '');
                            if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                            return;
                        }
                        rankingQuestions.forEach(q => {
                            const opt = document.createElement('option');
                            opt.value = q.id;
                            opt.textContent = q.label + ' (' + q.type + ')';
                            opt.dataset.type = q.type;
                            barSelectEl.appendChild(opt);
                        });
                    }

                    const targetId = questionId || (rankingQuestions[0] ? rankingQuestions[0].id : null);

                    // helper: ใช้ options ของคำถาม ranking เป็นชื่อ category (คำตอบที่ผู้สร้างกำหนด)
                    const buildRankingLabels = (chartObj) => {
                        const meta = rankingQuestions.find(q => q.id === targetId);
                        if (!meta || !Array.isArray(meta.options) || meta.options.length === 0) {
                            return chartObj?.labels || [];
                        }
                        return meta.options.map(opt => {
                            if (typeof opt === 'object' && opt !== null) {
                                return opt.text || opt.label || opt.value || '';
                            }
                            return String(opt);
                        }).filter(Boolean);
                    };

                    if (targetId && json.chart && json.chart.questionId === targetId) {
                        const labels = buildRankingLabels(json.chart);
                        renderBarChart(labels, json.chart.data || [], 'ranking');
                        if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                    } else if (targetId) {
                        fetch(graphUrl + '?questionId=' + encodeURIComponent(targetId), { credentials: 'same-origin' })
                            .then(r => r.json())
                            .then(d => {
                                const labels = buildRankingLabels(d.chart);
                                renderBarChart(labels, d.chart?.data || [], 'ranking');
                                if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                            });
                    } else {
                        renderBarChart([], [], '');
                        if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                    }
                } else {
                    barSelectEl.innerHTML = '<option>ไม่มีคำถามที่สรุปได้</option>';
                    renderBarChart([], [], '');
                    if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                }
            })
            .catch(err => {
                console.error('Failed to load bar graph:', err);
                if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
            });
    }

    barSelectEl.addEventListener('change', function() {
        loadBarGraph(this.value, false);
    });

    loadBarGraph(null, true);
}

// ===== Pie Chart (Checkbox, Multi Select) =====
function initPieChart(graphUrl, onLoadedCallback) {
    const pieChartEl = document.querySelector('#pie-chart');
    const pieSelectEl = document.getElementById('pieQuestionSelect');
    const pieTotalEl = document.getElementById('pieTotalResponses');
    const piePercentEl = document.getElementById('piePercentage');
    const pieTypeEl = document.getElementById('pieQuestionType');

    if (!pieChartEl || typeof ApexCharts === 'undefined') return;

    let currentPieChart = null;
    let pieQuestionType = '';
    const pieColors = ['#8B5CF6', '#EC4899', '#06B6D4', '#10B981', '#F59E0B', '#EF4444', '#3B82F6', '#84CC16', '#F97316', '#6366F1'];

    const typeMap = {
        'checkbox': 'Checkbox (หลายตัวเลือก)',
        'multiselect': 'Multi Select (เลือกหลายรายการ)'
    };

    function renderPieChart(labels, data, questionType) {
        const total = data.reduce((a, b) => a + b, 0);
        const maxVal = Math.max(...data, 1);
        const percentage = total > 0 ? Math.round((maxVal / total) * 100) : 0;

        if (pieTotalEl) pieTotalEl.textContent = total.toLocaleString();
        if (piePercentEl) piePercentEl.textContent = percentage + '%';
        if (pieTypeEl) pieTypeEl.textContent = 'ประเภท: ' + (typeMap[questionType] || questionType || '-');

        const options = {
            chart: {
                type: 'donut', height: '100%', fontFamily: 'inherit',
                animations: { enabled: true, easing: 'easeinout', speed: 800, animateGradually: { enabled: true, delay: 150 }, dynamicAnimation: { enabled: true, speed: 350 } }
            },
            series: data,
            labels: labels,
            colors: pieColors.slice(0, labels.length),
            plotOptions: {
                pie: {
                    donut: {
                        size: '55%',
                        labels: {
                            show: true,
                            name: { show: true, fontSize: '14px', fontWeight: 600, color: '#374151' },
                            value: { show: true, fontSize: '20px', fontWeight: 700, color: '#111827', formatter: val => val },
                            total: { show: true, label: 'รวม', fontSize: '12px', color: '#6B7280', formatter: w => w.globals.seriesTotals.reduce((a, b) => a + b, 0) }
                        }
                    }
                }
            },
            dataLabels: { enabled: true, formatter: val => val.toFixed(1) + '%', style: { fontSize: '11px', fontWeight: 'bold' }, dropShadow: { enabled: false } },
            legend: { position: 'right', fontSize: '12px', fontWeight: 500, markers: { width: 12, height: 12, radius: 6 }, itemMargin: { horizontal: 8, vertical: 4 } },
            stroke: { width: 2, colors: ['#fff'] },
            tooltip: { enabled: true, y: { formatter: val => { const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0; return val + ' คำตอบ (' + pct + '%)'; } } },
            responsive: [{ breakpoint: 640, options: { legend: { position: 'bottom' } } }]
        };

        if (currentPieChart) { try { currentPieChart.destroy(); } catch (e) {} }
        currentPieChart = new ApexCharts(pieChartEl, options);
        currentPieChart.render();
    }

    function loadPieGraph(questionId = null, isInitialLoad = false) {
        const url = questionId ? (graphUrl + '?questionId=' + encodeURIComponent(questionId)) : graphUrl;
        fetch(url, { credentials: 'same-origin' })
            .then(r => r.json())
            .then(json => {
                if (json.questions && json.questions.length) {
                    const multiQuestions = json.questions.filter(q => q.type === 'checkbox' || q.type === 'multiselect');

                    if (pieSelectEl.options.length <= 1 || pieSelectEl.options[0].textContent === 'โหลดคำถาม...') {
                        pieSelectEl.innerHTML = '';
                        if (multiQuestions.length === 0) {
                            pieSelectEl.innerHTML = '<option>ไม่มีคำถามประเภท Checkbox/Multi Select</option>';
                            renderPieChart([], [], '');
                            if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                            return;
                        }
                        multiQuestions.forEach(q => {
                            const opt = document.createElement('option');
                            opt.value = q.id;
                            opt.textContent = q.label + ' (' + q.type + ')';
                            opt.dataset.type = q.type;
                            pieSelectEl.appendChild(opt);
                        });
                    }

                    const selectedOpt = pieSelectEl.options[pieSelectEl.selectedIndex];
                    pieQuestionType = selectedOpt ? (selectedOpt.dataset.type || '') : '';
                    const targetId = questionId || (multiQuestions[0] ? multiQuestions[0].id : null);
                    
                    if (targetId) {
                        const matchQ = multiQuestions.find(q => q.id === targetId);
                        pieQuestionType = matchQ ? matchQ.type : '';
                    }

                    if (targetId && json.chart && json.chart.questionId === targetId) {
                        renderPieChart(json.chart.labels || [], json.chart.data || [], pieQuestionType);
                        if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                    } else if (targetId) {
                        fetch(graphUrl + '?questionId=' + encodeURIComponent(targetId), { credentials: 'same-origin' })
                            .then(r => r.json())
                            .then(d => {
                                renderPieChart(d.chart?.labels || [], d.chart?.data || [], pieQuestionType);
                                if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                            });
                    } else {
                        renderPieChart([], [], '');
                        if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                    }
                } else {
                    pieSelectEl.innerHTML = '<option>ไม่มีคำถามที่สรุปได้</option>';
                    renderPieChart([], [], '');
                    if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
                }
            })
            .catch(err => {
                console.error('Failed to load pie graph:', err);
                if (isInitialLoad && typeof onLoadedCallback === 'function') onLoadedCallback();
            });
    }

    pieSelectEl.addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        pieQuestionType = selectedOpt ? (selectedOpt.dataset.type || '') : '';
        loadPieGraph(this.value, false);
    });

    loadPieGraph(null, true);
}

// ===== Modal Helper =====
function showModal(title, message, type) {
    const modal = document.getElementById('popup-modal');
    if (!modal) return;
    const backdrop = document.getElementById('popup-backdrop');
    const t = document.getElementById('popup-modal-title');
    const m = document.getElementById('popup-modal-message');
    if (t) t.textContent = title || '';
    if (m) m.textContent = message || '';

    modal.classList.remove('hidden');
    const focusable = modal.querySelector('button, [href], input, select, textarea');
    if (focusable) focusable.focus();

    // Use class selector instead of data-modal-hide to avoid Flowbite warnings
    modal.querySelectorAll('.popup-modal-close').forEach(btn => {
        btn.addEventListener('click', function handler() {
            modal.classList.add('hidden');
            btn.removeEventListener('click', handler);
        });
    });

    if (backdrop) {
        backdrop.addEventListener('click', function handler() {
            modal.classList.add('hidden');
            backdrop.removeEventListener('click', handler);
        });
    }
}

// ===== Edit Denied Handler =====
function initEditDeniedHandler() {
    const deniedBtn = document.getElementById('editDeniedBtn');
    if (!deniedBtn) return;

    deniedBtn.addEventListener('click', function(e) {
        const currentRole = this.dataset.currentRole || '';
        const ownerRole = this.dataset.ownerRole || '';
        const lockedByResponses = this.dataset.lockedByResponses === 'true';

        if (lockedByResponses) {
            showModal('ไม่สามารถแก้ไขได้', 'ไม่สามารถแก้ไขได้ เนื่องจากมีคนทำแบบประเมินแล้ว', 'danger');
            return;
        }

        if (currentRole === 'Admin' && ownerRole === 'Super Admin') {
            showModal('ไม่อนุญาต', 'คุณไม่มีสิทธ์การแก้ไขนี้', 'danger');
            return;
        }

        showModal('ไม่สามารถแก้ไข', 'คุณไม่มีสิทธิ์แก้ไขรายการนี้', 'warning');
    });
}
