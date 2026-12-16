const rows = [...document.querySelectorAll('[data-swipe-paid]')];

if (rows.length && 'PointerEvent' in window) {
    const mobile = window.matchMedia('(max-width: 1023px)');
    const touch = window.matchMedia('(any-pointer: coarse)');
    let gesture = null;
    let paymentPending = false;
    let suppressedClick = null;

    const resetRow = (row) => {
        row.style.removeProperty('--swipe-distance');
        delete row.dataset.swiping;
        delete row.dataset.swipeReady;
        row.querySelector('[data-swipe-label]').textContent = 'Swipe right to mark paid';
    };
    const cancelGesture = () => {
        if (gesture) resetRow(gesture.row);
        gesture = null;
    };
    const syncAvailability = () => {
        cancelGesture();
        document.querySelectorAll('[data-swipe-help]').forEach((hint) => {
            hint.hidden = !(mobile.matches && touch.matches);
        });
    };
    syncAvailability();
    mobile.addEventListener('change', syncAvailability);
    touch.addEventListener('change', syncAvailability);

    rows.forEach((row) => {
        row.addEventListener('pointerdown', (event) => {
            if (!event.isPrimary || event.pointerType !== 'touch' || event.button !== 0 || !mobile.matches || paymentPending) return;
            cancelGesture();
            if (event.target.closest('a, button, form, details, input, select, textarea, label, [contenteditable], [role="button"]')
                || row.querySelector('details[open]')) return;
            const button = row.querySelector('[data-payment-form] button[type="submit"]');
            if (button.disabled) return;
            gesture = {
                row, button, pointerId: event.pointerId, startX: event.clientX, startY: event.clientY,
                threshold: Math.min(160, Math.max(96, row.clientWidth * 0.35)),
                horizontal: false,
            };
        });
    });

    document.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'touch' && !event.isPrimary) cancelGesture();
    });
    document.addEventListener('pointermove', (event) => {
        if (!gesture || event.pointerId !== gesture.pointerId) return;
        const x = event.clientX - gesture.startX;
        const y = Math.abs(event.clientY - gesture.startY);
        if (!gesture.horizontal) {
            if (Math.max(Math.abs(x), y) < 12) return;
            if (x <= 0 || x < y * 1.5) {
                cancelGesture();
                return;
            }
            gesture.horizontal = true;
        }
        if (y > Math.max(32, Math.max(0, x) / 1.5)) {
            cancelGesture();
            return;
        }
        const { row, threshold } = gesture;
        row.style.setProperty('--swipe-distance', `${Math.min(threshold + 40, Math.max(0, x))}px`);
        row.dataset.swiping = 'true';
        row.dataset.swipeReady = String(x >= threshold);
        row.querySelector('[data-swipe-label]').textContent = x >= threshold ? 'Release to mark paid' : 'Swipe right to mark paid';
    });
    document.addEventListener('pointerup', (event) => {
        if (!gesture || event.pointerId !== gesture.pointerId) return;
        const current = gesture;
        const x = event.clientX - current.startX;
        const y = Math.abs(event.clientY - current.startY);
        const commit = current.horizontal && x >= current.threshold && x >= y * 1.5;
        gesture = null;
        if (current.horizontal) {
            // A touch-generated click must not activate a control under the released finger.
            suppressedClick = { row: current.row, until: performance.now() + 500 };
        }
        if (commit && mobile.matches && !paymentPending) {
            current.button.form.requestSubmit(current.button);
        } else {
            resetRow(current.row);
        }
    });
    document.addEventListener('pointercancel', (event) => {
        if (event.pointerId === gesture?.pointerId) cancelGesture();
    });
    document.addEventListener('lostpointercapture', (event) => {
        if (event.pointerId === gesture?.pointerId) cancelGesture();
    });
    document.addEventListener('click', (event) => {
        if (event.detail > 0 && suppressedClick && performance.now() < suppressedClick.until
            && suppressedClick.row.contains(event.target)) {
            event.preventDefault();
            event.stopPropagation();
            suppressedClick = null;
        }
    }, true);
    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented || !event.target.matches('[data-payment-form]')) return;
        if (paymentPending) {
            event.preventDefault();
            return;
        }
        paymentPending = true;
        const row = event.target.closest('[data-swipe-paid]');
        if (row?.hasAttribute('data-swiping')) {
            row.querySelector('[data-swipe-label]').textContent = 'Marking paid...';
        }
        cancelGesture();
    });
    document.addEventListener('contextmenu', cancelGesture);
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) cancelGesture();
    });
    window.addEventListener('blur', cancelGesture);
    window.addEventListener('pageshow', () => {
        paymentPending = false;
        suppressedClick = null;
        cancelGesture();
        rows.forEach(resetRow);
    });
}
