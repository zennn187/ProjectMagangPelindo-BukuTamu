import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const showPageSkeleton = (skeleton) => {
    if (!skeleton) return;

    skeleton.hidden = false;
    skeleton.setAttribute('aria-hidden', 'false');
};

document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (!(event.target instanceof Element)) return;

    const link = event.target.closest('a[href]');
    if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;

    const destination = new URL(link.href, window.location.href);
    const current = new URL(window.location.href);
    if (destination.origin !== current.origin) return;

    destination.hash = '';
    current.hash = '';
    if (destination.href === current.href) return;

    let skeleton = null;
    if (destination.pathname === '/dashboard') {
        skeleton = document.querySelector('[data-page-skeleton="dashboard"]');
    } else if (destination.pathname === '/') {
        skeleton = document.querySelector('[data-page-skeleton="kiosk"]');
    }

    if (!skeleton) return;

    showPageSkeleton(skeleton);
});

document.addEventListener('submit', (event) => {
    if (event.defaultPrevented || !(event.target instanceof HTMLFormElement)) return;

    const form = event.target;
    if (form.method.toLowerCase() !== 'get') return;

    const destination = new URL(form.action, window.location.href);
    if (destination.origin !== window.location.origin || destination.pathname !== '/dashboard') return;

    const skeleton = document.querySelector('[data-page-skeleton="dashboard"]');
    if (!skeleton) return;

    showPageSkeleton(skeleton);
});

const createToast = ({ title, description, variant = 'default', duration = 3200, action = null, loading = false }) => {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    const tone = {
        default: 'toast-tone-default',
        success: 'toast-tone-success',
        error: 'toast-tone-error',
        danger: 'toast-tone-danger',
        warning: 'toast-tone-warning',
    }[variant] || 'toast-tone-default';

    const theme = document.documentElement.dataset.theme === 'dark' ? 'toast-theme-dark' : 'toast-theme-light';
    toast.className = `toast-item toast-glass ${theme} pointer-events-auto w-[min(360px,calc(100vw-2.5rem))] rounded-2xl border ${tone} p-4`;
    toast.setAttribute('role', ['error', 'danger'].includes(variant) ? 'alert' : 'status');
    const content = document.createElement('div');
    content.className = 'flex items-start gap-3';
    const icon = document.createElement('div');
    if (loading) {
        icon.className = 'toast-loading-icon mt-0.5 h-6 w-6 shrink-0 animate-spin';
        icon.innerHTML = '<svg class="h-full w-full" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-linecap="round" stroke-width="3"/></svg>';
    } else {
        icon.className = `toast-icon toast-icon-${variant} mt-0.5 flex h-6 w-6 items-center justify-center rounded-full bg-white/10 text-xs font-bold`;
        const path = {
            success: 'm5 12 4 4L19 6',
            error: 'M12 5v8m0 5h.01',
            danger: 'M12 9v4m0 4h.01M12 3 2 21h20L12 3Z',
            warning: 'M12 5v8m0 5h.01',
        }[variant] || 'M12 11v6m0-10h.01';
        icon.innerHTML = `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${path}"/></svg>`;
    }
    const text = document.createElement('div');
    text.className = 'min-w-0 flex-1';
    const heading = document.createElement('div');
    heading.className = 'text-sm font-semibold leading-5';
    heading.textContent = title;
    text.appendChild(heading);
    if (description) {
        const detail = document.createElement('div');
        detail.className = 'mt-1 text-xs opacity-80 leading-5';
        detail.textContent = description;
        text.appendChild(detail);
    }
    if (action && action.label && typeof action.onClick === 'function') {
        const actionButton = document.createElement('button');
        actionButton.type = 'button';
        actionButton.className = 'mt-3 inline-flex rounded-lg bg-bank-blue px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-700';
        actionButton.textContent = action.label;
        actionButton.addEventListener('click', () => {
            action.onClick();
            close();
        });
        text.appendChild(actionButton);
    }
    const closeButton = document.createElement('button');
    closeButton.type = 'button';
    closeButton.className = 'toast-close ml-2 rounded-md p-1 text-slate-300 transition hover:bg-white/5 hover:text-white';
    closeButton.setAttribute('aria-label', 'Tutup notifikasi');
    closeButton.textContent = '✕';
    content.append(icon, text, closeButton);
    toast.appendChild(content);

    let timeoutId = null;
    const close = () => {
        if (toast.dataset.closing === 'true') return;
        toast.dataset.closing = 'true';
        if (timeoutId !== null) clearTimeout(timeoutId);
        toast.classList.add('opacity-0', 'translate-x-2');
        setTimeout(() => toast.remove(), 180);
    };

    closeButton.addEventListener('click', close);
    container.appendChild(toast);
    if (duration > 0) timeoutId = setTimeout(close, duration);

    return { close };
};

window.showToast = createToast;
window.BukuTamuToast = { show: createToast };

const flash = document.getElementById('toast-container')?.dataset;
if (flash?.error || flash?.invalid === 'true') {
    createToast({
        title: flash.error || 'Formulir belum dapat disimpan.',
        description: flash.error ? undefined : 'Periksa pesan validasi pada formulir.',
        variant: 'error',
        duration: 5000,
    });
} else if (flash?.success) {
    createToast({ title: flash.success, variant: 'success' });
}

const openAlertDialog = ({ title = 'Konfirmasi', description = '', confirmText = 'Ya, lanjutkan', cancelText = 'Batal', variant = 'default', onConfirm = null, onCancel = null }) => {
    const existing = document.getElementById('shadcn-dialog');
    if (existing) existing.remove();

    const overlay = document.createElement('div');
    overlay.id = 'shadcn-dialog';
    overlay.className = 'dialog-backdrop show';

    const iconBg = {
        default: 'bg-slate-200/10 text-slate-100',
        danger: 'bg-red-500/15 text-red-300',
        success: 'bg-emerald-500/15 text-emerald-300',
        warning: 'bg-amber-500/15 text-amber-300',
    }[variant] || 'bg-slate-200/10 text-slate-100';

    const confirmTone = {
        default: 'bg-emerald-400 text-slate-950 hover:bg-emerald-300',
        danger: 'bg-red-600 text-white shadow-lg shadow-red-600/25 hover:bg-red-500',
        success: 'bg-emerald-400 text-slate-950 hover:bg-emerald-300',
        warning: 'bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/20 hover:bg-amber-300',
    }[variant] || 'bg-emerald-400 text-slate-950 hover:bg-emerald-300';

    overlay.innerHTML = `
        <div class="dialog-panel text-center text-slate-800">
            <div class="flex flex-col items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-full ${iconBg} text-lg font-bold">
                    ${variant === 'danger' ? '!' : variant === 'success' ? '✓' : variant === 'warning' ? '!' : 'i'}
                </div>
                <div class="min-w-0">
                    <h3 class="text-xl font-semibold text-slate-900">${title}</h3>
                    ${description ? `<p class="mt-2 text-sm leading-6 text-slate-600">${description}</p>` : ''}
                </div>
            </div>
            <div class="mt-6 flex justify-center gap-3">
                <button type="button" class="dialog-confirm min-w-[128px] rounded-full px-4 py-2.5 text-base font-semibold shadow-lg ${confirmTone}">${confirmText}</button>
                <button type="button" class="dialog-cancel min-w-[128px] rounded-full border-0 bg-slate-200 px-4 py-2.5 text-base font-semibold text-slate-700 shadow-sm hover:bg-slate-300">${cancelText}</button>
            </div>
        </div>
    `;

    document.body.appendChild(overlay);

    return new Promise((resolve) => {
        const close = (result) => {
            overlay.remove();
            resolve(result);
        };

        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) close(false);
        });

        overlay.querySelector('.dialog-cancel').addEventListener('click', () => {
            if (typeof onCancel === 'function') onCancel();
            close(false);
        });

        overlay.querySelector('.dialog-confirm').addEventListener('click', () => {
            if (typeof onConfirm === 'function') onConfirm();
            close(true);
        });
    });
};

window.BukuTamuDialog = { confirm: openAlertDialog, alert: ({ title, description, variant = 'default' }) => openAlertDialog({ title, description, confirmText: 'OK', cancelText: 'Tutup', variant, onConfirm: () => {} }) };

window.addEventListener('toast:show', (event) => {
    const { title, description, variant = 'default', duration = 3200 } = event.detail || {};
    if (title) {
        createToast({ title, description, variant, duration });
    }
});

/* Lenis — smooth scrolling (hanya untuk halaman yang mengaktifkan, mis. kiosk). */
if (document.body.hasAttribute('data-lenis') && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    import('lenis').then(({ default: Lenis }) => {
        if (!document.body.hasAttribute('data-lenis') || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        new Lenis({
            autoRaf: true,
            duration: 0.9,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        });
    }).catch(() => {
        // Native scrolling remains available if the optional smooth-scroll chunk fails.
    });
}

const initSoftControls = () => {
    document.querySelectorAll('.soft-search, .soft-select, .soft-date').forEach((input) => {
        const base = input.classList.contains('soft-search') ? 'soft-search ' : '';
        input.classList.add('transition', 'duration-200', 'ease-out');
        input.addEventListener('focus', () => {
            input.classList.add('ring-2', 'ring-bank-blue/15', 'border-bank-blue');
        });
        input.addEventListener('blur', () => {
            input.classList.remove('ring-2', 'ring-bank-blue/15', 'border-bank-blue');
        });
    });
};

document.addEventListener('DOMContentLoaded', initSoftControls);

const confirmSubmit = async (form) => {
    const hasConfirm = form.dataset.confirm;
    if (!hasConfirm) return true;

    const result = await openAlertDialog({
        title: form.dataset.confirmTitle || 'Konfirmasi',
        description: form.dataset.confirm,
        confirmText: form.dataset.confirmAction || 'Ya, lanjutkan',
        cancelText: 'Batal',
        variant: form.dataset.confirmVariant || 'default',
    });

    return result === true;
};

const confirmLink = async (trigger) => {
    const href = trigger.getAttribute('href');
    if (!href) return false;

    const result = await openAlertDialog({
        title: trigger.dataset.confirmTitle || 'Konfirmasi',
        description: trigger.dataset.confirm || 'Apakah Anda yakin ingin melanjutkan?',
        confirmText: trigger.dataset.confirmAction || 'Ya, lanjutkan',
        cancelText: 'Batal',
        variant: trigger.dataset.confirmVariant || 'default',
    });

    if (result) {
        window.location.href = href;
    }

    return result === true;
};

const submitExportForm = (form) => {
    if (form.dataset.submitting === 'true') return;

    const attachment = form.querySelector('[data-attachment-download]');
    const button = attachment?.querySelector('[data-attachment-button]') || form.querySelector('button[type="submit"]');
    const buttonLabel = attachment?.querySelector('[data-attachment-button-label]');
    const spinner = attachment?.querySelector('[data-attachment-spinner]');
    const description = attachment?.querySelector('[data-attachment-description]');
    const progress = attachment?.querySelector('[data-attachment-progress]');
    const progressFill = attachment?.querySelector('[data-attachment-progress-fill]');
    const attachmentStatus = attachment?.querySelector('[data-attachment-status]');
    const originalButtonLabel = buttonLabel?.textContent || button?.textContent || 'Unduh Excel';
    const originalDescription = description?.textContent || '';
    const toast = window.BukuTamuToast?.show({
        title: 'Menyiapkan laporan Excel',
        description: 'Laporan sedang disiapkan untuk diunduh.',
        duration: 0,
        loading: true,
    });

    form.dataset.submitting = 'true';
    if (button) {
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
    }
    if (buttonLabel) buttonLabel.textContent = 'Menyiapkan...';
    spinner?.classList.remove('hidden');
    if (attachment) {
        attachment.dataset.state = 'processing';
        attachment.setAttribute('aria-busy', 'true');
    }
    if (progress) progress.hidden = false;
    if (attachmentStatus) attachmentStatus.textContent = 'Menyiapkan file laporan Excel.';
    if (description) description.textContent = 'Menyiapkan file untuk diunduh...';

    const finish = (state, title, message, variant) => {
        toast?.close();
        form.dataset.submitting = 'false';
        if (button) {
            button.disabled = false;
            button.removeAttribute('aria-busy');
        }
        if (buttonLabel) buttonLabel.textContent = originalButtonLabel;
        spinner?.classList.add('hidden');
        if (attachment) {
            attachment.dataset.state = state;
            attachment.removeAttribute('aria-busy');
            if (attachmentStatus) attachmentStatus.textContent = message;
            if (state === 'done' && progress && progressFill) {
                progress.hidden = false;
                progress.dataset.determinate = 'true';
                progress.setAttribute('aria-valuenow', '100');
                progressFill.style.width = '100%';
            } else if (progress) {
                progress.hidden = true;
            }
            clearTimeout(attachment.resetTimer);
            attachment.resetTimer = setTimeout(() => {
                attachment.dataset.state = 'idle';
                if (progress) progress.hidden = true;
                if (progressFill) progressFill.style.width = '';
                if (progress) {
                    progress.removeAttribute('aria-valuenow');
                    progress.removeAttribute('data-determinate');
                }
                if (description) description.textContent = originalDescription;
                if (attachmentStatus) attachmentStatus.textContent = '';
            }, state === 'error' ? 4500 : 2400);
        }

        window.BukuTamuToast?.show({
            title,
            description: message,
            variant,
            duration: variant === 'error' ? 5000 : 3600,
        });
    };

    const url = new URL(form.action, window.location.href);
    new FormData(form).forEach((value, key) => {
        url.searchParams.set(key, String(value));
    });

    const request = new XMLHttpRequest();
    request.open('GET', url.toString());
    request.responseType = 'blob';
    request.setRequestHeader('Accept', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    request.addEventListener('progress', (event) => {
        if (!event.lengthComputable || event.total <= 0) return;
        const percentage = Math.min(100, Math.round((event.loaded / event.total) * 100));
        if (progressFill) {
            progressFill.style.width = `${percentage}%`;
            progressFill.parentElement?.setAttribute('aria-valuenow', String(percentage));
            progressFill.parentElement?.setAttribute('data-determinate', 'true');
        }
        if (description) description.textContent = `Mengunduh laporan... ${percentage}%`;
        if (attachmentStatus) attachmentStatus.textContent = `Mengunduh laporan, ${percentage}% selesai.`;
    });
    request.addEventListener('load', () => {
        const contentType = (request.getResponseHeader('Content-Type') || '').toLowerCase();
        if (request.status < 200 || request.status >= 300 || (!contentType.includes('spreadsheetml') && !contentType.includes('octet-stream'))) {
            const statusDetail = request.status >= 400 ? ` (HTTP ${request.status})` : '';
            finish('error', 'Unduhan gagal', `Laporan tidak dapat disiapkan${statusDetail}. Silakan coba lagi.`, 'error');
            return;
        }

        const blob = request.response;
        if (!(blob instanceof Blob) || blob.size === 0) {
            finish('error', 'Unduhan gagal', 'File laporan kosong atau tidak dapat dibaca. Silakan coba lagi.', 'error');
            return;
        }

        const disposition = request.getResponseHeader('Content-Disposition') || '';
        const encodedFilename = disposition.match(/filename\*=UTF-8''([^;]+)/i)?.[1];
        const plainFilename = disposition.match(/filename="?([^";]+)"?/i)?.[1];
        let filename = 'laporan-kunjungan.xlsx';
        try {
            filename = encodedFilename ? decodeURIComponent(encodedFilename) : (plainFilename || filename);
        } catch (error) {
            filename = plainFilename || filename;
        }
        filename = filename.replace(/[\\/:*?"<>|\u0000-\u001f]/g, '_');

        const objectUrl = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = objectUrl;
        link.download = filename;
        link.hidden = true;
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(objectUrl), 60_000);
        finish('done', 'Laporan siap diunduh', 'File Excel berhasil disiapkan dan unduhannya telah dimulai.', 'success');
    });
    request.addEventListener('error', () => {
        finish('error', 'Koneksi bermasalah', 'Laporan belum dapat diunduh. Periksa koneksi lalu coba lagi.', 'error');
    });
    request.send();
};

const ensureSubmitLoader = () => {
    let loader = document.getElementById('page-submit-loader');
    if (!loader) {
        loader = document.createElement('div');
        loader.id = 'page-submit-loader';
        loader.className = 'page-submit-loader';
        loader.innerHTML = '<div class="page-submit-loader-inner"></div>';
        document.body.appendChild(loader);
    }

    return loader;
};

const showSubmitLoader = (label = 'Memproses...') => {
    const loader = ensureSubmitLoader();
    loader.setAttribute('aria-live', 'polite');
    loader.setAttribute('aria-label', label);
    loader.classList.add('show');
};

const submitWithConfirmation = async (event) => {
    if (event.target instanceof HTMLFormElement) {
        const form = event.target;

        if (form.dataset.asyncAction === 'true') return;

        if (form.dataset.exportForm === 'true') {
            event.preventDefault();
            submitExportForm(form);
            return;
        }

        if (form.target === '_blank') return;

        if (form.dataset.confirm) {
            event.preventDefault();
            const confirmed = await confirmSubmit(form);
            if (confirmed) {
                showSubmitLoader(form.dataset.loadingText || 'Menyimpan...');
                form.submit();
            }
            return;
        }

        showSubmitLoader(form.dataset.loadingText || 'Menyimpan...');
    }
};

document.addEventListener('submit', async (event) => {
    await submitWithConfirmation(event);
});

document.addEventListener('click', async (event) => {
    const trigger = event.target.closest('[data-confirm-link]');
    if (!trigger) return;

    event.preventDefault();
    await confirmLink(trigger);
});
