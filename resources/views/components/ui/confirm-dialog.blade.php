<dialog id="rdm-confirm-dialog" class="modal" aria-modal="true">
    <div class="modal-box max-w-md border border-base-300 bg-base-100 p-5">
        <div class="flex items-start gap-3.5">
            <span
                data-confirm-icon-wrap
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-error/10 text-error"
            >
                <x-ui.icon name="warning" class="h-5 w-5" />
            </span>
            <div class="min-w-0 flex-1 space-y-1">
                <h3 data-confirm-title class="text-base font-semibold text-base-content">Konfirmasi Aksi</h3>
                <p data-confirm-message class="text-sm leading-relaxed text-base-content/75">
                    Apakah Anda yakin ingin melanjutkan tindakan ini?
                </p>
            </div>
        </div>

        <div class="modal-action mt-5 border-t border-base-300 pt-3">
            <button type="button" data-confirm-cancel class="btn btn-ghost btn-sm">Batal</button>
            <button type="button" data-confirm-accept class="btn btn-error btn-sm">Ya, Hapus</button>
        </div>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button aria-label="Tutup dialog konfirmasi">Tutup</button>
    </form>
</dialog>

<script>
    (function () {
        if (window.__rdmConfirmBound) {
            return;
        }
        window.__rdmConfirmBound = true;

        var pendingForm = null;

        function getDialogElements() {
            var dialog = document.getElementById('rdm-confirm-dialog');
            if (!dialog) {
                return null;
            }
            return {
                dialog: dialog,
                title: dialog.querySelector('[data-confirm-title]'),
                message: dialog.querySelector('[data-confirm-message]'),
                iconWrap: dialog.querySelector('[data-confirm-icon-wrap]'),
                acceptBtn: dialog.querySelector('[data-confirm-accept]'),
                cancelBtn: dialog.querySelector('[data-confirm-cancel]'),
            };
        }

        function closeOpenPopovers() {
            document.querySelectorAll('[popover]:popover-open').forEach(function (el) {
                try {
                    el.hidePopover();
                } catch (e) {}
            });
        }

        function openConfirm(form, trigger) {
            var els = getDialogElements();
            if (!els || !form) {
                return;
            }

            closeOpenPopovers();
            pendingForm = form;

            var source = trigger || form;
            var message = source.getAttribute('data-confirm') || form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            var title = source.getAttribute('data-confirm-title') || form.getAttribute('data-confirm-title') || 'Konfirmasi Aksi';
            var label = source.getAttribute('data-confirm-label') || form.getAttribute('data-confirm-label') || 'Ya, Lanjutkan';
            var variant = source.getAttribute('data-confirm-variant') || form.getAttribute('data-confirm-variant') || 'error';

            els.title.textContent = title;
            els.message.textContent = message;
            els.acceptBtn.textContent = label;

            els.acceptBtn.classList.remove('btn-error', 'btn-warning', 'btn-primary');
            els.iconWrap.classList.remove('bg-error/10', 'text-error', 'bg-warning/10', 'text-warning', 'bg-primary/10', 'text-primary');

            if (variant === 'warning') {
                els.acceptBtn.classList.add('btn-warning');
                els.iconWrap.classList.add('bg-warning/10', 'text-warning');
            } else if (variant === 'primary') {
                els.acceptBtn.classList.add('btn-primary');
                els.iconWrap.classList.add('bg-primary/10', 'text-primary');
            } else {
                els.acceptBtn.classList.add('btn-error');
                els.iconWrap.classList.add('bg-error/10', 'text-error');
            }

            if (typeof els.dialog.showModal === 'function') {
                els.dialog.showModal();
            }
        }

        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!(form instanceof HTMLFormElement)) {
                return;
            }
            if (!form.hasAttribute('data-confirm') || form.dataset.confirmAccepted === '1') {
                return;
            }

            event.preventDefault();
            openConfirm(form, form);
        }, true);

        document.addEventListener('click', function (event) {
            var target = event.target;
            if (!(target instanceof Element)) {
                return;
            }

            var trigger = target.closest('[data-confirm-target]');
            if (trigger) {
                var targetId = trigger.getAttribute('data-confirm-target');
                var form = targetId ? document.getElementById(targetId) : null;
                if (form instanceof HTMLFormElement) {
                    event.preventDefault();
                    openConfirm(form, trigger);
                }
                return;
            }

            var cancelBtn = target.closest('[data-confirm-cancel]');
            if (cancelBtn) {
                var els = getDialogElements();
                pendingForm = null;
                if (els && els.dialog.open) {
                    els.dialog.close();
                }
                return;
            }

            var acceptBtn = target.closest('[data-confirm-accept]');
            if (acceptBtn) {
                var elsAccept = getDialogElements();
                var formToSubmit = pendingForm;
                pendingForm = null;
                if (elsAccept && elsAccept.dialog.open) {
                    elsAccept.dialog.close();
                }
                if (formToSubmit) {
                    formToSubmit.dataset.confirmAccepted = '1';
                    if (typeof formToSubmit.requestSubmit === 'function') {
                        formToSubmit.requestSubmit();
                    } else {
                        formToSubmit.submit();
                    }
                }
            }
        });
    })();
</script>
