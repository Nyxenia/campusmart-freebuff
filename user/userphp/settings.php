<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - CampusMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/settings.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <div class="brand"><div class="brand-icon"><img src="../../images/image.png" alt=""></div><h1>CampusMart</h1></div>
        <nav class="sidebar-menu" aria-label="Main navigation">
            <a class="nav-link" data-page="Dashboard" href="dashboard.php"><img src="../../images/dashboard.png" alt="" class="nav-custom-icon"><span>Dashboard</span></a>
            <a class="nav-link" href="categories.php"><i class="fa-solid fa-list"></i><span>Categories</span></a>
            <a class="nav-link" data-page="Active Sells/Selling" href="activesells.php"><img src="../../images/active-sells-icon.png" alt="" class="nav-custom-icon"><span>Active Sells/Selling</span></a>
            <a class="nav-link" href="favorites.php"><i class="fa-regular fa-heart"></i><span>Favorites/Saved</span></a>
            <a class="nav-link" data-page="Messages" href="messages.php"><i class="fa-regular fa-message"></i><span>Messages</span></a>
            <a class="nav-link" href="trade-offers.php"><i class="fa-solid fa-handshake"></i><span>Trade Offers</span></a>
            <a class="nav-link active" href="settings.php" aria-current="page"><i class="fa-solid fa-gear"></i><span>Settings</span></a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar"><div class="settings-topbar-title">Account settings</div><a class="settings-home-link" href="dashboard.php"><i class="fa-solid fa-arrow-left"></i> Back to CampusMart</a></header>
        <section class="settings-page" aria-labelledby="settingsTitle">
            <p class="settings-eyebrow">YOUR ACCOUNT</p>
            <h1 id="settingsTitle">Settings</h1>
            <p class="settings-intro">Manage your CampusMart account and marketplace activity.</p>

            <section class="settings-group" aria-labelledby="accountSettingsTitle">
                <h2 id="accountSettingsTitle">My Account</h2>
                <a class="settings-row" href="profile.php"><span class="settings-icon"><i class="fa-solid fa-user-pen" aria-hidden="true"></i></span><span class="settings-row-copy"><strong>Edit profile</strong><small>Update your personal information, student details, and profile photo.</small></span><i class="fa-solid fa-chevron-right settings-chevron" aria-hidden="true"></i></a>
                <a class="settings-row" href="forgot-password.php"><span class="settings-icon settings-icon-security"><i class="fa-solid fa-lock" aria-hidden="true"></i></span><span class="settings-row-copy"><strong>Change password</strong><small>Request a secure password reset link by email.</small></span><i class="fa-solid fa-chevron-right settings-chevron" aria-hidden="true"></i></a>
            </section>

            <section class="settings-group" aria-labelledby="marketplaceSettingsTitle">
                <h2 id="marketplaceSettingsTitle">Marketplace</h2>
                <a class="settings-row" href="activesells.php"><span class="settings-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span><span class="settings-row-copy"><strong>My listings</strong><small>Manage the items you are selling on CampusMart.</small></span><i class="fa-solid fa-chevron-right settings-chevron" aria-hidden="true"></i></a>
                <a class="settings-row" href="favorites.php"><span class="settings-icon"><i class="fa-regular fa-heart" aria-hidden="true"></i></span><span class="settings-row-copy"><strong>Saved items</strong><small>Review listings you have added to your favorites.</small></span><i class="fa-solid fa-chevron-right settings-chevron" aria-hidden="true"></i></a>
            </section>

            <section class="settings-group settings-account-actions" aria-labelledby="accountActionsTitle">
                <h2 id="accountActionsTitle">Account Actions</h2>
                <button class="settings-row settings-logout" id="settingsLogout" type="button"><span class="settings-icon settings-icon-security"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i></span><span class="settings-row-copy"><strong>Log out</strong><small>End your CampusMart session on this device.</small></span><i class="fa-solid fa-chevron-right settings-chevron" aria-hidden="true"></i></button>
                <p class="settings-note" id="settingsMessage" role="status" hidden></p>
            </section>
        </section>
    </main>
</div>
<script src="../../shared/js/auth.js"></script>
<script src="../js/settings.js"></script>
<script src="../js/message-notifications.js"></script>
</body>
</html>
