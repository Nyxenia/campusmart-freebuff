<!doctype html>
<html lang="en">
    <head><meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1"> <title>Banners &amp; Promos - CampusMart Admin</title> <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> <link rel="stylesheet" href="../css/admin.css"> <link rel="stylesheet" href="../css/promos.css">
    </head>
    <body>
        <div class="admin-shell">
            <aside class="admin-sidebar"><a class="admin-brand" href="dashboard.php"> <img src="../../images/image.png" alt=""> <span>CampusMart</span> <small>ADMIN</small> </a>
                <nav class="admin-nav" aria-label="Admin navigation"><a class="admin-nav-link" href="dashboard.php"> <img src="../../images/dashboard.png" alt="" class="admin-nav-icon"> <span>Dashboard</span> </a> <a class="admin-nav-link" href="listings.php"> <i class="fa-solid fa-box-open" aria-hidden="true"></i> <span>Items &amp; Listings</span> <span class="nav-count" id="listingNavCount">0</span> </a> <a class="admin-nav-link" href="students.php"> <i class="fa-solid fa-users" aria-hidden="true"></i> <span>Students &amp; Accounts</span> </a> <a class="admin-nav-link active" href="promos.php" aria-current="page"> <i class="fa-solid fa-bullhorn" aria-hidden="true"></i> <span>Banners &amp; Promos</span> </a> <a class="admin-nav-link" href="reports.php"> <i class="fa-solid fa-shield-halved" aria-hidden="true"></i> <span>Safety Reports</span> <span class="nav-count" id="reportNavCount">0</span> </a>
                 <a class="admin-nav-link" href="settings.php"><i class="fa-solid fa-gear" aria-hidden="true"></i><span>Settings</span></a></nav><a class="admin-back-link" href="../../user/userphp/dashboard.php"> <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> <span>Back to CampusMart</span> </a>
            </aside>
            <main class="admin-main">
                <header class="admin-topbar">
                    <label class="admin-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> <input id="adminSearch" type="search" placeholder="Search..." aria-label="Search current admin section"> 
                    </label>
                    <div class="admin-top-actions"> <button class="admin-icon-button" id="adminNotifications" type="button" aria-label="Notifications"> <i class="fa-regular fa-bell" aria-hidden="true"></i> </button> <a class="admin-profile-link" href="profile.php" aria-label="Open admin profile"> <span class="admin-avatar"><i class="fa-solid fa-user" aria-hidden="true"></i></span> <span class="admin-name">Admin</span> </a>
                    </div>
                </header>
                <div class="admin-content">
                    <div class="prototype-notice"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <span>Promotions are saved in CampusMart’s database.</span>
                    </div>
                    <div class="admin-status" id="adminStatus" role="status" hidden>
                    </div>
                    <div class="view-heading">
                        <div>
                            <p class="eyebrow">MARKETPLACE CONTENT
                            </p>
                            <h1>Banners &amp; Promos
                            </h1>
                        </div><button class="primary-button" id="addPromoButton" type="button"> <i class="fa-solid fa-plus" aria-hidden="true"></i> Add promotion
                    </button>
                    </div>
                    <section class="admin-panel">
                        <div class="panel-heading">
                            <div>
                                <p class="eyebrow">CAMPAIGNS
                                </p>
                                <h2>Promotions
                                </h2>
                            </div><span class="panel-counter" id="promosPanelCount">2 promotions</span>
                        </div>
                        <div class="promo-grid" id="promoGrid">
                        </div>
                        <p class="empty-state" id="promosEmpty" hidden>No promotions yet. Add one to get started.
                        </p>
                        <p class="empty-state" id="promosNoResults" role="status" hidden>No promotions match your search.
                        </p>
                    </section>
                    <footer class="admin-footer">
                    CampusMart Admin
                    <span>Promotions from MySQL</span>
                    </footer>
                </div>
            </main>
        </div>
        <dialog class="promo-dialog" id="promoDialog">
            <form id="promoForm" method="dialog">
                <div class="dialog-heading">
                    <div>
                        <p class="eyebrow">NEW CAMPAIGN
                        </p>
                        <h2>Create a promotion
                        </h2>
                    </div><button class="dialog-close" id="closePromoDialog" type="button" aria-label="Close dialog"> <i class="fa-solid fa-xmark" aria-hidden="true"></i> </button>
                </div>
                <label for="promoTitle">Promotion title
                </label><input id="promoTitle" name="title" type="text" maxlength="60" required placeholder="e.g. Back-to-school week">
                <label for="promoDescription">Short description
                </label><textarea id="promoDescription" name="description" rows="3" maxlength="120" required placeholder="Tell students about the promotion"></textarea>
                <div class="dialog-actions"><button class="secondary-button" id="cancelPromo" type="button">Cancel</button> <button class="primary-button" type="submit">Create promotion</button>
                </div>
            </form>
        </dialog><script src="../js/promos.js"></script> <script src="../js/profile-header.js"></script>
    </body>
</html>
