import Alpine from 'alpinejs';

window.Alpine = Alpine;

function getStoredTheme() {
    try { return localStorage.getItem('zelo-theme'); } catch { return null; }
}
function setStoredTheme(value) {
    try { localStorage.setItem('zelo-theme', value); } catch { /* ignore */ }
}
function applyTheme(theme) {
    document.documentElement.dataset.theme = theme;
    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', theme === 'dark' ? '#0F1A16' : '#EEF1EE');
}

Alpine.store('theme', {
    value: document.documentElement.dataset.theme || 'light',
    init() {
        this.value = document.documentElement.dataset.theme || 'light';
    },
    toggle() {
        this.value = this.value === 'dark' ? 'light' : 'dark';
        applyTheme(this.value);
        setStoredTheme(this.value);
    },
    label() {
        return this.value === 'dark' ? 'Usar tema claro' : 'Usar tema escuro';
    }
});

Alpine.data('confirmDialog', () => ({
    open: false,
    title: '',
    message: '',
    confirmLabel: 'Confirmar',
    cancelLabel: 'Cancelar',
    danger: false,
    action: '',
    method: 'POST',
    fields: {},
    returnFocusTo: null,
    openDialog(config) {
        this.title = config.title || 'Confirmar';
        this.message = config.message || '';
        this.confirmLabel = config.confirmLabel || 'Confirmar';
        this.cancelLabel = config.cancelLabel || 'Cancelar';
        this.danger = !!config.danger;
        this.action = config.action || '';
        this.method = (config.method || 'POST').toUpperCase();
        this.fields = config.fields || {};
        this.returnFocusTo = config.trigger || document.activeElement;
        this.open = true;
        this.$nextTick(() => {
            const dialog = this.$refs.dialog;
            if (dialog && !dialog.open) dialog.showModal();
            const first = dialog?.querySelector('[data-autofocus]') || dialog?.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            first?.focus();
        });
    },
    closeDialog() {
        const dialog = this.$refs.dialog;
        if (dialog && dialog.open) dialog.close();
        this.open = false;
        if (this.returnFocusTo && typeof this.returnFocusTo.focus === 'function') {
            this.returnFocusTo.focus();
        }
    },
    onCancel(event) {
        event.preventDefault();
        this.closeDialog();
    }
}));

Alpine.data('receiveDialog', () => ({
    open: false,
    action: '',
    label: '',
    receivedAt: '',
    paymentMethod: 'pix',
    returnFocusTo: null,
    openReceive(config) {
        this.action = config.action;
        this.label = config.label || 'Marcar como recebido';
        this.receivedAt = config.receivedAt || new Date().toISOString().slice(0, 10);
        this.paymentMethod = config.paymentMethod || 'pix';
        this.returnFocusTo = config.trigger || document.activeElement;
        this.open = true;
        this.$nextTick(() => {
            const dialog = this.$refs.dialog;
            if (dialog && !dialog.open) dialog.showModal();
            this.$refs.receivedAt?.focus();
        });
    },
    closeDialog() {
        const dialog = this.$refs.dialog;
        if (dialog && dialog.open) dialog.close();
        this.open = false;
        if (this.returnFocusTo && typeof this.returnFocusTo.focus === 'function') {
            this.returnFocusTo.focus();
        }
    },
    onCancel(event) { event.preventDefault(); this.closeDialog(); }
}));

Alpine.data('adjustDialog', () => ({
    open: false,
    action: '',
    label: '',
    amountBrl: '',
    applyForward: true,
    returnFocusTo: null,
    openAdjust(config) {
        this.action = config.action;
        this.label = config.label || 'Ajustar valor';
        this.amountBrl = config.amountBrl || '';
        this.applyForward = true;
        this.returnFocusTo = config.trigger || document.activeElement;
        this.open = true;
        this.$nextTick(() => {
            const dialog = this.$refs.dialog;
            if (dialog && !dialog.open) dialog.showModal();
            this.$refs.amountBrl?.focus();
        });
    },
    closeDialog() {
        const dialog = this.$refs.dialog;
        if (dialog && dialog.open) dialog.close();
        this.open = false;
        if (this.returnFocusTo && typeof this.returnFocusTo.focus === 'function') {
            this.returnFocusTo.focus();
        }
    },
    onCancel(event) { event.preventDefault(); this.closeDialog(); },
    formatBrl(value) {
        const digits = String(value || '').replace(/\D/g, '');
        if (!digits) return '';
        const cents = parseInt(digits, 10);
        const number = cents / 100;
        return number.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    },
    onAmountInput(event) {
        this.amountBrl = this.formatBrl(event.target.value);
    }
}));

window.zeloMasks = {
    cpf(value) {
        const d = String(value || '').replace(/\D/g, '').slice(0, 11);
        const p1 = d.slice(0, 3);
        const p2 = d.slice(3, 6);
        const p3 = d.slice(6, 9);
        const p4 = d.slice(9, 11);
        let out = p1;
        if (p2) out += '.' + p2;
        if (p3) out += '.' + p3;
        if (p4) out += '-' + p4;
        return out;
    },
    brl(value) {
        const digits = String(value || '').replace(/\D/g, '');
        if (!digits) return '';
        const cents = parseInt(digits, 10);
        const number = cents / 100;
        return number.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }
};

Alpine.start();

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
