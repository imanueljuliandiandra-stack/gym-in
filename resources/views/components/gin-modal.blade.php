@once
<style>
    .gin-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(0, 0, 0, .76);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
    }

    .gin-modal-overlay[hidden] {
        display: none !important;
    }

    .gin-modal-box {
        width: 100%;
        max-width: 450px;
        padding: 27px;
        border: 1px solid #383e46;
        border-radius: 17px;
        background: #1b1e24;
        color: #f4f5f5;
        box-shadow: 0 24px 80px rgba(0, 0, 0, .5);
        font-family: 'Inter', 'DM Sans', sans-serif;
        animation: ginModalEnter .18s ease-out;
    }

    .gin-modal-eyebrow {
        margin: 0 0 11px;
        color: #b8ff3b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .gin-modal-title {
        margin: 0 0 12px;
        color: #f4f5f5;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 23px;
        font-weight: 600;
        line-height: 1.3;
        letter-spacing: -.5px;
    }

    .gin-modal-description {
        margin: 0;
        color: #aeb6bf;
        font-size: 13px;
        line-height: 1.85;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .gin-modal-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 29px;
        padding-top: 20px;
        border-top: 1px solid #333940;
    }

    .gin-modal-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 43px;
        padding: 11px 18px;
        border: 1px solid transparent;
        border-radius: 9px;
        font: 700 12px 'Inter', sans-serif;
        cursor: pointer;
        transition: background .2s, border-color .2s;
    }

    .gin-modal-cancel {
        border-color: #434b54;
        background: #292e35;
        color: #f4f5f5;
    }

    .gin-modal-cancel:hover {
        background: #363d45;
    }

    .gin-modal-confirm {
        background: #b8ff3b;
        color: #111318;
    }

    .gin-modal-confirm:hover {
        background: #d5ff94;
    }

    .gin-modal-confirm.danger {
        background: #ec747d;
        color: #171113;
    }

    .gin-modal-confirm.danger:hover {
        background: #ff929a;
    }

    .gin-modal-confirm:disabled {
        opacity: .6;
        cursor: wait;
    }

    .gin-modal-button:focus-visible {
        outline: 2px solid #b8ff3b;
        outline-offset: 3px;
    }

    @keyframes ginModalEnter {
        from {
            opacity: 0;
            transform: translateY(9px) scale(.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (max-width: 480px) {
        .gin-modal-overlay {
            padding: 15px;
        }

        .gin-modal-box {
            padding: 22px;
            border-radius: 14px;
        }

        .gin-modal-title {
            font-size: 21px;
        }

        .gin-modal-actions {
            flex-direction: column-reverse;
        }

        .gin-modal-button {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .gin-modal-box {
            animation: none;
        }
    }
</style>

<div
    class="gin-modal-overlay"
    id="ginGlobalModal"
    role="presentation"
    hidden
>
    <section
        class="gin-modal-box"
        role="dialog"
        aria-modal="true"
        aria-labelledby="ginGlobalModalTitle"
        aria-describedby="ginGlobalModalDescription"
        tabindex="-1"
    >
        <p class="gin-modal-eyebrow" id="ginGlobalModalEyebrow">
            KONFIRMASI TINDAKAN
        </p>

        <h2 class="gin-modal-title" id="ginGlobalModalTitle">
            Konfirmasi Tindakan
        </h2>

        <p
            class="gin-modal-description"
            id="ginGlobalModalDescription"
        ></p>

        <div class="gin-modal-actions">
            <button
                type="button"
                class="gin-modal-button gin-modal-cancel"
                id="ginGlobalModalCancel"
            >
                Batal
            </button>

            <button
                type="button"
                class="gin-modal-button gin-modal-confirm"
                id="ginGlobalModalConfirm"
            >
                Lanjutkan
            </button>
        </div>
    </section>
</div>

<script>
(function () {
    'use strict';

    if (window.GinModal) {
        return;
    }

    let overlay;
    let dialog;
    let titleElement;
    let descriptionElement;
    let eyebrowElement;
    let confirmButton;
    let cancelButton;

    let currentAction = null;
    let previousFocus = null;
    let busy = false;

    const approvedForms = new WeakSet();

    /*
    |--------------------------------------------------------------------------
    | INISIALISASI
    |--------------------------------------------------------------------------
    */

    function initialize() {
        overlay = document.getElementById('ginGlobalModal');

        if (!overlay) {
            return;
        }

        dialog = overlay.querySelector('[role="dialog"]');

        titleElement = document.getElementById(
            'ginGlobalModalTitle'
        );

        descriptionElement = document.getElementById(
            'ginGlobalModalDescription'
        );

        eyebrowElement = document.getElementById(
            'ginGlobalModalEyebrow'
        );

        confirmButton = document.getElementById(
            'ginGlobalModalConfirm'
        );

        cancelButton = document.getElementById(
            'ginGlobalModalCancel'
        );

        confirmButton.addEventListener('click', function () {
            if (busy) {
                return;
            }

            const action = currentAction;

            close();

            if (typeof action === 'function') {
                action();
            }
        });

        cancelButton.addEventListener('click', function () {
            close();
        });

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                close();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (overlay.hidden) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                close();
                return;
            }

            if (event.key === 'Tab') {
                const focusable = [
                    cancelButton,
                    confirmButton
                ].filter(element => !element.hidden);

                if (!focusable.length) {
                    return;
                }

                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (
                    !event.shiftKey &&
                    document.activeElement === last
                ) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        /*
        |--------------------------------------------------------------------------
        | KONVERSI INLINE CONFIRM PADA FORM
        |--------------------------------------------------------------------------
        |
        | Contoh yang didukung:
        |
        | onsubmit="return confirm('Arsipkan makanan ini?')"
        |
        | Atribut inline tersebut dilepas, lalu diganti
        | modal custom tanpa mengubah route atau method form.
        |
        */

        document.querySelectorAll(
            'form[onsubmit]'
        ).forEach(function (form) {
            const inlineCode = form.getAttribute('onsubmit');
            const message = extractConfirmMessage(inlineCode);

            if (message === null) {
                return;
            }

            // Hanya menangani inline handler yang isinya
            // memang semata-mata return confirm(...).
            form.removeAttribute('onsubmit');

            form.addEventListener('submit', function (event) {
                if (approvedForms.has(form)) {
                    approvedForms.delete(form);
                    return;
                }

                event.preventDefault();

                const submitter = event.submitter || null;

                open({
                    message: message,
                    type: detectType(message),
                    onConfirm: function () {
                        approvedForms.add(form);

                        try {
                            if (typeof form.requestSubmit === 'function') {
                                if (submitter && submitter.form === form) {
                                    form.requestSubmit(submitter);
                                } else {
                                    form.requestSubmit();
                                }
                            } else {
                                form.submit();
                            }
                        } finally {
                            approvedForms.delete(form);
                        }
                    }
                });
            });
        });

        /*
        |--------------------------------------------------------------------------
        | KONVERSI INLINE CONFIRM PADA TOMBOL / LINK
        |--------------------------------------------------------------------------
        |
        | Contoh:
        |
        | onclick="return confirm('Kirim laporan?')"
        |
        */

        document.querySelectorAll(
            '[onclick]'
        ).forEach(function (element) {
            const inlineCode = element.getAttribute('onclick');
            const message = extractConfirmMessage(inlineCode);

            if (message === null) {
                return;
            }

            element.removeAttribute('onclick');

            element.addEventListener('click', function (event) {
                event.preventDefault();

                open({
                    message: message,
                    type: detectType(message),
                    onConfirm: function () {
                        const form = element.closest('form');

                        if (
                            form &&
                            element instanceof HTMLButtonElement &&
                            element.type === 'submit'
                        ) {
                            form.requestSubmit(element);
                            return;
                        }

                        if (
                            element instanceof HTMLAnchorElement &&
                            element.href
                        ) {
                            window.location.assign(element.href);
                            return;
                        }

                        if (form) {
                            form.requestSubmit();
                        }
                    }
                });
            });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | BACA PESAN CONFIRM INLINE
    |--------------------------------------------------------------------------
    */

    function extractConfirmMessage(code) {
        if (!code) {
            return null;
        }

        const trimmed = code.trim().replace(/;$/, '').trim();

        // Hanya konversi kode yang aman dikenali.
        const match = trimmed.match(
            /^return\s+(?:window\.)?confirm\s*\(\s*(['"])((?:\\.|(?!\1)[\s\S])*)\1\s*\)$/
        );

        if (!match) {
            return null;
        }

        return match[2]
            .replace(/\\n/g, '\n')
            .replace(/\\r/g, '\r')
            .replace(/\\'/g, "'")
            .replace(/\\"/g, '"')
            .replace(/\\\\/g, '\\');
    }

    /*
    |--------------------------------------------------------------------------
    | TIPE MODAL
    |--------------------------------------------------------------------------
    */

    function detectType(message) {
        const text = String(message).toLowerCase();

        if (
            text.includes('hapus') ||
            text.includes('permanen') ||
            text.includes('cabut akses') ||
            text.includes('tidak dapat dibatalkan')
        ) {
            return 'danger';
        }

        return 'confirm';
    }

    /*
    |--------------------------------------------------------------------------
    | BUKA MODAL
    |--------------------------------------------------------------------------
    */

    function open(options) {
        if (!overlay) {
            return;
        }

        const settings = options || {};
        const message = String(settings.message || '');

        previousFocus = document.activeElement;
        currentAction = settings.onConfirm || null;

        const isDanger = settings.type === 'danger';
        const isInfo = settings.type === 'info';

        eyebrowElement.textContent = isInfo
            ? 'INFORMASI'
            : isDanger
                ? 'KONFIRMASI PENGHAPUSAN'
                : 'KONFIRMASI TINDAKAN';

        titleElement.textContent = settings.title || (
            isInfo
                ? 'Informasi'
                : isDanger
                    ? 'Yakin Ingin Menghapus?'
                    : 'Konfirmasi Tindakan'
        );

        descriptionElement.textContent = message;

        confirmButton.textContent = settings.confirmText || (
            isInfo
                ? 'Mengerti'
                : isDanger
                    ? 'Ya, Lanjutkan'
                    : 'Lanjutkan'
        );

        confirmButton.classList.toggle(
            'danger',
            isDanger
        );

        cancelButton.hidden = isInfo;

        busy = false;
        confirmButton.disabled = false;

        overlay.hidden = false;
        document.body.style.overflow = 'hidden';

        if (isInfo) {
            confirmButton.focus();
        } else {
            cancelButton.focus();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TUTUP MODAL
    |--------------------------------------------------------------------------
    */

    function close() {
        if (!overlay || overlay.hidden) {
            return;
        }

        overlay.hidden = true;
        document.body.style.overflow = '';

        currentAction = null;

        if (
            previousFocus &&
            typeof previousFocus.focus === 'function'
        ) {
            previousFocus.focus();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | API GLOBAL
    |--------------------------------------------------------------------------
    |
    | Dapat dipakai untuk JavaScript custom:
    |
    | GinModal.confirm({
    |     message: 'Yakin ingin melanjutkan?',
    |     onConfirm: function () { ... }
    | });
    |
    | GinModal.info('Pesan informasi');
    |
    */

    window.GinModal = {
        confirm: function (options) {
            open(options);
        },

        info: function (message) {
            open({
                title: 'Informasi',
                message: message,
                type: 'info'
            });
        },

        close: close
    };

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initialize,
            { once: true }
        );
    } else {
        initialize();
    }
})();
</script>
@endonce
