<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Settings - CampusMart Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/settings.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="dashboard.php"><img src="../../images/image.png" alt=""><span>CampusMart</span><small>ADMIN</small></a>
        <nav class="admin-nav" aria-label="Admin navigation">
            <a class="admin-nav-link" href="dashboard.php"><img src="../../images/dashboard.png" alt="" class="admin-nav-icon"><span>Dashboard</span></a>
            <a class="admin-nav-link" href="listings.php"><i class="fa-solid fa-box-open" aria-hidden="true"></i><span>Items &amp; Listings</span></a>
            <a class="admin-nav-link" href="students.php"><i class="fa-solid fa-users" aria-hidden="true"></i><span>Students &amp; Accounts</span></a>
            <a class="admin-nav-link" href="promos.php"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i><span>Banners &amp; Promos</span></a>
            <a class="admin-nav-link" href="reports.php"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span>Safety Reports</span></a>
            <a class="admin-nav-link" href="settings.php" aria-current="page"><i class="fa-solid fa-gear" aria-hidden="true"></i><span>Settings</span></a>
        </nav>
        <a class="admin-back-link" href="../../user/userphp/dashboard.php"><i class="fa-solid fa-arrow-left"></i><span>Back to CampusMart</span></a>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <a class="admin-settings-back" href="dashboard.php"><i class="fa-solid fa-arrow-left"></i> Admin dashboard</a>
            <div class="admin-top-actions"><a class="admin-profile-link" href="profile.php" aria-label="Open admin profile"><span class="admin-avatar"><i class="fa-solid fa-user"></i></span><span class="admin-name">Admin</span></a></div>
        </header>
        <div class="admin-content">
            <div class="view-heading"><div><p class="eyebrow">CONTROL CENTER</p><h1>Settings</h1></div></div>
            <p class="admin-settings-intro">Manage your administrator account and marketplace operations.</p>
            <div class="admin-settings-notice" id="adminSettingsRoleNotice" role="status" hidden>
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <span>CampusMart uses separate settings for admins and students. You’re signed in as an admin, so Admin Settings are shown. To use a student account, log out and sign in with that account.</span>
            </div>
            <section class="admin-settings-group" aria-labelledby="adminAccountSettingsTitle">
                <h2 id="adminAccountSettingsTitle">Admin Account</h2>
                <a class="admin-settings-row" href="profile.php"><span class="admin-settings-icon"><i class="fa-solid fa-user-gear" aria-hidden="true"></i></span><span class="admin-settings-copy"><strong>Admin profile</strong><small>Update your name, email address, and profile details.</small></span><i class="fa-solid fa-chevron-right admin-settings-chevron" aria-hidden="true"></i></a>
                <a class="admin-settings-row" href="../../user/userphp/forgot-password.php"><span class="admin-settings-icon admin-settings-security"><i class="fa-solid fa-lock" aria-hidden="true"></i></span><span class="admin-settings-copy"><strong>Change password</strong><small>Request a secure password reset link by email.</small></span><i class="fa-solid fa-chevron-right admin-settings-chevron" aria-hidden="true"></i></a>
            </section>
            <section class="admin-settings-group" aria-labelledby="adminMarketplaceSettingsTitle">
                <h2 id="adminMarketplaceSettingsTitle">Marketplace</h2>
                <a class="admin-settings-row" href="listings.php"><span class="admin-settings-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span><span class="admin-settings-copy"><strong>Listing rules and approvals</strong><small>Review, approve, or moderate marketplace listings.</small></span><i class="fa-solid fa-chevron-right admin-settings-chevron" aria-hidden="true"></i></a>
                <a class="admin-settings-row" href="promos.php"><span class="admin-settings-icon"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i></span><span class="admin-settings-copy"><strong>Promotions</strong><small>Manage the promotions shown to CampusMart users.</small></span><i class="fa-solid fa-chevron-right admin-settings-chevron" aria-hidden="true"></i></a>
            </section>
            <section class="admin-settings-group" aria-labelledby="adminManagementSettingsTitle">
                <h2 id="adminManagementSettingsTitle">User Management and Safety</h2>
                <a class="admin-settings-row" href="students.php"><span class="admin-settings-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span><span class="admin-settings-copy"><strong>Student accounts</strong><small>Review accounts and manage their active status.</small></span><i class="fa-solid fa-chevron-right admin-settings-chevron" aria-hidden="true"></i></a>
                <a class="admin-settings-row" href="reports.php"><span class="admin-settings-icon admin-settings-security"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span><span class="admin-settings-copy"><strong>Safety reports</strong><small>Review reports submitted about marketplace listings.</small></span><i class="fa-solid fa-chevron-right admin-settings-chevron" aria-hidden="true"></i></a>
            </section>
            <section class="admin-settings-group admin-settings-actions" aria-labelledby="adminActionsTitle">
                <h2 id="adminActionsTitle">Account Actions</h2>
                <button class="admin-settings-row admin-settings-logout" id="adminSettingsLogout" type="button"><span class="admin-settings-icon admin-settings-security"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i></span><span class="admin-settings-copy"><strong>Log out</strong><small>End your administrator session on this device.</small></span><i class="fa-solid fa-chevron-right admin-settings-chevron" aria-hidden="true"></i></button>
                <p class="admin-settings-message" id="adminSettingsMessage" role="status" hidden></p>
            </section>
            <footer class="admin-footer">CampusMart Admin <span>Account settings</span></footer>
        </div>
    </main>
</div>
<script src="../../shared/js/auth.js?v=remember-me-1"></script>
<script src="../js/settings.js"></script>
</body>
</html>
