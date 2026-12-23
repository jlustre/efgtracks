import assert from 'node:assert/strict';
import test from 'node:test';
import { applyTopbarProfilePhoto, bindMenuDestinationLinks, isMenuDestinationLink, syncTopbar } from '../../resources/js/shell-navigation.js';

test('refreshes persistent topbar data and reloads if access changes', () => {
    const name = { textContent: '' };
    const email = { textContent: '' };
    const rank = { textContent: '' };
    const tasks = { title: '' };
    const topbar = {
        querySelectorAll: (selector) => ({
            '[data-topbar-name]': [name],
            '[data-topbar-email]': [email],
            '[data-topbar-rank-role]': [rank],
        })[selector],
        querySelector: (selector) => selector === '[data-topbar-tasks]' ? tasks : null,
    };
    const state = {
        dataset: { accessKey: 'member', userName: 'First', userEmail: 'first@example.test', userRankRole: 'Member', taskTitle: 'My Tasks' },
        querySelector: () => null,
    };
    const events = [];
    let reloads = 0;
    globalThis.document = {
        getElementById: () => state,
        querySelector: () => topbar,
    };
    globalThis.window = {
        Livewire: { dispatch: (event) => events.push(event) },
        location: { reload: () => { reloads++; } },
    };

    syncTopbar();
    state.dataset.userName = 'Updated';
    state.dataset.taskTitle = '2 open tasks';
    syncTopbar();

    assert.equal(name.textContent, 'Updated');
    assert.equal(email.textContent, 'first@example.test');
    assert.equal(rank.textContent, 'Member');
    assert.equal(tasks.title, '2 open tasks');
    assert.deepEqual(events, ['my-tasks-changed', 'notifications-updated']);

    state.dataset.accessKey = 'different-access';
    syncTopbar();
    assert.equal(reloads, 1);
});

test('navigates ordinary links to sidebar pages without intercepting downloads or other links', () => {
    const link = (href, attributes = {}) => ({
        href,
        hash: '',
        target: attributes.target || '',
        attributes: Object.keys(attributes).map((name) => ({ name })),
        hasAttribute: (name) => name in attributes,
        closest: (selector) => selector === 'main' ? {} : null,
    });
    const normal = link('http://localhost/tasks');
    const download = link('http://localhost/tasks', { download: '' });
    const other = link('http://localhost/export');
    const nav = { querySelectorAll: () => [{ href: 'http://localhost/tasks', hasAttribute: (name) => name === 'wire:navigate' }] };
    const listeners = {};
    const navigated = [];
    globalThis.document = {
        getElementById: () => nav,
        addEventListener: (event, listener) => { listeners[event] = listener; },
    };
    globalThis.window = {
        Livewire: { navigate: (url) => navigated.push(url) },
    };

    bindMenuDestinationLinks();
    assert.ok(isMenuDestinationLink(normal));
    assert.ok(! isMenuDestinationLink(download));
    assert.ok(! isMenuDestinationLink(other));

    let prevented = false;
    listeners.click({
        button: 0,
        target: { closest: () => normal },
        preventDefault: () => { prevented = true; },
    });
    assert.equal(prevented, true);
    assert.deepEqual(navigated, ['http://localhost/tasks']);
});

test('replaces the persisted topbar photo without waiting for navigation', () => {
    const image = { src: '/old.jpg', classList: { remove() {}, add() {} } };
    const fallback = { hidden: false, classList: { add(name) { fallback.hidden = name === 'hidden'; }, remove() { fallback.hidden = false; } } };
    const frame = {
        querySelector: (selector) => selector === 'img' ? image : selector === '[data-avatar-fallback]' ? fallback : null,
        insertBefore() {},
        firstChild: image,
    };
    const templateFrame = {
        querySelector: frame.querySelector,
        insertBefore() {},
        firstChild: image,
    };
    const avatar = { querySelector: () => frame, firstElementChild: frame };
    const template = { content: { querySelector: () => templateFrame, firstElementChild: templateFrame } };

    globalThis.document = {
        getElementById: (id) => id === 'efg-topbar-state' ? { querySelector: () => template } : null,
        querySelector: (selector) => selector.includes('data-topbar-avatar') ? avatar : null,
    };

    applyTopbarProfilePhoto('/new.jpg?v=2');

    assert.equal(image.src, '/new.jpg?v=2');
    assert.equal(fallback.hidden, true);
});
