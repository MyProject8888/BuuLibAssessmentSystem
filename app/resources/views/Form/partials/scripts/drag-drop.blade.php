<script>
    // Drag & Drop
    document.querySelectorAll('.draggable-item').forEach(item => {
        item.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('type', item.dataset.type);
            e.dataTransfer.effectAllowed = 'copy';
        });
    });

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('bg-blue-50/50');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('bg-blue-50/50');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('bg-blue-50/50');
        const movedId = e.dataTransfer.getData('move-card');
        if (movedId) {
            const from = state.elements.findIndex(x => x.id === movedId);
            if (from === -1) return;
            const item = state.elements.splice(from, 1)[0];
            state.elements.push(item);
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
            addElement(type);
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
