<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusMart - Choose a New Password</title>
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
            <h2 class="form-heading">Choose a New Password</h2>
            <p class="reset-intro">Use at least 8 characters. This link can only be used once.</p>
            <form id="resetForm">
                <div class="form-group"><label for="password">New password</label><input class="custom-input" type="password" id="password" autocomplete="new-password" minlength="8" maxlength="200" required></div>
                <div class="form-group"><label for="confirmPassword">Confirm new password</label><input class="custom-input" type="password" id="confirmPassword" autocomplete="new-password" minlength="8" maxlength="200" required></div>
                <p class="reset-message" id="resetMessage" role="status" aria-live="polite"></p>
                <button class="btn-login" type="submit">Update password</button>
                <a class="signup-link" href="login.php">Back to log in</a>
            </form>
        </div>
    </section>
</div>
<script src="../js/password-reset.js"></script>
</body>
</html>
