<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusMart - Reset Password</title>
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/password-reset.css">
    <link href="https://fonts.googleapis.com/css2?family=Konkhmer+Sleokchher&family=Kosugi+Maru&family=Mouse+Memoirs&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
<div class="main-card">
    <section class="left-panel">
        <div class="brand-header"><div class="brand-row"><span class="welcome-text">Welcome to</span><div class="logo-container"><img src="../../images/image.png" alt="CampusMart Logo" class="logo-image"><h1 class="brand-title">CampusMart</h1></div></div></div>
        <div class="description"><p>A student marketplace for textbooks, uniforms, gadgets, and school supplies.</p></div>
        <div class="illustration-container"><img src="../../images/illustration.png" alt="CampusMart school essentials"></div>
        <div class="quote">"Save money, trade safely<br>with your school<br>community."</div>
    </section>
    <section class="right-panel">
        <div class="form-content reset-content">
            <h2 class="form-heading">Forgot Password?</h2>
            <p class="reset-intro">Enter the email address on your CampusMart account. If it matches, we’ll send you a 6-digit reset code.</p>
            <form id="forgotForm">
                <div class="form-group"><label for="email">Account email</label><input class="custom-input" type="email" id="email" name="email" maxlength="100" autocomplete="email" required></div>
                <p class="reset-message" id="resetMessage" role="status" aria-live="polite"></p>
                <button class="btn-login" id="requestCodeButton" type="submit">Send reset code</button>
                <div id="codeFields" hidden>
                    <div class="form-group"><label for="resetCode">6-digit code</label><input class="custom-input" type="text" id="resetCode" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" disabled></div>
                    <div class="form-group"><label for="newPassword">New password</label><input class="custom-input" type="password" id="newPassword" autocomplete="new-password" minlength="8" maxlength="200" disabled></div>
                    <div class="form-group"><label for="confirmPassword">Confirm new password</label><input class="custom-input" type="password" id="confirmPassword" autocomplete="new-password" minlength="8" maxlength="200" disabled></div>
                    <button class="btn-login" id="resetPasswordButton" type="button">Reset password</button>
                </div>
                <a class="signup-link" href="login.php">Back to log in</a>
            </form>
        </div>
    </section>
</div>
<script src="../js/password-reset.js?v=email-code-1"></script>
</body>
</html>
