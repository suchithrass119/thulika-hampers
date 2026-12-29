/*
 * data-open="id" opens a dialog, data-close closes it.
 * The native dialog element handles focus, Escape and screen readers.
 */
export function openDialog(id) {
    const dialog = document.getElementById(id);

    if (dialog instanceof HTMLDialogElement && !dialog.open) {
        document.querySelectorAll('dialog[open]').forEach((other) => other.close());
        dialog.showModal();
    }
}

document.addEventListener('click', ({ target }) => {
    if (!(target instanceof Element)) {
        return;
    }

    const opener = target.closest('[data-open]');

    if (opener) {
        openDialog(opener.getAttribute('data-open'));

        return;
    }

    const dialog = target.closest('dialog');

    // A click on the dialog element itself is a click on the backdrop.
    if (dialog && (target === dialog || target.closest('[data-close]'))) {
        dialog.close();
    }
});
