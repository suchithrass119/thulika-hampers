/*
 * Admin chrome: sidebar, menu search, profile menu, confirm dialogs,
 * loading buttons, and local image previews. CSP-safe: no HTML injection.
 */

const storageKey = 'thulika-admin-sidebar';

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function setCollapsed(collapsed) {
    document.documentElement.classList.toggle('admin-collapsed', collapsed);
    try {
        localStorage.setItem(storageKey, collapsed ? 'collapsed' : 'expanded');
    } catch {
        // Private mode can block storage. The sidebar still works for this visit.
    }
}

function isMobile() {
    return window.matchMedia('(max-width: 63.99rem)').matches;
}

function closeMobileNav() {
    document.documentElement.classList.remove('admin-nav-open');
    const toggle = document.querySelector('[data-admin-nav-toggle]');
    if (toggle instanceof HTMLElement) {
        toggle.setAttribute('aria-expanded', 'false');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    try {
        if (!isMobile() && localStorage.getItem(storageKey) === 'collapsed') {
            document.documentElement.classList.add('admin-collapsed');
        }
    } catch {
        // Ignore storage errors.
    }

    document.querySelectorAll('[data-admin-nav-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            if (isMobile()) {
                const open = document.documentElement.classList.toggle('admin-nav-open');
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
                return;
            }

            setCollapsed(!document.documentElement.classList.contains('admin-collapsed'));
        });
    });

    document.querySelector('[data-admin-backdrop]')?.addEventListener('click', closeMobileNav);

    document.querySelectorAll('[data-admin-group-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const group = button.closest('[data-admin-group]');
            if (!(group instanceof HTMLElement)) {
                return;
            }

            const open = group.classList.toggle('is-open');
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    const search = document.querySelector('[data-admin-menu-search]');
    if (search instanceof HTMLInputElement) {
        search.addEventListener('input', () => {
            const term = search.value.trim().toLowerCase();
            document.querySelectorAll('[data-admin-group]').forEach((group) => {
                let visible = false;
                group.querySelectorAll('[data-admin-item]').forEach((item) => {
                    const label = item.getAttribute('data-admin-item') ?? '';
                    const match = term === '' || label.includes(term);
                    item.toggleAttribute('hidden', !match);
                    visible = visible || match;
                });
                group.toggleAttribute('hidden', !visible);
                if (term !== '' && visible) {
                    group.classList.add('is-open');
                }
            });
        });
    }

    const profile = document.querySelector('[data-admin-profile]');
    const profileButton = document.querySelector('[data-admin-profile-toggle]');
    const notify = document.querySelector('[data-admin-notify]');
    const notifyButton = document.querySelector('[data-admin-notify-toggle]');

    function closeMenus() {
        profile?.classList.remove('is-open');
        profileButton?.setAttribute('aria-expanded', 'false');
        notify?.classList.remove('is-open');
        notifyButton?.setAttribute('aria-expanded', 'false');
    }

    profileButton?.addEventListener('click', () => {
        if (!(profile instanceof HTMLElement) || !(profileButton instanceof HTMLElement)) {
            return;
        }

        const open = !profile.classList.contains('is-open');
        closeMenus();
        profile.classList.toggle('is-open', open);
        profileButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    notifyButton?.addEventListener('click', () => {
        if (!(notify instanceof HTMLElement) || !(notifyButton instanceof HTMLElement)) {
            return;
        }

        const open = !notify.classList.contains('is-open');
        closeMenus();
        notify.classList.toggle('is-open', open);
        notifyButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    document.addEventListener('click', ({ target }) => {
        if (!(target instanceof Element)) {
            return;
        }

        if (!target.closest('[data-admin-profile]') && !target.closest('[data-admin-notify]')) {
            closeMenus();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMobileNav();
            closeMenus();
        }
    });

    document.querySelectorAll('[data-confirm]').forEach((button) => {
        button.addEventListener('click', () => {
            const id = button.getAttribute('data-confirm');
            const dialog = id ? document.getElementById(id) : null;
            if (dialog instanceof HTMLDialogElement && !dialog.open) {
                dialog.showModal();
            }
        });
    });

    document.addEventListener('click', ({ target }) => {
        if (!(target instanceof Element)) {
            return;
        }

        const dialog = target.closest('dialog');
        if (dialog && (target === dialog || target.closest('[data-close]'))) {
            dialog.close();
        }
    });

    document.querySelectorAll('form[data-admin-busy]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (button instanceof HTMLButtonElement) {
                button.setAttribute('aria-busy', 'true');
                button.disabled = true;
            }
        });
    });

    document.querySelectorAll('[data-image-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            if (!(input instanceof HTMLInputElement) || input.files === null) {
                return;
            }

            const targetId = input.getAttribute('data-image-preview');
            const preview = targetId ? document.getElementById(targetId) : null;
            if (!(preview instanceof HTMLElement)) {
                return;
            }

            preview.replaceChildren();
            Array.from(input.files).forEach((file) => {
                if (!file.type.startsWith('image/')) {
                    return;
                }

                const reader = new FileReader();
                reader.addEventListener('load', () => {
                    if (typeof reader.result !== 'string') {
                        return;
                    }

                    const image = document.createElement('img');
                    image.src = reader.result;
                    image.alt = file.name;
                    image.width = 96;
                    image.height = 96;
                    preview.append(image);
                });
                reader.readAsDataURL(file);
            });
        });
    });

    if (prefersReducedMotion()) {
        document.documentElement.classList.add('admin-reduce-motion');
    }
});
