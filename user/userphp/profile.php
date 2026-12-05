<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - CampusMart</title>

    <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/profile.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon"><img src="../../images/image.png" alt=""></div>
            <h1>CampusMart</h1>
        </div>
        <nav class="sidebar-menu" aria-label="Main navigation">
            <button class="nav-link" data-page="Dashboard" type="button">
                <img src="../../images/dashboard.png" alt="" class="nav-custom-icon">
                <span>Dashboard</span>
            </button>
            <button class="nav-link" data-page="Categories" type="button">
                <i class="fa-solid fa-list"></i>
                <span>Categories</span>
            </button>
            <button class="nav-link" data-page="Active Sells/Selling" type="button">
                <img src="../../images/active-sells-icon.png" alt="" class="nav-custom-icon">
                <span>Active Sells/Selling</span>
            </button>
            <button class="nav-link" data-page="Favorites/Saved" type="button">
                <i class="fa-regular fa-heart"></i>
                <span>Favorites/Saved</span>
            </button>
            <button class="nav-link" data-page="Messages" type="button">
                <i class="fa-regular fa-message"></i>
                <span>Messages</span>
            </button>
            <a class="nav-link" data-page="Trade Offers" href="trade-offers.php">
                <i class="fa-solid fa-handshake"></i>
                <span>Trade Offers</span>
            </a>
        <a class="nav-link" href="settings.php"><i class="fa-solid fa-gear" aria-hidden="true"></i><span>Settings</span></a></nav>
        <button class="logout-button" id="logoutBtn" type="button">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span>Log out</span>
        </button>
    </aside>

    <main class="main-content">
        <header class="topbar profile-topbar">
            <h2>MY PROFILE</h2>
            <div class="topbar-actions">
                <button class="icon-button" id="notificationBtn" type="button" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <span class="notification-dot"></span>
                </button>
                <button class="profile-button" type="button" aria-label="Current profile">
                    <i class="fa-solid fa-user"></i>
                </button>
            </div>
        </header>

        <div class="profile-content">
            <div class="page-message" id="pageMessage" role="status" hidden></div>
            <section class="profile-card" aria-labelledby="profileHeading">
                <div class="profile-intro">
                    <div class="profile-avatar" id="profileAvatar">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h2 id="profileHeading">Your CampusMart profile</h2>
                        <p id="profileHandle">Your details help other students recognize you.</p>
                    </div>
                </div>

                <form id="profileForm">
                    <div class="profile-photo-control">
                        <label class="profile-photo-button" for="profilePhoto">
                            <i class="fa-solid fa-camera" aria-hidden="true"></i>
                            Change profile photo
                        </label>
                        <button class="profile-remove-photo" id="removePhotoButton" type="button">
                            Remove photo
                        </button>
                        <input id="profilePhoto" type="file" accept="image/*">
                        <small>Images are resized before saving to this CampusMart server.</small>
                    </div>

                    <div class="profile-fields">
                        <div class="profile-field">
                            <label for="profileUsername">Username</label>
                            <input id="profileUsername" name="username" type="text"
                                   minlength="3" maxlength="24"
                                   pattern="[A-Za-z0-9_]{3,24}"
                                   title="Use 3 to 24 letters, numbers, or underscores."
                                   autocomplete="username" required>
                        </div>
                        <div class="profile-field">
                            <label for="profileEmail">Email</label>
                            <input id="profileEmail" name="email" type="email"
                                   maxlength="254" autocomplete="email" required>
                        </div>
                        <div class="profile-field">
                            <label for="profileDepartment">Course or department</label>
                            <input id="profileDepartment" name="department" type="text"
                                   maxlength="60" placeholder="e.g. BSIT, CETA">
                        </div>
                        <div class="profile-field">
                            <label for="profileYear">Year level</label>
                            <select id="profileYear" name="yearLevel">
                                <option value="">Select year level</option>
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="4th Year">4th Year</option>
                                <option value="5th Year">5th Year</option>
                                <option value="Graduate Student">Graduate Student</option>
                            </select>
                        </div>
                        <div class="profile-field profile-bio-field">
                            <label for="profileBio">About me</label>
                            <textarea id="profileBio" name="bio" maxlength="240"
                                      rows="4" placeholder="Tell other students a little about yourself..."></textarea>
                            <small><span id="bioCount">0</span>/240 characters</small>
                        </div>
                    </div>

                    <div class="profile-actions">
                        <button class="profile-save-button" type="submit">
                            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                            Save profile
                        </button>
                        <button class="profile-cancel-button" id="cancelProfileButton" type="button">
                            Cancel
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</div>
<script src="../../shared/js/auth.js?v=profile-photo-2"></script>
<script src="../js/profile.js?v=profile-photo-2"></script>
<script src="../js/message-notifications.js"></script>
</body>
</html>
