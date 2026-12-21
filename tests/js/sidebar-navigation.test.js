import assert from 'node:assert/strict';
import test from 'node:test';
import { initSidebarNavigation, refreshSidebarNavigation } from '../../resources/js/sidebar-navigation.js';

test('selecting a group shows only its links and opens its first page', () => {
    const listeners = {};
    const navigated = [];
    const makeLink = (group, path) => ({
        dataset: { sidebarGroup: group, sidebarItem: `${group}-link`, activeStrict: 'true' },
        href: `http://localhost${path}`,
        classList: { add() {}, remove() {} },
        toggleAttribute() {},
    });
    const workspaceLink = makeLink('workspace', '/dashboard');
    const progressLink = makeLink('progress', '/onboarding');
    const panels = [
        { dataset: { sidebarGroup: 'workspace', groupActive: 'true' }, hidden: false, querySelector: () => workspaceLink },
        { dataset: { sidebarGroup: 'progress', groupActive: 'false' }, hidden: true, querySelector: () => progressLink },
    ];
    const select = {
        value: 'workspace',
        matches: (selector) => selector === '[data-sidebar-group-select]',
    };
    const nav = {
        dataset: { serverActiveGroup: 'workspace' },
        contains: (element) => element === select,
        querySelector: () => select,
        querySelectorAll: (selector) => selector === '[data-sidebar-group-panel]' ? panels : [workspaceLink, progressLink],
    };

    let state = null;
    globalThis.document = {
        getElementById: (id) => id === 'efg-sidebar-navigation' ? nav : state,
        addEventListener: (event, listener) => { listeners[event] = listener; },
    };
    globalThis.window = {
        location: { href: 'http://localhost/dashboard' },
        Livewire: { navigate: (url) => navigated.push(url) },
    };

    initSidebarNavigation();
    select.value = 'progress';
    listeners.change({ target: select });

    assert.deepEqual(panels.map((panel) => panel.hidden), [true, false]);
    assert.deepEqual(navigated, ['http://localhost/onboarding']);

    panels[0].dataset.groupActive = 'false';
    panels[1].dataset.groupActive = 'true';
    nav.dataset.serverActiveGroup = 'progress';
    window.location.href = 'http://localhost/onboarding';
    refreshSidebarNavigation();

    assert.equal(select.value, 'progress');
    assert.deepEqual(panels.map((panel) => panel.hidden), [true, false]);

    panels[0].dataset.groupActive = 'true';
    panels[1].dataset.groupActive = 'false';
    nav.dataset.serverActiveGroup = 'workspace';
    window.location.href = 'http://localhost/dashboard';
    refreshSidebarNavigation();

    assert.equal(select.value, 'workspace');
    assert.deepEqual(panels.map((panel) => panel.hidden), [false, true]);

    state = {
        dataset: {
            menuSignature: 'same-menu',
            activeGroups: '["progress"]',
            activeItems: '["progress-link"]',
            activeGroup: 'progress',
        },
    };
    refreshSidebarNavigation();

    assert.equal(select.value, 'progress');
    assert.deepEqual(panels.map((panel) => panel.hidden), [true, false]);
});
