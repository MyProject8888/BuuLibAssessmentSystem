<script>
    // Drag & Drop
    document.querySelectorAll('.draggable-item').forEach(item => {
        item.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('type', item.dataset.type);
            e.dataTransfer.effectAllowed = 'copy';
        });

        // Tap-to-add for mobile: click to add element
        item.addEventListener('click', (e) => {
            const type = item.dataset.type;
            if (type) {
                // Check if a panel is selected, add as child
                const selectedPanel = state.elements.find(x => x.id === selectedId && x.type === 'paneldynamic');
                if (selectedPanel) {
                    addChildElement(selectedPanel.id, type);
                } else {
                    addElement(type);
                }
                
                // On mobile, close sidebar after adding
                if (window.innerWidth < 1024) {
                    const toolboxSidebar = document.getElementById('toolboxSidebar');
                    if (toolboxSidebar) {
                        toolboxSidebar.classList.add('hidden');
                        toolboxSidebar.classList.remove('flex');
                    }
                }
                
                // Scroll to new element
                setTimeout(() => {
                    const dropZone = document.getElementById('dropZone');
                    if (dropZone && dropZone.lastElementChild) {
                        dropZone.lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }, 100);
            }
        });
    });

    // compute drop index based on mouse Y relative to question cards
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
        // show insert indicator (optional)
        const idx = getDropIndexFromEvent(e);
        dropZone.dataset.insertIndex = String(idx);
    });

    dropZone.addEventListener('dragleave', (e) => {
        // only remove bg when leaving dropZone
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
            // adjust index if removing from earlier in list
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
                    // fallback
                    addElement(type);
                }
            } else {
                addElement(type);
            }
        }
    });

    function uid() {
        return 'q_' + Math.random().toString(36).substr(2, 9);
    }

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
