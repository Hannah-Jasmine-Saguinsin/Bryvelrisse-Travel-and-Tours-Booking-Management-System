// reset-password.js - checks that both password boxes match before the form is sent

document.addEventListener('DOMContentLoaded', function () {

    // ---------- Elements ----------
    const resetForm = document.getElementById('resetForm');
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    const matchHint = document.getElementById('matchHint');

    // The form only appears when the reset link is valid
    if (!resetForm) {
        return;
    }

    // ---------- Helper function ----------

    // Shows "Passwords do not match." under the second box when needed
    function checkPasswordsMatch() {
        if (confirmPassword.value !== '' && newPassword.value !== confirmPassword.value) {
            matchHint.textContent = 'Passwords do not match.';
        } else {
            matchHint.textContent = '';
        }
    }

    // ---------- Event listeners ----------
    newPassword.addEventListener('input', checkPasswordsMatch);
    confirmPassword.addEventListener('input', checkPasswordsMatch);

    resetForm.addEventListener('submit', function (event) {
        if (newPassword.value !== confirmPassword.value) {
            event.preventDefault(); // stop sending the form
            checkPasswordsMatch();
            confirmPassword.focus();
        }
    });
});
