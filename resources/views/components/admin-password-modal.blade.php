{{-- Single reusable modal: set data-* on trigger buttons via critical-action-button partial. --}}
<dialog id="admin-password-modal" class="admin-password-modal" aria-labelledby="admin-password-modal-title">
    <form id="admin-password-modal-form" method="POST" class="admin-password-modal__form">
        @csrf
        <h2 id="admin-password-modal-title" class="admin-password-modal__title">Confirm action</h2>
        <p id="admin-password-modal-message" class="admin-password-modal__message"></p>
        <label for="admin-password-modal-input" class="admin-password-modal__label">Admin password</label>
        <input
            id="admin-password-modal-input"
            type="password"
            name="admin_password"
            class="admin-password-modal__input"
            placeholder="Type your admin password"
            required
            autocomplete="current-password"
        >
        <div class="admin-password-modal__actions">
            <button type="button" class="btn btn-ghost btn-sm" data-admin-password-cancel>Cancel</button>
            <button type="submit" class="btn btn-sm" id="admin-password-modal-submit">Confirm</button>
        </div>
    </form>
</dialog>

<script>
(function () {
    var modal = document.getElementById('admin-password-modal');
    var form = document.getElementById('admin-password-modal-form');
    var titleEl = document.getElementById('admin-password-modal-title');
    var messageEl = document.getElementById('admin-password-modal-message');
    var submitEl = document.getElementById('admin-password-modal-submit');
    var passwordEl = document.getElementById('admin-password-modal-input');

    if (!modal || !form) {
        return;
    }

    function openModal(trigger) {
        form.action = trigger.getAttribute('data-admin-password-action') || '';
        titleEl.textContent = trigger.getAttribute('data-admin-password-title') || 'Confirm action';
        messageEl.textContent = trigger.getAttribute('data-admin-password-message') || '';
        submitEl.textContent = trigger.getAttribute('data-admin-password-label') || 'Confirm';

        submitEl.className = 'btn btn-sm';
        if (trigger.getAttribute('data-admin-password-danger') === '1') {
            submitEl.classList.add('btn-danger');
        } else if (trigger.getAttribute('data-admin-password-ghost') === '1') {
            submitEl.classList.add('btn-ghost');
        }

        passwordEl.value = '';
        modal.showModal();
        passwordEl.focus();
    }

    document.querySelectorAll('[data-admin-password-trigger]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            openModal(trigger);
        });
    });

    document.querySelectorAll('[data-admin-password-cancel]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            modal.close();
        });
    });

    modal.addEventListener('cancel', function () {
        passwordEl.value = '';
    });

    modal.addEventListener('close', function () {
        passwordEl.value = '';
    });
})();
</script>
