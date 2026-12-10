import { initializeDashboard } from './dashboard-shell.js';
import { initializeChat } from './order-messages.js';

let pending;
let submitting = false;
let disposeChat;
let renderedUrl = new URL(location.href);
const scrollPositions = new Map();
const pageSession = Date.now();
let pageNumber = 0;
const nextPageKey = () => `${pageSession}-${++pageNumber}`;
let pageKey = history.state?.pageKey ?? nextPageKey();
history.replaceState({ ...history.state, pageKey }, '');

function refreshIcons() {
    window.lucide?.createIcons();
}

function initializePage() {
    initializeDashboard();
    disposeChat = initializeChat();
    refreshIcons();
}

function restoreScroll(url, scroll) {
    if (scroll !== undefined || !url.hash) {
        window.scrollTo(0, scroll ?? 0);
        return;
    }

    try {
        document.getElementById(decodeURIComponent(url.hash.slice(1)))?.scrollIntoView();
    } catch {
        window.scrollTo(0, 0);
    }
}

function hasDifferentPageScripts(page) {
    const signature = (script) => `${script.type}:${script.src || script.textContent.trim()}`;
    const currentScripts = [...document.head.querySelectorAll('script')].map(signature);
    const nextScripts = [...page.head.querySelectorAll('script')].map(signature);
    return currentScripts.length !== nextScripts.length
        || currentScripts.some((script, index) => script !== nextScripts[index]);
}

async function prepareStyles(page, signal) {
    const styles = [...document.head.querySelectorAll('link[rel="stylesheet"]:not([data-shared-style])')];
    const incoming = [...page.head.querySelectorAll('link[rel="stylesheet"]:not([data-shared-style])')];
    const added = [];
    const links = incoming.map((source) => {
        const existing = styles.find((link) => link.href === source.href);
        if (existing) return { link: existing, ready: Promise.resolve() };

        const link = document.importNode(source, true);
        link.media = 'not all';
        added.push(link);
        const ready = new Promise((resolve, reject) => {
            link.addEventListener('load', resolve, { once: true });
            link.addEventListener('error', reject, { once: true });
            signal.addEventListener('abort', reject, { once: true });
        });
        document.head.append(link);
        return { link, ready };
    });

    try {
        await Promise.all(links.map(({ ready }) => ready));
        if (signal.aborted) throw signal.reason;
    } catch (error) {
        added.forEach((link) => link.remove());
        throw error;
    }

    styles.filter((style) => !links.some(({ link }) => link === style)).forEach((style) => style.remove());
    links.forEach(({ link }, index) => {
        document.head.append(link);
        link.media = incoming[index].media;
    });
}

async function navigate(url, { pop = false, scroll, form, data } = {}) {
    pending?.abort();
    const request = new AbortController();
    pending = request;
    document.documentElement.classList.add('is-navigating');

    try {
        const response = await fetch(url, {
            method: form ? 'POST' : 'GET',
            body: data,
            cache: 'no-store',
            signal: request.signal,
            headers: { Accept: 'text/html' },
        });
        if (!response.headers.get('content-type')?.includes('text/html')) throw new Error('Page unavailable');

        const destination = new URL(response.url);
        if (destination.origin !== location.origin) throw new Error('External destination');
        if (!response.redirected) destination.hash = url.hash;
        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        if (!page.body.hasAttribute('data-page-navigation')
            || document.body.querySelector('script')
            || page.body.querySelector('script')
            || hasDifferentPageScripts(page)) {
            throw new Error('Full navigation required');
        }

        await prepareStyles(page, request.signal);
        if (request.signal.aborted) return;

        if (pop || (form && destination.href === renderedUrl.href)) {
            if (form) scroll = window.scrollY;
            pageKey = history.state?.pageKey ?? nextPageKey();
            history.replaceState({ ...history.state, pageKey }, '', destination);
        } else {
            pageKey = nextPageKey();
            history.pushState({ pageKey }, '', destination);
        }

        disposeChat?.();
        document.body.replaceChildren(...page.body.childNodes);
        document.title = page.title;
        document.documentElement.lang = page.documentElement.lang;
        renderedUrl = destination;
        const focus = document.querySelector('main h1, h1') ?? document.querySelector('main');
        if (focus) {
            focus.tabIndex = -1;
            focus.focus({ preventScroll: true });
        }
        restoreScroll(destination, scroll);
        initializePage();
    } catch {
        if (request.signal.aborted) return;
        if (form) {
            const notice = document.createElement('p');
            notice.dataset.pageFormError = '';
            notice.setAttribute('role', 'alert');
            notice.textContent = 'Hasil pengiriman belum bisa ditampilkan. Periksa halaman sebelum mencoba lagi.';
            form.querySelector('[data-page-form-error]')?.remove();
            form.append(notice);
        } else if (pop) {
            location.replace(url);
        } else {
            location.assign(url);
        }
    } finally {
        if (pending === request) {
            pending = null;
            document.documentElement.classList.remove('is-navigating');
        }
    }
}

document.addEventListener('click', (event) => {
    const link = event.target.closest?.('a[href]');
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
        || link.target || link.hasAttribute('download') || link.hasAttribute('data-full-navigation') || link.relList.contains('external')) return;

    const url = new URL(link.href);
    if (url.origin !== location.origin || !['http:', 'https:'].includes(url.protocol)
        || (url.pathname === location.pathname && url.search === location.search && link.getAttribute('href').includes('#'))) return;

    event.preventDefault();
    if (submitting) return;
    navigate(url);
});

document.addEventListener('submit', async (event) => {
    const form = event.target;
    const button = event.submitter;
    if (event.defaultPrevented || form.hasAttribute('data-full-navigation') || form.target || button?.formTarget) return;

    const method = button?.getAttribute('formmethod')?.toLowerCase() ?? form.method;
    if (method !== 'post' && !(method === 'get' && form.hasAttribute('data-page-form'))) return;

    const url = new URL(button?.getAttribute('formaction') ?? form.action, location.href);
    if (url.origin !== location.origin) return;

    event.preventDefault();
    if (submitting) return;

    const fields = new FormData(form, button);
    if (method === 'get') {
        url.search = new URLSearchParams(fields);
        navigate(url);
        return;
    }

    const encoding = button?.getAttribute('formenctype') ?? form.enctype;
    const data = encoding === 'multipart/form-data' ? fields : new URLSearchParams(fields);
    submitting = true;
    if (button) button.disabled = true;
    try {
        await navigate(url, { form, data });
    } finally {
        if (button) button.disabled = false;
        submitting = false;
    }
});

window.addEventListener('popstate', (event) => {
    const url = new URL(location.href);
    const scroll = scrollPositions.get(event.state?.pageKey);
    if (url.pathname === renderedUrl.pathname && url.search === renderedUrl.search) {
        pending?.abort();
        pageKey = event.state?.pageKey ?? pageKey;
        restoreScroll(url, scroll);
        return;
    }

    navigate(url, { pop: true, scroll });
});

history.scrollRestoration = 'manual';
window.addEventListener('scroll', () => scrollPositions.set(pageKey, window.scrollY), { passive: true });
document.querySelector('[data-page-icons]')?.addEventListener('load', refreshIcons, { once: true });
initializePage();
