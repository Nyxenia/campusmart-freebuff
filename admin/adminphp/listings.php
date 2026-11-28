<!doctype html>
<html lang="en">
    <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Items & Listings - CampusMart Admin</title><link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"><link rel="stylesheet" href="../css/admin.css"><link rel="stylesheet" href="../css/listings.css">
    </head>
    <body>
        <div class="admin-shell">
            <aside class="admin-sidebar"><a class="admin-brand" href="dashboard.php"><img src="../../images/image.png" alt=""><span>CampusMart</span><small>ADMIN</small></a>
                <nav class="admin-nav" aria-label="Admin navigation"><a class="admin-nav-link" href="dashboard.php"><img src="../../images/dashboard.png" alt="" class="admin-nav-icon"><span>Dashboard</span></a> <a class="admin-nav-link active" href="listings.php" aria-current="page"><i class="fa-solid fa-box-open" aria-hidden="true"></i><span>Items &amp; Listings</span><span class="nav-count" id="listingNavCount">0</span></a> <a class="admin-nav-link" href="students.php"><i class="fa-solid fa-users" aria-hidden="true"></i><span>Students &amp; Accounts</span></a> <a class="admin-nav-link" href="promos.php"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i><span>Banners &amp; Promos</span></a> <a class="admin-nav-link" href="reports.php"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span>Safety Reports</span><span class="nav-count" id="reportNavCount">0</span></a>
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
                    <div class="prototype-notice"><i class="fa-solid fa-circle-info"></i><span>Listings are loaded from MySQL. Pending listings can be approved or rejected.</span>
                    </div>
                    <div class="admin-status" id="adminStatus" role="status" hidden>
                    </div>
                    <div class="view-heading">
                        <div>
                            <p class="eyebrow">MARKETPLACE MODERATION
                            </p>
                            <h1>Items &amp; Listings
                            </h1>
                        </div>
                    </div>
                    <section class="admin-panel">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">LISTINGS
                                </p>
                                <h2>Marketplace listings
                                </h2>
                            </div><span class="panel-counter" id="listingsPanelCount">0 listings</span>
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
                                        <th>Submitted
                                        </th>
                                        <th>Status
                                        </th>
                                        <th>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="allListings">
                                </tbody>
                            </table>
                        </div>
                        <p class="empty-state" id="listingsEmpty" hidden>There are no marketplace listings yet.
                        </p>
                    </section>
                    <footer class="admin-footer">CampusMart Admin <span>Marketplace listings from MySQL</span>
                    </footer>
                </div>
            </main>
        </div><script src="../js/listings.js"></script><script src="../js/profile-header.js"></script>
    </body>
</html>
