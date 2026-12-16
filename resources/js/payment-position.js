const storageKey = 'pigeonholePaymentPosition';

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (event.defaultPrevented || !form.matches('[data-payment-form]')) return;
    const row = form.closest('tr');
    const search = document.querySelector('[data-table-search="outgoings-table"]');
    if (!row || !form.id) {
        console.warn('Unable to preserve payment position: the outgoing row is missing.');
        return;
    }

    try {
        sessionStorage.setItem(storageKey, JSON.stringify({
            path: window.location.pathname,
            formId: form.id,
            rowTop: row.getBoundingClientRect().top,
            x: window.scrollX,
            y: window.scrollY,
            search: search?.value ?? '',
            focusButton: document.activeElement === event.submitter,
            savedAt: Date.now(),
        }));
    } catch (error) {
        console.warn('Unable to preserve payment position.', error);
    }
});

window.addEventListener('pageshow', () => {
    let position;
    try {
        const saved = sessionStorage.getItem(storageKey);
        if (saved === null) return;
        sessionStorage.removeItem(storageKey);
        position = JSON.parse(saved);
    } catch (error) {
        console.warn('Unable to restore payment position.', error);
        return;
    }

    if (!position || typeof position.path !== 'string' || typeof position.formId !== 'string'
        || typeof position.search !== 'string' || typeof position.focusButton !== 'boolean'
        || ![position.rowTop, position.x, position.y, position.savedAt].every(Number.isFinite)) {
        console.warn('Ignoring an invalid stored payment position.');
        return;
    }
    if (position.path !== window.location.pathname || Date.now() - position.savedAt > 300_000) return;

    const search = document.querySelector('[data-table-search="outgoings-table"]');
    if (search) {
        search.value = position.search;
        search.dispatchEvent(new Event('input', { bubbles: true }));
    }

    // Wait until native navigation scroll restoration and the refreshed layout have settled.
    requestAnimationFrame(() => {
        const form = document.getElementById(position.formId);
        const row = form?.matches('[data-payment-form]') ? form.closest('tr') : null;
        const visible = row && row.getClientRects().length > 0;
        const top = visible ? window.scrollY + row.getBoundingClientRect().top - position.rowTop : position.y;
        window.scrollTo({ left: position.x, top, behavior: 'instant' });
        if (visible && position.focusButton) {
            form.querySelector('button[type="submit"]').focus({ preventScroll: true });
        }
    });
});
