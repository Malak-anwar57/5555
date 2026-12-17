// Add a few helpful checks while keeping server-side validation authoritative.
document.addEventListener('DOMContentLoaded', function () {
    var forms = document.querySelectorAll('form[data-validate]');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var password = form.querySelector('[name="password"]');
            var confirmation = form.querySelector('[data-match="password"]');

            if (password && password.value.length < 8) {
                event.preventDefault();
                password.setCustomValidity('Use at least 8 characters.');
                password.reportValidity();
                password.addEventListener('input', function clearPasswordMessage() {
                    password.setCustomValidity('');
                }, { once: true });
                return;
            }

            if (password && confirmation && password.value !== confirmation.value) {
                event.preventDefault();
                confirmation.setCustomValidity('The passwords do not match.');
                confirmation.reportValidity();
                confirmation.addEventListener('input', function clearMatchMessage() {
                    confirmation.setCustomValidity('');
                }, { once: true });
            }
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });
});
