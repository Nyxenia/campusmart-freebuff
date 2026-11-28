<!doctype html>
<html lang="en">
    <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dashboard - CampusMart Admin</title><link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"><link rel="stylesheet" href="../css/admin.css"><link rel="stylesheet" href="../css/dashboard.css">
    </head>
    <body>
        <div class="admin-shell">
            <aside class="admin-sidebar"><a class="admin-brand" href="dashboard.php"><img src="../../images/image.png" alt=""><span>CampusMart</span><small>ADMIN</small></a>
                <nav class="admin-nav" aria-label="Admin navigation"><a class="admin-nav-link active" href="dashboard.php" aria-current="page"><img src="../../images/dashboard.png" alt="" class="admin-nav-icon"><span>Dashboard</span></a> <a class="admin-nav-link" href="listings.php"><i class="fa-solid fa-box-open" aria-hidden="true"></i><span>Items &amp; Listings</span><span class="nav-count" id="listingNavCount">0</span></a> <a class="admin-nav-link" href="students.php"><i class="fa-solid fa-users" aria-hidden="true"></i><span>Students &amp; Accounts</span></a> <a class="admin-nav-link" href="promos.php"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i><span>Banners &amp; Promos</span></a> <a class="admin-nav-link" href="reports.php"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span>Safety Reports</span><span class="nav-count" id="reportNavCount">0</span></a>
                 <a class="admin-nav-link" href="settings.php"><i class="fa-solid fa-gear" aria-hidden="true"></i><span>Settings</span></a></nav><a class="admin-back-link" href="../../user/userphp/dashboard.php"><i class="fa-solid fa-arrow-left"></i><span>Back to CampusMart</span></a>
            </aside>
            <main class="admin-main">
                <header class="admin-topbar">
                    <label class="admin-search"><i class="fa-solid fa-magnifying-glass"></i><input id="adminSearch" type="search" placeholder="Search..." aria-label="Search current admin section">
                    </label>
                    <div class="admin-top-actions"><button class="admin-icon-button" id="adminNotifications" type="button" aria-label="Notifications"><i class="fa-regular fa-bell"></i></button><a class="admin-profile-link" href="profile.php" aria-label="Open admin profile"><span class="admin-avatar"><i class="fa-solid fa-user"></i></span><span class="admin-name">Admin</span></a>
                    </div>
                </header>
                <div class="admin-content">
                    <div class="prototype-notice"><i class="fa-solid fa-circle-info"></i><span>Dashboard counts and recent activity are loaded from MySQL.</span>
                    </div>
                    <div class="admin-status" id="adminStatus" role="status" hidden>
                    </div>
                    <div class="view-heading">
                        <div>
                            <p class="eyebrow">CAMPUSMART CONTROL CENTER
                            </p>
                            <h1>What needs your attention today?
                            </h1>
                        </div><span class="today-label" id="todayLabel"></span>
                    </div>
                    <div class="stat-grid">
                        <article class="stat-card"><span class="stat-icon users"><i class="fa-solid fa-users"></i></span>
                            <div><small>Total Users</small><strong id="totalUsers">0</strong><span class="stat-foot">Registered students</span>
                            </div>
                        </article>
                        <article class="stat-card"><span class="stat-icon items"><i class="fa-solid fa-box"></i></span>
                            <div><small>Active Items</small><strong id="activeItems">0</strong><span class="stat-foot">Currently listed</span>
                            </div>
                        </article>
                        <article class="stat-card"><span class="stat-icon pending"><i class="fa-solid fa-clipboard-check"></i></span>
                            <div><small>Pending Approvals</small><strong id="pendingApprovals">0</strong><span class="stat-foot">Need your review</span>
                            </div>
                        </article>
                        <article class="stat-card"><span class="stat-icon flagged"><i class="fa-solid fa-flag"></i></span>
                            <div><small>Flagged Reports</small><strong id="flaggedReports">0</strong><span class="stat-foot">Awaiting a decision</span>
                            </div>
                        </article>
                    </div>
                    <section class="admin-panel">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">REVIEW QUEUE
                                </p>
                                <h2>Listings approval queue
                                </h2>
                            </div><a class="text-action" href="listings.php">View all <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Item details
                                        </th>
                                        <th>Seller
                                        </th>
                                        <th>Price
                                        </th>
                                        <th>Status
                                        </th>
                                        <th>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="overviewListings">
                                </tbody>
                            </table>
                        </div>
                    </section>
                    <section class="admin-panel">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">STUDENT ACCOUNTS
                                </p>
                                <h2>Recent accounts
                                </h2>
                            </div><a class="text-action" href="students.php">View all <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Student
                                        </th>
                                        <th>Email
                                        </th>
                                        <th>Course
                                        </th>
                                        <th>Status
                                        </th>
                                        <th>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="overviewStudents">
                                </tbody>
                            </table>
                        </div>
                    </section>
                    <footer class="admin-footer">CampusMart Admin <span>Dashboard data from MySQL</span></footer>
                </div>
            </main>
        </div><script src="../js/dashboard.js"></script><script src="../js/profile-header.js"></script>
    </body>
</html>
