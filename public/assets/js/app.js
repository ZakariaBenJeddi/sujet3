document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const toggle = document.getElementById('menu-toggle');

    const closeSidebar = () => {
        sidebar?.classList.remove('is-open');
        overlay?.classList.remove('is-open');
    };

    toggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('is-open');
        overlay?.classList.toggle('is-open');
    });
    overlay?.addEventListener('click', closeSidebar);

    document.querySelectorAll('.toast').forEach((toast) => {
        const timer = window.setTimeout(() => toast.remove(), 5200);
        toast.querySelector('[data-dismiss]')?.addEventListener('click', () => {
            window.clearTimeout(timer);
            toast.remove();
        });
    });

    const modal = document.getElementById('confirm-modal');
    const form = document.getElementById('confirm-form');
    const title = document.getElementById('confirm-title');
    const message = document.getElementById('confirm-message');
    const method = document.getElementById('confirm-method');
    const submit = document.getElementById('confirm-submit');

    const closeModal = () => {
        if (modal) {
            modal.hidden = true;
        }
    };

    document.querySelectorAll('[data-confirm]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!modal || !form || !method || !title || !message || !submit) {
                return;
            }

            form.action = button.dataset.action || '';
            method.value = button.dataset.method || 'POST';
            title.textContent = button.dataset.title || 'Confirmer';
            message.textContent = button.dataset.message || '';
            submit.textContent = button.dataset.confirmLabel || 'Confirmer';
            submit.className = button.dataset.tone === 'success'
                ? 'btn btn-success'
                : (button.dataset.tone === 'ghost' ? 'btn btn-ghost' : 'btn btn-danger');
            modal.hidden = false;
            document.getElementById('confirm-cancel')?.focus();
        });
    });

    modal?.querySelectorAll('[data-close]').forEach((element) => {
        element.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeModal();
            closeSidebar();
        }
    });

    const leaveForm = document.querySelector('[data-leave-form]');
    if (leaveForm) {
        const start = leaveForm.querySelector('[name="start_date"]');
        const end = leaveForm.querySelector('[name="end_date"]');
        const output = document.getElementById('days-preview');
        const refresh = () => {
            if (!output) {
                return;
            }
            const days = workingDays(start?.value, end?.value);
            if (days === null) {
                output.textContent = '—';
                return;
            }
            output.textContent = `${days} jour${days > 1 ? 's' : ''} ouvré${days > 1 ? 's' : ''}`;
        };
        start?.addEventListener('change', refresh);
        end?.addEventListener('change', refresh);
        refresh();
    }

    const scoreForm = document.querySelector('[data-score-form]');
    if (scoreForm) {
        const names = ['work_quality', 'productivity', 'punctuality', 'teamwork'];
        const output = document.getElementById('score-preview');
        const refresh = () => {
            if (!output) {
                return;
            }
            const values = names.map((name) => Number.parseFloat(scoreForm.querySelector(`[name="${name}"]`)?.value ?? ''));
            if (values.some((value) => Number.isNaN(value))) {
                output.textContent = '—';
                return;
            }
            const average = values.reduce((sum, value) => sum + value, 0) / values.length;
            output.textContent = `${average.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} / 20`;
        };
        names.forEach((name) => {
            scoreForm.querySelector(`[name="${name}"]`)?.addEventListener('input', refresh);
        });
        refresh();
    }

    const durationForm = document.querySelector('[data-duration-form]');
    if (durationForm) {
        const start = durationForm.querySelector('[name="start_time"]');
        const end = durationForm.querySelector('[name="end_time"]');
        const output = document.getElementById('duration-preview');
        const refresh = () => {
            if (!output) {
                return;
            }
            const minutes = clockToMinutes(end?.value) - clockToMinutes(start?.value);
            output.textContent = minutes > 0
                ? `${(minutes / 60).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} h`
                : '—';
        };
        start?.addEventListener('input', refresh);
        end?.addEventListener('input', refresh);
        refresh();
    }
});

function workingDays(startValue, endValue) {
    if (!startValue || !endValue) {
        return null;
    }

    const start = new Date(`${startValue}T00:00:00`);
    const end = new Date(`${endValue}T00:00:00`);

    if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || end < start) {
        return null;
    }

    let days = 0;
    const cursor = new Date(start);

    while (cursor <= end) {
        const day = cursor.getDay();
        if (day !== 0 && day !== 6) {
            days += 1;
        }
        cursor.setDate(cursor.getDate() + 1);
    }

    return days;
}

function clockToMinutes(value) {
    if (!value) {
        return 0;
    }

    const [hours, minutes] = value.split(':').map(Number);

    return (hours * 60) + minutes;
}
