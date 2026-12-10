const TOP_ACTIVE = ['bg-[#C8A24A]', 'text-[#0B1F3A]'];
const TOP_INACTIVE = ['text-slate-200', 'hover:bg-white/10', 'hover:text-white'];
const CHILD_ACTIVE = ['bg-white', 'text-[#0B1F3A]'];
const CHILD_INACTIVE = ['text-slate-300', 'hover:bg-white/10', 'hover:text-white'];

let documentListenersBound = false;
let selectedGroup = null;

function getNav() {
    return document.getElementById('efg-sidebar-navigation');
}

function selectGroup(nav, group) {
    const select = nav.querySelector('[data-sidebar-group-select]');
    const panels = [...nav.querySelectorAll('[data-sidebar-group-panel]')];
    const panel = panels.find((entry) => entry.dataset.sidebarGroup === group);

    if (! select || ! panel) {
        return null;
    }

    selectedGroup = group;
    select.value = group;
    panels.forEach((entry) => {
        entry.hidden = entry !== panel;
    });

    return panel;
}

function linkStyleGroups(link) {
    return link.dataset.sidebarGroup ? { active: CHILD_ACTIVE, inactive: CHILD_INACTIVE } : { active: TOP_ACTIVE, inactive: TOP_INACTIVE };
}

function applyLinkActiveState(link, active) {
    const styles = linkStyleGroups(link);

    link.classList.remove(...styles.active, ...styles.inactive);
    link.classList.add(...(active ? styles.active : styles.inactive));
    link.toggleAttribute('data-sidebar-active', active);
}

function syncActiveLinkFromUrl(nav) {
    const current = new URL(window.location.href);
    let matched = null;

    nav.querySelectorAll('[data-sidebar-link]').forEach((link) => {
        let active = false;

        try {
            const target = new URL(link.href, window.location.href);

            if (target.origin !== current.origin) {
                active = false;
            } else if (link.dataset.activeStrict === 'true') {
                active = target.pathname.replace(/\/$/, '') === current.pathname.replace(/\/$/, '')
                    && target.search === current.search;
            } else {
                const targetPath = target.pathname.replace(/\/$/, '') || '/';
                const currentPath = current.pathname.replace(/\/$/, '') || '/';

                active = currentPath === targetPath || currentPath.startsWith(`${targetPath}/`);
            }
        } catch {
            active = false;
        }

        applyLinkActiveState(link, active);

        if (active) {
            matched = link;
        }
    });

    return matched;
}

function bindDocumentListeners() {
    if (documentListenersBound) {
        return;
    }

    documentListenersBound = true;

    document.addEventListener('change', (event) => {
        const nav = getNav();
        const select = event.target;

        if (! nav || ! select.matches('[data-sidebar-group-select]') || ! nav.contains(select)) {
            return;
        }

        const panel = selectGroup(nav, select.value);
        const firstLink = panel?.querySelector('[data-sidebar-link]');

        if (firstLink) {
            if (window.Livewire?.navigate) {
                window.Livewire.navigate(firstLink.href);
            } else {
                window.location.assign(firstLink.href);
            }
        }
    });

    document.addEventListener('click', (event) => {
        const nav = getNav();

        if (! nav) {
            return;
        }

        const link = event.target.closest('[data-sidebar-link]');

        if (! link || ! nav.contains(link)) {
            return;
        }

        nav.querySelectorAll('[data-sidebar-link]').forEach((entry) => applyLinkActiveState(entry, entry === link));

        selectedGroup = link.dataset.sidebarGroup || null;
    });
}

export function initSidebarNavigation() {
    bindDocumentListeners();

    const nav = getNav();

    if (! nav) {
        return;
    }

    const selectedPanel = [...nav.querySelectorAll('[data-sidebar-group-panel]')]
        .find((panel) => panel.dataset.sidebarGroup === selectedGroup && panel.dataset.groupActive === 'true');
    selectGroup(nav, selectedPanel?.dataset.sidebarGroup || nav.dataset.serverActiveGroup);
    syncActiveLinkFromUrl(nav);
}

export function refreshSidebarNavigation() {
    initSidebarNavigation();
}
