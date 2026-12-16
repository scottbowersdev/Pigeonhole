import './bootstrap';
import './form-dialog';
import './swipe-paid';
import './payment-position';

document.querySelectorAll('[data-table-search]').forEach((input) => {
    const tableId = input.dataset.tableSearch;
    const table = document.getElementById(tableId);
    if (!table) return;

    input.addEventListener('input', () => {
        const query = input.value.trim().toLowerCase();
        const rows = [...table.querySelectorAll('tbody tr[data-search-row]')];
        let visible = 0;
        rows.forEach((row) => {
            row.hidden = query !== '' && !row.textContent.toLowerCase().includes(query);
            if (!row.hidden) visible++;
        });
        document.querySelector(`[data-search-empty="${tableId}"]`).hidden = visible > 0 || query === '' || rows.length === 0;
        document.querySelector(`[data-search-count="${tableId}"]`).textContent = `${visible} matching items`;
    });
});

if (localStorage.getItem('dark-mode') === 'true' || (!('dark-mode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.querySelector('html').classList.add('dark');
} else {
    document.querySelector('html').classList.remove('dark');
}

const syncAppearance = () => {
    const dark = document.documentElement.classList.contains('dark');
    document.querySelectorAll('[data-appearance]').forEach((button) => {
        button.setAttribute('aria-pressed', String(dark));
    });
};
syncAppearance();
document.querySelectorAll('[data-appearance]').forEach((button) => {
    button.addEventListener('click', () => {
        const dark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('dark-mode', String(dark));
        document.querySelectorAll('.light-switch').forEach((input) => { input.checked = dark; });
        syncAppearance();
    });
});

document.querySelectorAll('[data-open-dialog]').forEach((button) => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.openDialog);
        dialog.showModal();
    });
});
document.querySelectorAll('[data-close-dialog]').forEach((button) => {
    button.addEventListener('click', () => { button.closest('dialog').close(); });
});

const actionMenus = [...document.querySelectorAll('.ui-action-menu')];
actionMenus.forEach((menu) => {
    menu.addEventListener('toggle', () => {
        delete menu.dataset.alignUp;
        if (!menu.open) return;
        actionMenus.forEach((other) => { if (other !== menu) other.open = false; });
        const panel = menu.querySelector('.ui-action-panel');
        const navigation = document.querySelector('.ui-navigation');
        const navigationTop = navigation.getBoundingClientRect().top;
        const bottomLimit = (navigationTop > 0 ? navigationTop : window.innerHeight) - 8;
        menu.dataset.alignUp = String(panel.getBoundingClientRect().bottom > bottomLimit
            && menu.getBoundingClientRect().top > panel.getBoundingClientRect().height + 8);
    });
});
const monthPicker = document.querySelector('[data-month-picker]');
monthPicker?.addEventListener('toggle', () => {
    if (!monthPicker.open) return;
    const options = monthPicker.querySelector('.ui-month-options');
    const current = options.querySelector('[aria-current="page"]');
    options.scrollTop = current.offsetTop - (options.clientHeight - current.offsetHeight) / 2;
});
document.addEventListener('click', (event) => {
    actionMenus.forEach((menu) => {
        if (!menu.contains(event.target)) menu.open = false;
    });
    if (monthPicker?.open && !monthPicker.contains(event.target)) monthPicker.open = false;
});
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const dialog = [...document.querySelectorAll('dialog[open]')].at(-1);
    if (dialog) {
        event.preventDefault();
        if (dialog.dispatchEvent(new Event('cancel', { cancelable: true }))) dialog.close();
        return;
    }
    if (monthPicker?.open) {
        event.preventDefault();
        monthPicker.open = false;
        monthPicker.querySelector('summary').focus();
    }
    actionMenus.filter((menu) => menu.open).forEach((menu) => {
        menu.open = false;
        menu.querySelector('summary').focus();
    });
});

const confirmDialog = document.getElementById('confirm-dialog');
let pendingSubmission = null;
const confirmedForms = new WeakSet();
document.addEventListener('submit', (event) => {
    if (event.defaultPrevented) return;
    const form = event.target;
    if (form.matches('[data-confirm]') && !confirmedForms.has(form)) {
        event.preventDefault();
        pendingSubmission = {
            form,
            submitter: event.submitter,
            returnFocus: form.closest('.ui-action-menu')?.querySelector('summary') ?? event.submitter,
        };
        confirmDialog.querySelector('#confirm-description').textContent = form.dataset.confirm;
        confirmDialog.returnValue = '';
        confirmDialog.showModal();
        return;
    }
    confirmedForms.delete(form);
    if (form.method.toLowerCase() !== 'get' && form.method.toLowerCase() !== 'dialog' && event.submitter) {
        event.submitter.disabled = true;
        event.submitter.setAttribute('aria-busy', 'true');
    }
});
confirmDialog?.addEventListener('close', () => {
    const submission = pendingSubmission;
    pendingSubmission = null;
    if (confirmDialog.returnValue === 'confirm' && submission) {
        confirmedForms.add(submission.form);
        submission.form.requestSubmit(submission.submitter);
    } else {
        submission?.returnFocus?.focus();
    }
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('button[aria-busy="true"]').forEach((button) => {
        button.disabled = false;
        button.removeAttribute('aria-busy');
    });
});

const incomeForm = document.getElementById('edit-monthly-income');
const incomeTrigger = document.querySelector('[data-edit-income]');
incomeTrigger?.addEventListener('click', () => {
    incomeForm.hidden = !incomeForm.hidden;
    incomeTrigger.setAttribute('aria-expanded', String(!incomeForm.hidden));
    if (!incomeForm.hidden) incomeForm.querySelector('input[name="monthly_income"]').focus();
});
document.querySelector('[data-cancel-income]')?.addEventListener('click', () => {
    incomeForm.reset();
    incomeForm.hidden = true;
    incomeTrigger.setAttribute('aria-expanded', 'false');
    incomeTrigger.focus();
});

const lightSwitches = document.querySelectorAll('.light-switch');
if (lightSwitches.length > 0) {
    lightSwitches.forEach((lightSwitch, i) => {
    if (localStorage.getItem('dark-mode') === 'true') {
        lightSwitch.checked = true;
    }
    lightSwitch.addEventListener('change', () => {
        const { checked } = lightSwitch;
        lightSwitches.forEach((el, n) => {
        if (n !== i) {
            el.checked = checked;
        }
        });
        if (lightSwitch.checked) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('dark-mode', true);
        } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('dark-mode', false);
        }
        syncAppearance();
    });
    });
}