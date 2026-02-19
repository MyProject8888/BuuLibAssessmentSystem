<script>
(function(){
    const modal = document.getElementById('themeModal');
    const openBtn = document.getElementById('customizeBtn');
    const openDesignBtn = document.getElementById('designBtn');
    const closeBtn = document.getElementById('closeThemeModal');
    const resetBtn = document.getElementById('resetThemeBtn');
    const scope = document.getElementById('surveyBuilderScope');
    const previewModal = document.getElementById('previewModal');
    const inputs = {
        primary: document.getElementById('themePrimary'),
        secondary: document.getElementById('themeSecondary'),
        third: document.getElementById('themeThird'),
        bgSoft: document.getElementById('themeBgSoft'),
    };

    function normalizeHex(hex){
        if (!hex) return null;
        let s = String(hex).trim();
        if (!s.startsWith('#')) s = '#' + s;
        if (s.length === 4){
            s = '#' + s[1] + s[1] + s[2] + s[2] + s[3] + s[3];
        }
        return s.toUpperCase();
    }
    function hexToRgb(hex){
        const s = normalizeHex(hex);
        if (!s || s.length !== 7) return { r: 0, g: 0, b: 0 };
        return {
            r: parseInt(s.slice(1,3), 16),
            g: parseInt(s.slice(3,5), 16),
            b: parseInt(s.slice(5,7), 16),
        };
    }
    function onColorFor(bgHex){
        const { r, g, b } = hexToRgb(bgHex);
        const yiq = (r * 299 + g * 587 + b * 114) / 1000;
        return yiq >= 160 ? '#000000' : '#FFFFFF';
    }

    function applyTheme(theme){
        const targets = [];
        if (scope) targets.push(scope);
        if (previewModal) targets.push(previewModal);
        if (!targets.length) targets.push(document.documentElement);
        targets.forEach((t) => {
            const p = theme.primary ? normalizeHex(theme.primary) : null;
            const s = theme.secondary ? normalizeHex(theme.secondary) : null;
            const th = theme.third ? normalizeHex(theme.third) : null;
            const bg = theme.bgSoft ? normalizeHex(theme.bgSoft) : null;
            if (p) t.style.setProperty('--color-primary', p);
            if (s) t.style.setProperty('--color-secondary', s);
            if (th) t.style.setProperty('--color-third', th);
            if (bg) t.style.setProperty('--bg-soft', bg);
            const onP = onColorFor(p || '#1F60E3');
            const onT = onColorFor(th || '#FFBB00');
            t.style.setProperty('--on-primary', onP);
            t.style.setProperty('--on-third', onT);
        });
    }

    window.getCurrentTheme = function(){
        return {
            primary: inputs.primary ? inputs.primary.value : null,
            secondary: inputs.secondary ? inputs.secondary.value : null,
            third: inputs.third ? inputs.third.value : null,
            bgSoft: inputs.bgSoft ? inputs.bgSoft.value : null,
        };
    };

    function markDirty(){
        if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
    }

    function hydrateThemeFromServer(){
        try {
            const serverSurvey = {!! isset($survey) ? json_encode($survey, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};
            const serverTheme = serverSurvey && serverSurvey.theme ? serverSurvey.theme : null;
            const defPrimary = '#1F60E3';
            const defSecondary = '#FFFFFF';
            const defThird = '#FFBB00';
            const defBgSoft = '#EEEEEE';

            if (serverTheme){
                if (inputs.primary) inputs.primary.value = normalizeHex(serverTheme.primary) || defPrimary;
                if (inputs.secondary) inputs.secondary.value = normalizeHex(serverTheme.secondary) || defSecondary;
                if (inputs.third) inputs.third.value = normalizeHex(serverTheme.third) || defThird;
                if (inputs.bgSoft) inputs.bgSoft.value = normalizeHex(serverTheme.bgSoft) || defBgSoft;
                applyTheme({
                    primary: inputs.primary?.value || defPrimary,
                    secondary: inputs.secondary?.value || defSecondary,
                    third: inputs.third?.value || defThird,
                    bgSoft: inputs.bgSoft?.value || defBgSoft,
                });
            } else {
                if (inputs.primary && !inputs.primary.value) inputs.primary.value = defPrimary;
                if (inputs.secondary && !inputs.secondary.value) inputs.secondary.value = defSecondary;
                if (inputs.third && !inputs.third.value) inputs.third.value = defThird;
                if (inputs.bgSoft && !inputs.bgSoft.value) inputs.bgSoft.value = defBgSoft;
                applyTheme({
                    primary: inputs.primary?.value || defPrimary,
                    secondary: inputs.secondary?.value || defSecondary,
                    third: inputs.third?.value || defThird,
                    bgSoft: inputs.bgSoft?.value || defBgSoft,
                });
            }
        } catch (e) {}
    }

    function openModal(){
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        if (typeof window.recreateLucide === 'function') window.recreateLucide();
    }
    function closeModal(){
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    if (openBtn) openBtn.addEventListener('click', openModal);
    if (openDesignBtn) openDesignBtn.addEventListener('click', openModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (modal){
        modal.addEventListener('click', (ev) => {
            if (ev.target === modal) closeModal();
        });
    }

    Object.values(inputs).forEach((el) => {
        if (!el) return;
        el.addEventListener('input', () => {
            applyTheme(window.getCurrentTheme());
            markDirty();
        });
        el.addEventListener('change', () => {
            applyTheme(window.getCurrentTheme());
            markDirty();
        });
    });

    if (resetBtn){
        resetBtn.addEventListener('click', () => {
            if (inputs.primary) inputs.primary.value = '#1F60E3';
            if (inputs.secondary) inputs.secondary.value = '#FFFFFF';
            if (inputs.third) inputs.third.value = '#FFBB00';
            if (inputs.bgSoft) inputs.bgSoft.value = '#EEEEEE';
            applyTheme(window.getCurrentTheme());
            markDirty();
        });
    }

    hydrateThemeFromServer();
})();
</script>
