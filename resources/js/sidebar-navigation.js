const TOP_ACTIVE = ['bg-[#C8A24A]', 'text-[#0B1F3A]'];
const TOP_INACTIVE = ['text-slate-200', 'hover:bg-white/10', 'hover:text-white'];
const CHILD_ACTIVE = ['bg-white', 'text-[#0B1F3A]'];
const CHILD_INACTIVE = ['text-slate-300', 'hover:bg-white/10', 'hover:text-white'];

let documentListenersBound = false;
let selectedGroup = null;
let menuSignature = null;
let intendedNavigation = null;

function normalizedPath(url) {
    const parsed = new URL(url, window.location.href);

    return parsed.pathname.replace(/\/$/, '') || '/';
}

function destinationReached(url) {
    const current = new URL(window.location.href);
    const target = new URL(url, window.location.href);

    if (normalizedPath(current.href) !== normalizedPath(target.href)) {
        return false;
    }

    return target.search === '' || current.search === target.search;
}

function rememberNavigation(url) {
    intendedNavigation = url;
}

function clearNavigationIntent() {
    intendedNavigation = null;
}

function restoreIntendedNavigation() {
    if (! intendedNavigation || destinationReached(intendedNavigation)) {
        return;
    }

    if (window.Livewire?.navigate) {
        window.Livewire.navigate(intendedNavigation);

        return;
    }

    window.location.assign(intendedNavigation);
}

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
            const usesSpaNavigation = typeof firstLink.hasAttribute === 'function'
                && firstLink.hasAttribute('wire:navigate');

            rememberNavigation(firstLink.href);

            if (usesSpaNavigation && window.Livewire?.navigate) {
                window.Livewire.navigate(firstLink.href);
            } else if (typeof firstLink.hasAttribute === 'function') {
                window.location.assign(firstLink.href);
            } else if (window.Livewire?.navigate) {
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
        rememberNavigation(link.href);
    });

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target.closest('a[href]');

        if (! link || link.hasAttribute('data-sidebar-link') || link.target === '_blank' || link.hasAttribute('download')) {
            return;
        }

        clearNavigationIntent();
    });

    document.addEventListener('livewire:navigated', restoreIntendedNavigation);

    if (typeof window.addEventListener === 'function') {
        window.addEventListener('popstate', clearNavigationIntent);
    }
}

export function initSidebarNavigation() {
    bindDocumentListeners();

    const nav = getNav();

    if (! nav) {
        return;
    }

    const state = document.getElementById('efg-sidebar-state');

    if (state) {
        if (menuSignature !== null && menuSignature !== state.dataset.menuSignature) {
            window.location.reload();

            return;
        }

        menuSignature = state.dataset.menuSignature;
        const activeGroups = JSON.parse(state.dataset.activeGroups);
        const activeItems = JSON.parse(state.dataset.activeItems);

        nav.querySelectorAll('[data-sidebar-group-panel]').forEach((panel) => {
            panel.dataset.groupActive = activeGroups.includes(panel.dataset.sidebarGroup) ? 'true' : 'false';
        });
        nav.querySelectorAll('[data-sidebar-link]').forEach((link) => {
            applyLinkActiveState(link, activeItems.includes(link.dataset.sidebarItem));
        });
    }

    const selectedPanel = [...nav.querySelectorAll('[data-sidebar-group-panel]')]
        .find((panel) => panel.dataset.sidebarGroup === selectedGroup && panel.dataset.groupActive === 'true');
    selectGroup(nav, selectedPanel?.dataset.sidebarGroup || state?.dataset.activeGroup || nav.dataset.serverActiveGroup);

    if (! state) {
        syncActiveLinkFromUrl(nav);
    }
}

export function refreshSidebarNavigation() {
    initSidebarNavigation();
}

export function resetSidebarNavigationState() {
    documentListenersBound = false;
    selectedGroup = null;
    menuSignature = null;
    intendedNavigation = null;
}
