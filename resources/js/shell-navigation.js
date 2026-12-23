let accessKey = null;
let initialized = false;
let menuLinksBound = false;

export function isMenuDestinationLink(link) {
    const nav = document.getElementById('efg-sidebar-navigation');

    if (! window.Livewire?.navigate || ! link || ! nav || ! link.closest('main') || link.hash || link.hasAttribute('download')
        || (link.target && link.target !== '_self') || link.hasAttribute('onclick')
        || link.closest('[wire\\:click]')
        || [...link.attributes].some((attribute) => attribute.name.startsWith('wire:'))) {
        return false;
    }

    return [...nav.querySelectorAll('[data-sidebar-link]')].some((entry) => entry.href === link.href
        && (typeof entry.hasAttribute !== 'function' || entry.hasAttribute('wire:navigate')));
}

export function bindMenuDestinationLinks() {
    if (menuLinksBound) return;

    menuLinksBound = true;
    window.efgIsMenuDestinationLink = isMenuDestinationLink;
    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
            || ! window.Livewire?.navigate) return;

        const link = event.target.closest('a[href]');

        if (isMenuDestinationLink(link)) {
            event.preventDefault();
            window.Livewire.navigate(link.href);
        }
    });
}

export function syncTopbar() {
    const state = document.getElementById('efg-topbar-state');
    const topbar = document.querySelector('[x-persist^="efg-topbar-"]');

    if (! state || ! topbar) {
        return;
    }

    if (accessKey !== null && accessKey !== state.dataset.accessKey) {
        window.location.reload();

        return;
    }

    accessKey = state.dataset.accessKey;

    for (const [selector, value] of [
        ['[data-topbar-name]', state.dataset.userName],
        ['[data-topbar-email]', state.dataset.userEmail],
        ['[data-topbar-rank-role]', state.dataset.userRankRole],
    ]) {
        topbar.querySelectorAll(selector).forEach((element) => {
            if (value !== undefined) element.textContent = value;
        });
    }

    const tasks = topbar.querySelector('[data-topbar-tasks]');
    if (tasks) tasks.title = state.dataset.taskTitle;

    for (const name of ['avatar', 'agenda']) {
        const target = topbar.querySelector(`[data-topbar-${name}]`);
        const template = state.querySelector(`template[data-topbar-${name}]`);

        if (target && template && target.innerHTML !== template.innerHTML) {
            target.replaceChildren(template.content.cloneNode(true));
        }
    }

    if (initialized && window.Livewire) {
        window.Livewire.dispatch('my-tasks-changed');
        window.Livewire.dispatch('notifications-updated');
    }

    initialized = true;
}

export function applyTopbarProfilePhoto(photoUrl) {
    const avatarRoots = [
        document.querySelector('[x-persist^="efg-topbar-"] [data-topbar-avatar]'),
        document.getElementById('efg-topbar-state')?.querySelector('template[data-topbar-avatar]')?.content,
    ];

    for (const root of avatarRoots) {
        const frame = root?.querySelector?.('span') ?? root?.firstElementChild ?? root;

        if (! frame) {
            continue;
        }

        const image = frame.querySelector?.('img');
        const fallback = frame.querySelector?.('[data-avatar-fallback]');

        if (photoUrl) {
            if (image) {
                image.src = photoUrl;
                image.classList.remove('hidden');
            } else {
                const nextImage = document.createElement('img');
                nextImage.src = photoUrl;
                nextImage.alt = 'profile photo';
                nextImage.className = 'h-full w-full object-cover';
                frame.insertBefore(nextImage, fallback ?? frame.firstChild);
            }

            fallback?.classList.add('hidden');
        } else if (image) {
            image.remove();
            fallback?.classList.remove('hidden');
        }
    }
}

export function closeMobileSidebar() {
    const shell = window.Alpine?.store('appShell');

    if (shell && ! shell.isDesktop) {
        shell.sidebarOpen = false;
    }
}
