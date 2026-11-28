<!doctype html>
<html lang="en">
    <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Students & Accounts - CampusMart Admin</title><link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"><link rel="stylesheet" href="../css/admin.css"><link rel="stylesheet" href="../css/students.css">
    </head>
    <body>
        <div class="admin-shell">
            <aside class="admin-sidebar"><a class="admin-brand" href="dashboard.php"><img src="../../images/image.png" alt=""><span>CampusMart</span><small>ADMIN</small></a>
                <nav class="admin-nav" aria-label="Admin navigation"><a class="admin-nav-link" href="dashboard.php"><img src="../../images/dashboard.png" alt="" class="admin-nav-icon"><span>Dashboard</span></a> <a class="admin-nav-link" href="listings.php"><i class="fa-solid fa-box-open" aria-hidden="true"></i><span>Items &amp; Listings</span><span class="nav-count" id="listingNavCount">0</span></a> <a class="admin-nav-link active" href="students.php" aria-current="page"><i class="fa-solid fa-users" aria-hidden="true"></i><span>Students &amp; Accounts</span></a> <a class="admin-nav-link" href="promos.php"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i><span>Banners &amp; Promos</span></a> <a class="admin-nav-link" href="reports.php"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span>Safety Reports</span><span class="nav-count" id="reportNavCount">0</span></a>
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
                    <div class="prototype-notice"><i class="fa-solid fa-circle-info"></i><span>Student accounts are loaded from MySQL. Account status changes are saved and enforced at login.</span>
                    </div>
                    <div class="admin-status" id="adminStatus" role="status" hidden>
                    </div>
                    <div class="view-heading">
                        <div>
                            <p class="eyebrow">COMMUNITY MANAGEMENT
                            </p>
                            <h1>Students &amp; Accounts
                            </h1>
                        </div>
                    </div>
                    <section class="admin-panel">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">STUDENT ACCOUNTS
                                </p>
                                <h2>Registered users
                                </h2>
                            </div><span class="panel-counter" id="studentsPanelCount">0 accounts</span>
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
                                <tbody id="allStudents">
                                </tbody>
                            </table>
                        </div>
                        <p class="empty-state" id="studentsEmpty" hidden>No accounts have been registered yet.
                        </p>
                    </section>
                    <dialog class="student-profile-dialog" id="studentProfileDialog" aria-labelledby="studentProfileName">
                        <div class="student-profile-heading">
                            <div class="student-profile-avatar"><i class="fa-solid fa-user" aria-hidden="true"></i>
                            </div>
                            <div>
                                <p class="eyebrow">STUDENT PROFILE
                                </p>
                                <h2 id="studentProfileName">
                                </h2><span id="studentProfileHandle"></span>
                            </div><button class="small-button reject" id="closeStudentProfile" type="button" aria-label="Close profile"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <dl class="student-profile-fields">
                            <div>
                                <dt>Email
                                </dt>
                                <dd id="studentProfileEmail">
                                </dd>
                            </div>
                            <div>
                                <dt>Course or department
                                </dt>
                                <dd id="studentProfileCourse">
                                </dd>
                            </div>
                            <div>
                                <dt>Year level
                                </dt>
                                <dd id="studentProfileYear">
                                </dd>
                            </div>
                            <div>
                                <dt>Account status
                                </dt>
                                <dd id="studentProfileStatus">
                                </dd>
                            </div>
                            <div class="student-profile-bio">
                                <dt>About
                                </dt>
                                <dd id="studentProfileBio">
                                </dd>
                            </div>
                        </dl>
                    </dialog>
                    <footer class="admin-footer">CampusMart Admin <span>Student accounts from MySQL</span>
                    </footer>
                </div>
            </main>
        </div><script src="../js/students.js"></script><script src="../js/profile-header.js"></script>
    </body>
</html>
