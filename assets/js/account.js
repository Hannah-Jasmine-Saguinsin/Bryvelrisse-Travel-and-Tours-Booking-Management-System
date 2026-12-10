// account.js - buttons on the "My Account" page

document.addEventListener('DOMContentLoaded', function () {

    // ---------- Elements ----------
    const editDetailsButton = document.getElementById('edit-details-btn');
    const detailsView = document.getElementById('details-view');
    const detailsForm = document.getElementById('details-form');
    const cancelDetailsButton = document.getElementById('cancel-details');

    const avatarPickButton = document.getElementById('avatar-pick');
    const avatarInput = document.getElementById('avatar-input');
    const avatarForm = document.getElementById('avatar-form');
    const avatarViewButton = document.getElementById('avatar-view');
    const avatarDialog = document.getElementById('avatar-dialog');
    const avatarCloseButton = document.getElementById('avatar-close');

    const MAX_PICTURE_SIZE = 2 * 1024 * 1024; // 2 MB

    // ---------- Helper functions ----------

    // Shows the "edit my details" form (true) or the normal details text (false)
    function showDetailsForm(show) {
        detailsForm.hidden = !show;
        detailsView.hidden = show;
        editDetailsButton.setAttribute('aria-expanded', show ? 'true' : 'false');

        if (show) {
            document.getElementById('full_name').focus();
        }
    }

    // Opens or closes a hidden form (used by the "Edit" buttons on each booking)
    function toggleForm(formId) {
        const form = document.getElementById(formId);
        form.hidden = !form.hidden;

        // Update every button that controls this form, for screen readers
        const buttons = document.querySelectorAll('[data-edit="' + formId + '"][aria-expanded]');
        for (let i = 0; i < buttons.length; i++) {
            buttons[i].setAttribute('aria-expanded', form.hidden ? 'false' : 'true');
        }
    }

    // ---------- Event listeners ----------

    // Edit my details
    if (editDetailsButton) {
        editDetailsButton.addEventListener('click', function () {
            showDetailsForm(detailsForm.hidden);
        });

        cancelDetailsButton.addEventListener('click', function () {
            detailsForm.reset();
            showDetailsForm(false);
        });
    }

    // "Edit" buttons on each booking inquiry
    const editButtons = document.querySelectorAll('[data-edit]');
    for (let i = 0; i < editButtons.length; i++) {
        editButtons[i].addEventListener('click', function () {
            toggleForm(this.getAttribute('data-edit'));
        });
    }

    // Forms that need an "Are you sure?" question first (for example, delete)
    const confirmForms = document.querySelectorAll('form[data-confirm]');
    for (let i = 0; i < confirmForms.length; i++) {
        confirmForms[i].addEventListener('submit', function (event) {
            const question = this.getAttribute('data-confirm');
            if (!confirm(question)) {
                event.preventDefault();
            }
        });
    }

    // Profile picture: the button opens the hidden file picker
    if (avatarPickButton && avatarInput) {
        avatarPickButton.addEventListener('click', function () {
            avatarInput.click();
        });

        // When a file is chosen, check its size, then upload it right away
        avatarInput.addEventListener('change', function () {
            if (avatarInput.files.length === 0) {
                return;
            }

            if (avatarInput.files[0].size > MAX_PICTURE_SIZE) {
                alert('That picture is too large (2 MB maximum).');
                avatarInput.value = '';
                return;
            }

            avatarForm.submit();
        });
    }

    // Clicking the profile picture shows it bigger in a pop-up
    if (avatarViewButton && avatarDialog) {
        avatarViewButton.addEventListener('click', function () {
            avatarDialog.showModal();
        });

        avatarCloseButton.addEventListener('click', function () {
            avatarDialog.close();
        });

        // Clicking the dark area outside the picture also closes it
        avatarDialog.addEventListener('click', function (event) {
            if (event.target === avatarDialog) {
                avatarDialog.close();
            }
        });
    }
});
