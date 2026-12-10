<<<<<<< HEAD
const SELECTED_GROUP_KEY = 'efgtrack.sidebar.selectedGroup';

const CHILD_ACTIVE = ['bg-white', 'text-[#0B1F3A]'];
=======
const OPEN_GROUPS_KEY = 'gwtrack.sidebar.openGroups';

const TOP_ACTIVE = ['bg-gw-accent', 'text-gw-primary'];
const TOP_INACTIVE = ['text-slate-200', 'hover:bg-white/10', 'hover:text-white'];
const CHILD_ACTIVE = ['bg-white', 'text-gw-primary'];
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
const CHILD_INACTIVE = ['text-slate-300', 'hover:bg-white/10', 'hover:text-white'];

let documentListenersBound = false;

function getNav() {
    return document.getElementById('gw-sidebar-navigation');
}

function readSavedSelectedGroup() {
    try {
        return localStorage.getItem(SELECTED_GROUP_KEY);
    } catch {
        return null;
    }
}

function persistSelectedGroup(group) {
    try {
        localStorage.setItem(SELECTED_GROUP_KEY, group);
    } catch {
        // Ignore storage failures (e.g. private browsing).
    }
}

function setSelectedGroup(nav, group) {
    const select = nav.querySelector('[data-sidebar-group-select]');
    const panels = nav.querySelectorAll('[data-sidebar-group-panel]');
    const hasGroup = [...panels].some((panel) => panel.dataset.sidebarGroup === group);

    if (! hasGroup) {
        return;
    }

    panels.forEach((panel) => {
        panel.hidden = panel.dataset.sidebarGroup !== group;
    });

    if (select && select.value !== group) {
        select.value = group;
    }

    persistSelectedGroup(group);
}

function navigateToFirstItem(nav, group) {
    const panel = nav.querySelector(`[data-sidebar-group-panel][data-sidebar-group="${group}"]`);
    const firstLink = panel?.querySelector('[data-sidebar-link]');

    if (! firstLink) {
        return;
    }

    try {
        const target = new URL(firstLink.href, window.location.href);
        const current = new URL(window.location.href);

<<<<<<< HEAD
        if (target.pathname.replace(/\/$/, '') === current.pathname.replace(/\/$/, '') && target.search === current.search) {
            return;
        }
    } catch {
        return;
    }

    if (window.Livewire?.navigate) {
        window.Livewire.navigate(firstLink.href);
    } else {
        firstLink.click();
    }
=======
function closeOtherGroups(nav, exceptGroup = '') {
    nav.querySelectorAll('[data-sidebar-group-button]').forEach((button) => {
        const group = button.dataset.sidebarGroup || '';

        if (group && group !== exceptGroup) {
            setGroupOpen(nav, group, false);
        }
    });
}

function openGroupExclusive(nav, group) {
    if (! group) {
        return;
    }

    closeOtherGroups(nav, group);
    setGroupOpen(nav, group, true);
}

function toggleGroup(nav, group) {
    const button = nav.querySelector(`[data-sidebar-group-button][data-sidebar-group="${group}"]`);

    if (! button) {
        return;
    }

    const willOpen = button.dataset.open !== 'true';

    if (willOpen) {
        openGroupExclusive(nav, group);
    } else {
        setGroupOpen(nav, group, false);
    }

    persistOpenGroups(nav);
}

function linkStyleGroups(link) {
    return link.dataset.sidebarGroup ? { active: CHILD_ACTIVE, inactive: CHILD_INACTIVE } : { active: TOP_ACTIVE, inactive: TOP_INACTIVE };
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
}

function applyLinkActiveState(link, active) {
    link.classList.remove(...CHILD_ACTIVE, ...CHILD_INACTIVE);
    link.classList.add(...(active ? CHILD_ACTIVE : CHILD_INACTIVE));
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

    if (matched?.dataset.sidebarGroup) {
<<<<<<< HEAD
        setSelectedGroup(nav, matched.dataset.sidebarGroup);
=======
        openGroupExclusive(nav, matched.dataset.sidebarGroup);
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
    }

    return matched;
}

function syncSelectedGroup(nav) {
    const serverActiveGroup = nav.dataset.serverActiveGroup || '';
    const savedGroup = readSavedSelectedGroup();
    const availableGroups = [...nav.querySelectorAll('[data-sidebar-group-panel]')]
        .map((panel) => panel.dataset.sidebarGroup);

    const group = [serverActiveGroup, savedGroup, availableGroups[0]]
        .find((candidate) => candidate && availableGroups.includes(candidate));

    if (group) {
        setSelectedGroup(nav, group);
    }
<<<<<<< HEAD
=======

    // Accordion: keep only one group open (prefer the route's active group).
    let activeGroup = '';

    if (serverActiveGroup && openGroups.includes(serverActiveGroup)) {
        activeGroup = serverActiveGroup;
    } else if (openGroups.length) {
        activeGroup = openGroups[openGroups.length - 1];
    }

    nav.querySelectorAll('[data-sidebar-group-button]').forEach((button) => {
        setGroupOpen(nav, button.dataset.sidebarGroup, button.dataset.sidebarGroup === activeGroup);
    });

    persistOpenGroups(nav);
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
}

function bindDocumentListeners() {
    if (documentListenersBound) {
        return;
    }

    documentListenersBound = true;

    document.addEventListener('change', (event) => {
        const select = event.target.closest('[data-sidebar-group-select]');
        const nav = getNav();

        if (! select || ! nav || ! nav.contains(select)) {
            return;
        }

        const group = select.value;

        setSelectedGroup(nav, group);
        navigateToFirstItem(nav, group);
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
<<<<<<< HEAD
=======

        const group = link.dataset.sidebarGroup || '';

        if (group) {
            openGroupExclusive(nav, group);
            persistOpenGroups(nav);
        }
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
    });
}

export function initSidebarNavigation() {
    bindDocumentListeners();

    const nav = getNav();

    if (! nav) {
        return;
    }

    syncSelectedGroup(nav);
    syncActiveLinkFromUrl(nav);
}

export function refreshSidebarNavigation() {
    initSidebarNavigation();
}
