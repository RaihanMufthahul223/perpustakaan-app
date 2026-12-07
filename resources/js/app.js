const onReady = (callback) => {
    if (document.readyState !== 'loading') {
        callback();
    } else {
        document.addEventListener('DOMContentLoaded', callback);
    }
};

onReady(() => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.dataset.passwordToggle);

        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const isPassword = input.getAttribute('type') === 'password';

            input.setAttribute('type', isPassword ? 'text' : 'password');
            button.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

            button.querySelectorAll('[data-eye-open]').forEach((icon) => icon.classList.toggle('hidden', isPassword));
            button.querySelectorAll('[data-eye-closed]').forEach((icon) => icon.classList.toggle('hidden', !isPassword));
        });
    });

    const sidebar = document.getElementById('app-sidebar');
    const overlay = document.getElementById('app-sidebar-overlay');

    if (!sidebar) {
        return;
    }

    const setSidebarOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        sidebar.classList.toggle('translate-x-0', open);

        if (overlay) {
            overlay.classList.toggle('hidden', !open);
        }

        document.body.classList.toggle('overflow-hidden', open);
    };

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            setSidebarOpen(sidebar.classList.contains('-translate-x-full'));
        });
    });

    overlay?.addEventListener('click', () => setSidebarOpen(false));
});
