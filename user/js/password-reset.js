const resetMessage = document.getElementById('resetMessage');

function showResetMessage(message, kind = '') {
    resetMessage.textContent = message;
    resetMessage.className = `reset-message ${kind}`.trim();
}

const forgotForm = document.getElementById('forgotForm');
if (forgotForm) {
    const emailInput = document.getElementById('email');
    const codeFields = document.getElementById('codeFields');
    const requestCodeButton = document.getElementById('requestCodeButton');
    const resetPasswordButton = document.getElementById('resetPasswordButton');

    forgotForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!codeFields.hidden) return;

        requestCodeButton.disabled = true;
        showResetMessage('Sending request…');
        try {
            const response = await fetch('../../php/api/password_reset.php?action=request', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email: emailInput.value.trim() })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'Could not process the request.');

            showResetMessage(`${result.message} Enter it below within 15 minutes.`, 'success');
            emailInput.readOnly = true;
            codeFields.hidden = false;
            codeFields.querySelectorAll('input').forEach((input) => {
                input.disabled = false;
                input.required = true;
            });
            document.getElementById('resetCode').focus();
        } catch (error) {
            showResetMessage(error.message || 'Could not process the request.', 'error');
        } finally {
            requestCodeButton.disabled = false;
        }
    });

    resetPasswordButton.addEventListener('click', async () => {
        const code = document.getElementById('resetCode').value.trim();
        const password = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        if (!/^\d{6}$/.test(code)) {
            showResetMessage('Enter the 6-digit code from your email.', 'error');
            return;
        }
        if (password !== confirmPassword) {
            showResetMessage('The passwords do not match.', 'error');
            return;
        }

        resetPasswordButton.disabled = true;
        showResetMessage('Updating password…');
        try {
            const response = await fetch('../../php/api/password_reset.php?action=reset-code', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email: emailInput.value.trim(), code, password })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'Could not reset the password.');

            showResetMessage('Password updated. You can now log in.', 'success');
            codeFields.hidden = true;
            requestCodeButton.hidden = true;
            emailInput.value = '';
            emailInput.readOnly = false;
        } catch (error) {
            showResetMessage(error.message || 'Could not reset the password.', 'error');
        } finally {
            resetPasswordButton.disabled = false;
        }
    });
}

// Keep previously issued reset links working until they expire.
const resetForm = document.getElementById('resetForm');
if (resetForm) {
    const token = new URLSearchParams(window.location.search).get('token') || '';
    if (!token) showResetMessage('This reset link is missing its token. Request a new code.', 'error');
    resetForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        if (password !== confirmPassword) {
            showResetMessage('The passwords do not match.', 'error');
            return;
        }
        if (!token) return;

        const button = resetForm.querySelector('button[type="submit"]');
        button.disabled = true;
        showResetMessage('Updating password…');
        try {
            const response = await fetch('../../php/api/password_reset.php?action=reset', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ token, password })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'Could not reset the password.');
            showResetMessage('Password updated. You can now log in.', 'success');
            resetForm.reset();
        } catch (error) {
            showResetMessage(error.message || 'Could not reset the password.', 'error');
        } finally {
            button.disabled = false;
        }
    });
}
