import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import vm from 'node:vm';

const layout = readFileSync(new URL('../../resources/views/layouts/app.blade.php', import.meta.url), 'utf8');
const script = layout.match(/<script data-sidebar-toggle-controller>([\s\S]*?)<\/script>/)?.[1];

function setup(isDesktop) {
    assert.ok(script, 'Sidebar controller must be present in the layout');

    const listeners = {};
    const viewport = { matches: isDesktop };
    const elements = {};
    const window = {
        matchMedia: () => viewport,
        addEventListener: (type, callback) => {
            listeners[type] = [...(listeners[type] ?? []), callback];
        },
    };
    const document = {
        getElementById: (id) => elements[id] ?? null,
        addEventListener: window.addEventListener,
    };
    const context = vm.createContext({ window, document });

    function replaceElements() {
        const classes = new Set();
        elements['main-sidebar'] = {
            style: {},
            classList: {
                toggle: (name, enabled) => enabled ? classes.add(name) : classes.delete(name),
                contains: (name) => classes.has(name),
            },
        };
        elements['sidebar-toggle'] = {
            attributes: {},
            setAttribute(name, value) { this.attributes[name] = value; },
        };
        elements['sidebar-backdrop'] = { style: {} };
    }

    function dispatch(type, id) {
        for (const listener of listeners[type] ?? []) {
            listener({ target: { closest: (selector) => selector === `#${id}` ? elements[id] : null } });
        }
    }

    replaceElements();
    vm.runInContext(script, context);

    return { elements, viewport, dispatch, replaceElements, runAgain: () => vm.runInContext(script, context) };
}

test('desktop toggle collapses and reopens without Alpine', () => {
    const { elements, dispatch } = setup(true);
    const sidebar = elements['main-sidebar'];
    const toggle = elements['sidebar-toggle'];

    assert.equal(toggle.attributes['aria-expanded'], 'true');
    dispatch('click', 'sidebar-toggle');
    assert.equal(sidebar.style.width, '0px');
    assert.equal(toggle.attributes['aria-expanded'], 'false');
    dispatch('click', 'sidebar-toggle');
    assert.equal(sidebar.style.width, '');
    assert.equal(toggle.attributes['aria-expanded'], 'true');
});

test('mobile toggle and backdrop close correctly across viewport changes', () => {
    const { elements, viewport, dispatch } = setup(false);
    const sidebar = elements['main-sidebar'];
    const backdrop = elements['sidebar-backdrop'];
    const toggle = elements['sidebar-toggle'];

    assert.equal(toggle.attributes['aria-expanded'], 'false');
    dispatch('click', 'sidebar-toggle');
    assert.equal(sidebar.classList.contains('translate-x-0'), true);
    assert.equal(backdrop.style.display, 'block');
    assert.equal(toggle.attributes['aria-expanded'], 'true');
    dispatch('click', 'sidebar-backdrop');
    assert.equal(sidebar.classList.contains('translate-x-0'), false);
    assert.equal(backdrop.style.display, 'none');

    dispatch('click', 'sidebar-toggle');
    viewport.matches = true;
    dispatch('resize');
    assert.equal(backdrop.style.display, 'none');
    viewport.matches = false;
    dispatch('resize');
    assert.equal(toggle.attributes['aria-expanded'], 'false');
});

test('Livewire navigation resets state without duplicating click handlers', () => {
    const { elements, dispatch, replaceElements, runAgain } = setup(true);

    dispatch('click', 'sidebar-toggle');
    replaceElements();
    runAgain();
    dispatch('livewire:navigated');
    assert.equal(elements['sidebar-toggle'].attributes['aria-expanded'], 'true');
    dispatch('click', 'sidebar-toggle');
    assert.equal(elements['main-sidebar'].style.width, '0px');
});
