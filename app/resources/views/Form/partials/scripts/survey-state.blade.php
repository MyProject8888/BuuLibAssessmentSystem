<script>
    lucide.createIcons();

    // Mobile sidebar toggle functionality
    (function() {
        const toolboxSidebar = document.getElementById('toolboxSidebar');
        const propertiesSidebar = document.getElementById('propertiesSidebar');
        const toggleToolboxBtn = document.getElementById('toggleToolboxBtn');
        const togglePropertiesBtn = document.getElementById('togglePropertiesBtn');
        const fabToolbox = document.getElementById('fabToolbox');
        const fabProperties = document.getElementById('fabProperties');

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
        }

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
        }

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

        // FAB buttons for mobile
        if (fabToolbox) {
            fabToolbox.addEventListener('click', openToolbox);
        }

        if (fabProperties) {
            fabProperties.addEventListener('click', openProperties);
        }

        // Show/hide FAB properties button based on selection
        window.updateFabPropertiesVisibility = function(hasSelection) {
            if (fabProperties && window.innerWidth < 1024) {
                if (hasSelection) {
                    fabProperties.classList.remove('hidden');
                } else {
                    fabProperties.classList.add('hidden');
                }
            }
        };

        // Close sidebars when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth >= 1024) return;
            
            const clickedToolbox = toolboxSidebar?.contains(e.target);
            const clickedProperties = propertiesSidebar?.contains(e.target);
            const clickedToolboxBtn = toggleToolboxBtn?.contains(e.target);
            const clickedPropertiesBtn = togglePropertiesBtn?.contains(e.target);
            const clickedFabToolbox = fabToolbox?.contains(e.target);
            const clickedFabProperties = fabProperties?.contains(e.target);

            if (!clickedToolbox && !clickedToolboxBtn && !clickedFabToolbox && toolboxSidebar && !toolboxSidebar.classList.contains('hidden')) {
                toolboxSidebar.classList.add('hidden');
                toolboxSidebar.classList.remove('flex');
            }
            if (!clickedProperties && !clickedPropertiesBtn && !clickedFabProperties && propertiesSidebar && !propertiesSidebar.classList.contains('hidden') && window.innerWidth < 1024) {
                propertiesSidebar.classList.add('hidden');
                propertiesSidebar.classList.remove('flex');
            }
        });
    })();

    // State with pages (keep backwards-compatible state.elements pointing to current page)
    const state = {
        pages: []
    };
    let currentPageIndex = 0;
    let selectedId = null;

    // Initialize first page
    function createPage(title = 'หน้าที่ใหม่') {
        return {
            id: 'p_' + Math.random().toString(36).substr(2, 9),
            title,
            elements: []
        };
    }
    const firstPage = createPage('หน้าที่ 1');
    state.pages.push(firstPage);
    // Keep state.elements as a reference to current page's elements for existing code
    state.elements = state.pages[0].elements;

    // Hydrate builder state from server-side `survey` when editing an existing form
    try {
        const serverSurvey = {!! isset($survey) ? json_encode($survey, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};
        if (serverSurvey) {
            state.pages = [];
            if (serverSurvey.pages && Array.isArray(serverSurvey.pages) && serverSurvey.pages.length) {
                serverSurvey.pages.forEach((p, idx) => {
                    const pageTitle = p.name || p.title || ('หน้าที่ ' + (idx + 1));
                    const page = createPage(pageTitle);
                    page.elements = (p.elements || []).map(el => {
                        const copy = JSON.parse(JSON.stringify(el || {}));
                        if (!copy.id) copy.id = 'q_' + Math.random().toString(36).substr(2, 9);
                        return copy;
                    });
                    state.pages.push(page);
                });
            } else if (serverSurvey.elements && Array.isArray(serverSurvey.elements)) {
                const page = createPage(serverSurvey.title || 'หน้าที่ 1');
                page.elements = serverSurvey.elements.map(el => {
                    const copy = JSON.parse(JSON.stringify(el || {}));
                    if (!copy.id) copy.id = 'q_' + Math.random().toString(36).substr(2, 9);
                    return copy;
                });
                state.pages = [page];
            }

            state.elements = state.pages[0] ? state.pages[0].elements : [];

            // Populate title/description inputs if present
            const titleInput = document.getElementById('surveyTitle');
            const descInput = document.getElementById('surveyDesc');
            if (titleInput && serverSurvey.title) titleInput.value = serverSurvey.title;
            if (descInput && serverSurvey.description) descInput.value = serverSurvey.description;

            // If start/end date inputs exist, populate them (expect ISO strings)
            try {
                const startInput = document.getElementById('surveyStartDate');
                const endInput = document.getElementById('surveyEndDate');
                if (startInput && serverSurvey.startDate) startInput.value = new Date(serverSurvey.startDate).toISOString().slice(0, 16);
                if (endInput && serverSurvey.endDate) endInput.value = new Date(serverSurvey.endDate).toISOString().slice(0, 16);
            } catch (e) {}

            // Also populate settings (limit, role, hidden) from server-provided `formModel` if available
            try {
                const fm = {!! isset($formModel) ? json_encode($formModel, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};
                if (fm) {
                    // Limit
                    const limitEl = document.getElementById('surveyLimit');
                    if (limitEl && typeof fm.Form_limit !== 'undefined' && fm.Form_limit !== null) {
                        limitEl.value = parseInt(fm.Form_limit, 10) || 0;
                    }

                    // Dates: prefer Form model dates when present
                    const startEl = document.getElementById('surveyStartDate');
                    const endEl = document.getElementById('surveyEndDate');
                    if (startEl && fm.Form_start_date) {
                        try { startEl.value = new Date(fm.Form_start_date).toISOString().slice(0,16); } catch (e) {}
                    }
                    if (endEl && fm.Form_end_date) {
                        try { endEl.value = new Date(fm.Form_end_date).toISOString().slice(0,16); } catch (e) {}
                    }

                    // Hidden / status (treat non-active (1) as draft/hidden flag if appropriate)
                    const hiddenEl = document.getElementById('surveyHidden');
                    if (hiddenEl && typeof fm.Form_status !== 'undefined') {
                        // keep checkbox semantics — if status is draft (3) consider checked for hidden UI
                        hiddenEl.checked = (parseInt(fm.Form_status,10) !== 1);
                    }

                    // Roles: if pivoted roles were eager-loaded, prefer them
                    const roleEl = document.getElementById('surveyRole');
                    if (roleEl && fm.roles && Array.isArray(fm.roles) && fm.roles.length) {
                        // try select first role id if present
                        const rid = fm.roles[0].Role_id || fm.roles[0].id || null;
                        if (rid) {
                            roleEl.value = rid;
                        }
                    }
                }
            } catch (e) {}

            // Render UI to reflect hydrated state — wait until `render` is defined
            const ensureRenderThen = (cb, attempts = 0) => {
                if (typeof render === 'function') {
                    try { cb(); } catch (e) { console.warn('Error while running hydrated render:', e); }
                    return;
                }
                if (attempts > 50) {
                    console.warn('render() not available after waiting; skipping hydrated render.');
                    return;
                }
                setTimeout(() => ensureRenderThen(cb, attempts + 1), 50);
            };
            ensureRenderThen(() => {
                try { renderPagesBar(); } catch (e) {}
                try { render(); } catch (e) {}
            });
        }
    } catch (e) {
        // fail silently — builder will show default empty page
        console.warn('Failed to hydrate server survey:', e);
    }
    // Debug: log server survey so we can inspect why elements may be missing
    try {
        const _dbg = {!! isset($survey) ? json_encode($survey, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};
        if (_dbg) console.debug('Server survey payload (hydration):', _dbg);
        if (_dbg && (!_dbg.pages || (_dbg.pages && _dbg.pages.length && _dbg.pages.every(p => !p.elements || p.elements.length === 0)) ) ) {
            console.warn('Server survey has no elements in pages; check Form_json structure.');
        }
    } catch (ee) {}

    // DOM Elements
    const dropZone = document.getElementById('dropZone');
    const emptyState = document.getElementById('emptyState');
    const propertiesPanel = document.getElementById('propertiesPanel');
    const noSelection = document.getElementById('noSelection');
    const addQuestionBtn = document.getElementById('addQuestionBtn');
    const addPageBtn = document.getElementById('addPageBtn');
    const nextBtn = document.getElementById('nextBtn');
    const zoomInBtn = document.getElementById('zoomInBtn');
    const zoomOutBtn = document.getElementById('zoomOutBtn');
    const fitScreenBtn = document.getElementById('fitScreenBtn');

    // Add Question button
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

    // Add Page button
    if (addPageBtn) {
        addPageBtn.addEventListener('click', () => {
            const newPage = createPage('หน้าที่ ' + (state.pages.length + 1));
            state.pages.push(newPage);
            currentPageIndex = state.pages.length - 1;
            state.elements = state.pages[currentPageIndex].elements;
            renderPagesBar();
            render();
            selectedId = null;
            propertiesPanel.classList.add('hidden');
            noSelection.classList.remove('hidden');
        });
    }

    // Next button
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            alert('ไปที่ขั้นตอนถัดไป (ยังไม่เปิดใช้งาน)');
        });
    }

    // Zoom Logic
    let currentZoom = 1;

    function updateZoom() {
        dropZone.style.transform = `scale(${currentZoom})`;
        dropZone.style.transformOrigin = 'top center';
    }

    if (zoomInBtn) {
        zoomInBtn.addEventListener('click', () => {
            if (currentZoom < 1.5) {
                currentZoom += 0.1;
                updateZoom();
            }
        });
    }

    if (zoomOutBtn) {
        zoomOutBtn.addEventListener('click', () => {
            if (currentZoom > 0.5) {
                currentZoom -= 0.1;
                updateZoom();
            }
        });
    }

    if (fitScreenBtn) {
        fitScreenBtn.addEventListener('click', () => {
            currentZoom = 1;
            updateZoom();
        });
    }

    function duplicateElement(id, e) {
        if (e) e.stopPropagation();
        const el = state.elements.find(e => e.id === id);
        if (!el) return;

        const newEl = JSON.parse(JSON.stringify(el));
        newEl.id = uid();
        newEl.label += ' (Copy)';

        const idx = state.elements.findIndex(e => e.id === id);
        state.elements.splice(idx + 1, 0, newEl);

        render();
        selectElement(newEl.id);
    }

    // Pages UI
    const pagesBar = document.getElementById('pagesBar');

    function renderPagesBar() {
        if (!pagesBar) return;
        pagesBar.innerHTML = '';
        state.pages.forEach((p, idx) => {
            const wrap = document.createElement('div');
            wrap.className = 'flex items-center gap-2';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className =
                `px-2 py-1 rounded text-sm ${idx === currentPageIndex ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-200'}`;
            btn.textContent = p.title;
            btn.addEventListener('click', () => {
                currentPageIndex = idx;
                state.elements = state.pages[currentPageIndex].elements;
                renderPagesBar();
                render();
                selectedId = null;
                propertiesPanel.classList.add('hidden');
                noSelection.classList.remove('hidden');
            });

            const del = document.createElement('button');
            del.type = 'button';
            del.title = 'ลบหน้านี้';
            del.className = 'text-red-500 hover:text-red-700 px-2 py-1';
            del.innerHTML =
                '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
            del.addEventListener('click', (ev) => {
                ev.stopPropagation();
                const confirmed = window.confirm(
                    'คุณแน่ใจหรือไม่ว่าต้องการลบหน้านี้? การลบจะทำให้เนื้อหาทั้งหมดของหน้านี้หายไป.'
                );
                if (!confirmed) return;
                if (state.pages.length <= 1) {
                    state.pages[0].elements = [];
                    state.elements = state.pages[0].elements;
                    state.pages[0].title = 'หน้าที่ 1';
                } else {
                    state.pages.splice(idx, 1);
                    state.pages.forEach((pp, i) => pp.title = 'หน้าที่ ' + (i + 1));
                    if (currentPageIndex > idx) currentPageIndex -= 1;
                    else if (currentPageIndex === idx) currentPageIndex = Math.max(0, Math.min(idx,
                        state.pages.length - 1));
                    state.elements = state.pages[currentPageIndex].elements;
                }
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
        const pageTitle = document.getElementById('pageTitle');
        if (pageTitle) pageTitle.textContent = state.pages[currentPageIndex].title;
    }
    setTimeout(renderPagesBar, 0);

    // Property panel elements
    const propId = document.getElementById('propId');
    const propLabel = document.getElementById('propLabel');
    const propPlaceholder = document.getElementById('propPlaceholder');
    const propRequired = document.getElementById('propRequired');
    const optionsList = document.getElementById('optionsList');
    const addOptionBtn = document.getElementById('addOptionBtn');
    const imageUploadGroup = document.getElementById('imageUploadGroup');
    const propImageFiles = document.getElementById('propImageFiles');
    const propImagePreview = document.getElementById('propImagePreview');
    const videoGroup = document.getElementById('videoGroup');
    const propVideoUrl = document.getElementById('propVideoUrl');
    const propVideoPreview = document.getElementById('propVideoPreview');
    const optionsGroup = document.getElementById('optionsGroup');
    const deleteBtn = document.getElementById('deleteBtn');
    const ratingGroup = document.getElementById('ratingGroup');
    const propRatingMax = document.getElementById('propRatingMax');
    const ratingDecrease = document.getElementById('ratingDecrease');
    const ratingIncrease = document.getElementById('ratingIncrease');

    // Panel properties
    const panelSettingsGroup = document.getElementById('panelSettingsGroup');
    const propPanelCount = document.getElementById('propPanelCount');
    const propPanelAllowAdd = document.getElementById('propPanelAllowAdd');
    const propPanelAllowRemove = document.getElementById('propPanelAllowRemove');
    const propPanelAddRowText = document.getElementById('propPanelAddRowText');

    // Slider controls
    const sliderGroup = document.getElementById('sliderGroup');
    const propSliderMin = document.getElementById('propSliderMin');
    const propSliderMax = document.getElementById('propSliderMax');
    const propSliderStep = document.getElementById('propSliderStep');
    const sliderMinDecrease = document.getElementById('sliderMinDecrease');
    const sliderMinIncrease = document.getElementById('sliderMinIncrease');
    const sliderMaxDecrease = document.getElementById('sliderMaxDecrease');
    const sliderMaxIncrease = document.getElementById('sliderMaxIncrease');
    const sliderStepDecrease = document.getElementById('sliderStepDecrease');
    const sliderStepIncrease = document.getElementById('sliderStepIncrease');
</script>
