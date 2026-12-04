document.querySelectorAll('.smn-product-menu').forEach(function (menu) {
    const trigger = menu.querySelector('.smn-product-menu__trigger');
    const dropdown = menu.querySelector('.smn-product-menu__dropdown');
    const categories = Array.from(menu.querySelectorAll('.smn-product-menu__category'));
    const firstExpandable = categories.find(function (category) {
        return category.querySelector('.smn-product-menu__panel');
    });
    const desktop = window.matchMedia('(min-width: 1080px)');
    let closeTimer;
    let openedByHover = false;

    function select(category) {
        categories.forEach(function (item) {
            const active = item === category;
            item.classList.toggle('is-active', active);
            const toggle = item.querySelector('.smn-product-menu__category-toggle');
            const panel = item.querySelector('.smn-product-menu__panel');
            if (toggle) toggle.setAttribute('aria-expanded', String(active));
            if (panel) panel.hidden = !active;
        });
    }

    function position() {
        dropdown.style.removeProperty('--product-menu-offset');
        if (!desktop.matches) return;
        const rect = dropdown.getBoundingClientRect();
        const offset = Math.max(16 - rect.left, Math.min(0, window.innerWidth - 16 - rect.right));
        dropdown.style.setProperty('--product-menu-offset', offset + 'px');
    }

    function open() {
        window.clearTimeout(closeTimer);
        if (desktop.matches && !menu.querySelector('.smn-product-menu__category.is-active')) {
            select(firstExpandable);
        }
        dropdown.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        position();
    }

    function close() {
        window.clearTimeout(closeTimer);
        openedByHover = false;
        dropdown.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
    }

    select(desktop.matches ? firstExpandable : null);
    close();
    menu.classList.add('is-enhanced');

    trigger.addEventListener('click', function () {
        if (trigger.getAttribute('aria-expanded') === 'true' && !openedByHover) close();
        else open();
        openedByHover = false;
    });
    menu.addEventListener('pointerenter', function (event) {
        if (desktop.matches && event.pointerType === 'mouse') {
            openedByHover = trigger.getAttribute('aria-expanded') !== 'true';
            open();
        }
    });
    menu.addEventListener('pointerleave', function (event) {
        if (desktop.matches && event.pointerType === 'mouse' && !menu.contains(document.activeElement)) {
            closeTimer = window.setTimeout(close, 150);
        }
    });
    menu.addEventListener('focusout', function (event) {
        if (!menu.contains(event.relatedTarget)) close();
    });
    menu.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && trigger.getAttribute('aria-expanded') === 'true') {
            event.preventDefault();
            event.stopPropagation();
            close();
            trigger.focus();
        }
        if (event.key === 'ArrowDown' && event.target === trigger) {
            event.preventDefault();
            open();
            const first = dropdown.querySelector('a');
            if (first) first.focus();
        }
    });
    document.addEventListener('pointerdown', function (event) {
        if (!menu.contains(event.target)) close();
    });
    categories.forEach(function (category) {
        const row = category.querySelector('.smn-product-menu__category-row');
        row.addEventListener('pointerenter', function (event) {
            if (desktop.matches && event.pointerType === 'mouse') select(category);
        });
        row.addEventListener('focusin', function () {
            if (desktop.matches) select(category);
        });
        const toggle = category.querySelector('.smn-product-menu__category-toggle');
        if (toggle) {
            toggle.addEventListener('click', function () {
                select(category.classList.contains('is-active') && !desktop.matches ? null : category);
            });
        }
    });
    window.addEventListener('resize', function () {
        if (!dropdown.hidden) position();
    });
    desktop.addEventListener('change', close);
});
