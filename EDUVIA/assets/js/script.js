document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    var menuButton = document.querySelector('[data-admin-menu]');
    var menu = document.querySelector('[data-admin-sidebar]');
    if (menuButton && menu) {
        menuButton.addEventListener('click', function () {
            var isOpen = menu.classList.toggle('is-open');
            menuButton.setAttribute('aria-expanded', String(isOpen));
        });
    }
});
