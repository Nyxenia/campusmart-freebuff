<!doctype html>
<html lang="en">
    <head><meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1"> <title>Admin Profile - CampusMart</title> <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> <link rel="stylesheet" href="../css/admin.css"> <link rel="stylesheet" href="../css/profile.css">
    </head>
    <body>
        <div class="admin-shell">
            <aside class="admin-sidebar"><a class="admin-brand" href="dashboard.php"><img src="../../images/image.png" alt=""><span>CampusMart</span><small>ADMIN</small></a>
                <nav class="admin-nav" aria-label="Admin navigation"><a class="admin-nav-link" href="dashboard.php"><img src="../../images/dashboard.png" alt="" class="admin-nav-icon"><span>Dashboard</span></a> <a class="admin-nav-link" href="listings.php"><i class="fa-solid fa-box-open" aria-hidden="true"></i><span>Items &amp; Listings</span></a> <a class="admin-nav-link" href="students.php"><i class="fa-solid fa-users" aria-hidden="true"></i><span>Students &amp; Accounts</span></a> <a class="admin-nav-link" href="promos.php"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i><span>Banners &amp; Promos</span></a> <a class="admin-nav-link" href="reports.php"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span>Safety Reports</span></a> <a class="admin-nav-link active" href="profile.php" aria-current="page"><i class="fa-solid fa-user-gear" aria-hidden="true"></i><span>Admin Profile</span></a>
                 <a class="admin-nav-link" href="settings.php"><i class="fa-solid fa-gear" aria-hidden="true"></i><span>Settings</span></a></nav><a class="admin-back-link" href="../../user/userphp/dashboard.php"><i class="fa-solid fa-arrow-left"></i><span>Back to CampusMart</span></a>
            </aside>
            <main class="admin-main">
                <header class="admin-topbar"><a class="admin-profile-back" href="dashboard.php"><i class="fa-solid fa-arrow-left"></i> Admin dashboard</a>
                    <div class="admin-top-actions"><span class="prototype-tag">Database profile</span><span class="admin-avatar" id="headerAdminAvatar"><i class="fa-solid fa-user" aria-hidden="true"></i></span><span class="admin-name" id="headerAdminName">Admin</span>
                    </div>
                </header>
                <div class="admin-content">
                    <div class="prototype-notice"><i class="fa-solid fa-circle-info"></i><span>Your profile details are saved to your CampusMart admin account.</span>
                    </div>
                    <div class="admin-status" id="profileStatus" role="status" hidden>
                    </div>
                    <div class="view-heading">
                        <div>
                            <p class="eyebrow">ACCOUNT SETTINGS
                            </p>
                            <h1>Admin Profile
                            </h1>
                        </div>
                    </div>
                    <section class="admin-panel admin-profile-panel" aria-labelledby="profileTitle">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">YOUR DETAILS
                                </p>
                                <h2 id="profileTitle">Profile information
                                </h2>
                            </div><span class="status-pill active">Administrator</span>
                        </div>
                        <form id="adminProfileForm" class="admin-profile-form">
                            <div class="admin-profile-avatar" id="adminProfileAvatar"><i class="fa-solid fa-user" aria-hidden="true"></i>
                            </div>
                            <div class="admin-profile-fields">
                                <div class="admin-profile-photo-control">
                                    <label class="admin-photo-button" for="adminProfilePhoto"><i class="fa-solid fa-camera" aria-hidden="true"></i> Change profile photo</label>
                                    <button class="admin-photo-button" id="removeAdminPhoto" type="button">Remove photo</button>
                                    <input id="adminProfilePhoto" type="file" accept="image/*">
                                    <small>Choose an image up to 5 MB. It will be resized before saving.</small>
                                </div>
                                <label class="admin-profile-field">Display name<input name="name" type="text" maxlength="60" required autocomplete="name">
                                </label>
                                <label class="admin-profile-field">Email address<input name="email" type="email" maxlength="254" required autocomplete="email">
                                </label>
                                <label class="admin-profile-field admin-profile-bio">About<textarea name="bio" rows="4" maxlength="240" placeholder="Add a short note about your admin profile"></textarea>
                                </label>
                            </div>
                            <div class="admin-profile-actions"><button class="small-button approve" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save profile</button><button class="small-button" id="resetAdminProfile" type="button">Reset</button>
                            </div>
                        </form>
                    </section>
                    <footer class="admin-footer">CampusMart Admin <span>Profile details are saved to your account.</span>
                    </footer>
                </div>
            </main>
        </div><script src="../../shared/js/auth.js"></script><script src="../js/profile.js"></script>
    </body>
</html>
