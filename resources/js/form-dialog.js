const dialog = document.getElementById('form-dialog');

if (dialog && typeof dialog.showModal === 'function') {
    const content = dialog.querySelector('[data-form-content]');
    const title = dialog.querySelector('#form-dialog-title');
    const loading = dialog.querySelector('[data-form-loading]');
    const loadError = dialog.querySelector('[data-form-load-error]');
    const closeButton = dialog.querySelector('[data-close-form-dialog]');
    const discardDialog = document.getElementById('discard-dialog');
    const backgroundUrl = window.location.href;
    const backgroundTitle = document.title;
    const historyKey = 'pigeonholeFormDialog';
    let currentUrl = null;
    let initialValues = null;
    let returnFocus = null;
    let loadRequest = null;
    let submitting = false;
    let allowClose = false;
    let decidingClose = false;
    let handlingBack = false;
    let discardDecision = null;
    let savedRedirect = null;

    const values = (form) => new URLSearchParams(new FormData(form)).toString();
    const dirty = () => {
        const form = content.querySelector('form');
        return initialValues !== null && form !== null && values(form) !== initialValues;
    };

    const confirmDiscard = () => {
        if (discardDecision) return discardDecision;
        discardDialog.returnValue = '';
        discardDecision = new Promise((resolve) => {
            discardDialog.addEventListener('close', () => {
                discardDecision = null;
                resolve(discardDialog.returnValue === 'discard');
            }, { once: true });
        });
        discardDialog.showModal();
        return discardDecision;
    };

    const closeForm = () => {
        loadRequest?.abort();
        initialValues = null;
        currentUrl = null;
        dialog.close();
        document.title = backgroundTitle;
        if (returnFocus?.isConnected) returnFocus.focus({ preventScroll: true });
    };

    const requestClose = async () => {
        if (submitting || allowClose || decidingClose || handlingBack) return;
        decidingClose = true;
        const discard = !dirty() || await confirmDiscard();
        decidingClose = false;
        if (!discard) return;
        allowClose = true;
        window.history.back();
    };

    const responseError = (status) => {
        if (status === 401) return 'Your session has ended. Open the full page to sign in again.';
        if (status === 419) return 'Your session has expired. Reload the page before saving again.';
        if (status === 403) return 'You do not have permission to change this item.';
        if (status === 404) return 'This item or page is no longer available.';
        return 'The server could not complete the request. Please try again.';
    };

    const openForm = async (url, trigger = null, pushHistory = false) => {
        loadRequest?.abort();
        const request = new AbortController();
        loadRequest = request;
        currentUrl = url;
        initialValues = null;
        if (trigger) {
            returnFocus = trigger.closest('details')?.querySelector('summary') ?? trigger;
            trigger.closest('details')?.removeAttribute('open');
        }
        content.replaceChildren();
        loading.hidden = false;
        loadError.hidden = true;
        title.textContent = 'Loading form...';
        document.title = 'Loading form - Pigeonhole';
        if (pushHistory) {
            window.history.pushState({
                ...window.history.state,
                [historyKey]: { url, backgroundUrl },
            }, '', url);
        }
        if (!dialog.open) dialog.showModal();
        closeButton.focus();

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: request.signal,
            });
            if (!response.ok) throw new Error(responseError(response.status));
            if (response.redirected || !response.headers.get('Content-Type')?.includes('application/json')) {
                throw new Error('The server did not return a form. Open the full page to continue.');
            }
            const data = await response.json();
            if (typeof data.title !== 'string' || typeof data.html !== 'string') {
                throw new Error('The server returned an invalid form. Open the full page instead.');
            }
            if (request.signal.aborted) return;
            content.innerHTML = data.html;
            const form = content.querySelector('[data-editor-form]');
            if (!form) throw new Error('The form is missing. Open the full page instead.');
            title.textContent = data.title;
            document.title = `${data.title} - Pigeonhole`;
            initialValues = values(form);
            form.querySelector('input:not([type="hidden"])').focus();
        } catch (error) {
            if (request.signal.aborted) return;
            console.error('Unable to open form.', error);
            loadError.querySelector('[data-form-load-error-message]').textContent = error instanceof TypeError
                ? 'Unable to load the form. Check your connection or open the full page.'
                : error.message;
            content.replaceChildren();
            loadError.hidden = false;
        } finally {
            if (loadRequest === request) loading.hidden = true;
        }
    };

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-form-dialog]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.target === '_blank' || new URL(link.href).origin !== window.location.origin) return;
        event.preventDefault();
        openForm(link.href, link, true);
    });

    dialog.addEventListener('click', (event) => {
        if (event.target.closest('[data-form-full-page]')) {
            window.location.assign(currentUrl);
        } else if (event.target.closest('[data-close-form-dialog]')) {
            event.preventDefault();
            requestClose();
        } else if (event.target === dialog) {
            const bounds = dialog.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) {
                requestClose();
            }
        }
    });
    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        requestClose();
    });

    window.addEventListener('popstate', async (event) => {
        const state = event.state?.[historyKey];
        if (state?.backgroundUrl === backgroundUrl) {
            if (!dialog.open || state.url !== currentUrl) openForm(state.url);
            return;
        }
        if (!dialog.open) return;
        if (savedRedirect) {
            closeForm();
            window.location.replace(savedRedirect);
        } else if (!submitting && (allowClose || !dirty())) {
            allowClose = false;
            closeForm();
        } else {
            // Restore the form's history entry while the user decides whether to discard.
            window.history.forward();
            if (submitting || handlingBack || decidingClose) return;
            handlingBack = true;
            const discard = await confirmDiscard();
            handlingBack = false;
            if (discard) {
                allowClose = true;
                window.history.back();
            }
        }
    });
    window.addEventListener('beforeunload', (event) => {
        if (!savedRedirect && (submitting || dirty())) {
            event.preventDefault();
            event.returnValue = '';
        }
    });

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!dialog.contains(form) || !form.matches('[data-editor-form]')) return;
        event.preventDefault();
        if (submitting) return;
        const body = new FormData(form);
        const summary = form.querySelector('[data-form-error]');
        const fieldset = form.querySelector('[data-form-fields]');
        const saveButton = form.querySelector('[data-save-form]');
        const saveLabel = saveButton.textContent;
        summary.hidden = true;
        form.querySelectorAll('[data-field-error]').forEach((element) => { element.hidden = true; });
        form.querySelectorAll('[aria-invalid]').forEach((element) => { element.removeAttribute('aria-invalid'); });
        submitting = true;
        fieldset.disabled = true;
        saveButton.disabled = true;
        saveButton.setAttribute('aria-busy', 'true');
        saveButton.textContent = 'Saving...';
        closeButton.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body,
            });
            if (response.status === 422) {
                const data = await response.json();
                if (!data.errors || typeof data.errors !== 'object') throw new Error('The server returned invalid validation details.');
                summary.textContent = 'Check the highlighted fields below.';
                summary.hidden = false;
                form.querySelectorAll('[data-field-error]').forEach((element) => {
                    const messages = data.errors[element.dataset.fieldError];
                    if (!Array.isArray(messages)) return;
                    element.textContent = messages.join(' ');
                    element.hidden = false;
                    form.elements.namedItem(element.dataset.fieldError)?.setAttribute('aria-invalid', 'true');
                });
            } else {
                if (!response.ok) throw new Error(responseError(response.status));
                if (response.redirected || !response.headers.get('Content-Type')?.includes('application/json')) {
                    throw new Error('The save could not be confirmed. Check the list page before retrying.');
                }
                const data = await response.json();
                const destination = typeof data.redirect === 'string' ? new URL(data.redirect, backgroundUrl) : null;
                const background = new URL(backgroundUrl);
                if (!destination || destination.origin !== background.origin || destination.pathname !== background.pathname) {
                    throw new Error('The server returned an unexpected save response. Open the list page to check whether your changes were saved.');
                }
                savedRedirect = background.href;
                window.history.back();
            }
        } catch (error) {
            console.error('Unable to save form.', error);
            summary.textContent = error instanceof TypeError || error instanceof SyntaxError
                ? 'The save could not be confirmed. Your edits are still here. Check the list page before retrying.'
                : error.message;
            summary.hidden = false;
        } finally {
            if (!savedRedirect) {
                submitting = false;
                fieldset.disabled = false;
                saveButton.disabled = false;
                saveButton.removeAttribute('aria-busy');
                saveButton.textContent = saveLabel;
                closeButton.disabled = false;
                const invalid = form.querySelector('[aria-invalid="true"]');
                if (invalid) invalid.focus();
                else if (!summary.hidden) summary.focus();
            }
        }
    });
}
