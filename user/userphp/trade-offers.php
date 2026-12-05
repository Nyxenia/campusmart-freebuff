<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trade Offers - CampusMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&family=Konkhmer+Sleokchher&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/trade-offers.css">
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
            <a class="nav-link" data-page="Dashboard" href="dashboard.php">
                <img src="../../images/dashboard.png" alt="" class="nav-custom-icon">
                <span>Dashboard</span>
            </a>
            <a class="nav-link" data-page="Categories" href="categories.php">
                <i class="fa-solid fa-list"></i><span>Categories</span>
            </a>
            <a class="nav-link" data-page="Active Sells/Selling" href="activesells.php">
                <img src="../../images/active-sells-icon.png" alt="" class="nav-custom-icon">
                <span>Active Sells/Selling</span>
            </a>
            <a class="nav-link" data-page="Favorites/Saved" href="favorites.php">
                <i class="fa-regular fa-heart"></i><span>Favorites/Saved</span>
            </a>
            <a class="nav-link" data-page="Messages" href="messages.php">
                <i class="fa-regular fa-message"></i><span>Messages</span>
            </a>
            <a class="nav-link active" data-page="Trade Offers"
               href="trade-offers.php" aria-current="page">
                <i class="fa-solid fa-handshake"></i><span>Trade Offers</span>
            </a>
        <a class="nav-link" href="settings.php"><i class="fa-solid fa-gear" aria-hidden="true"></i><span>Settings</span></a></nav>
        <button class="logout-button" id="logoutBtn" type="button">
            <i class="fa-solid fa-arrow-right-from-bracket"></i><span>Log out</span>
        </button>
    </aside>

    <main class="main-content">
        <header class="topbar trade-topbar">
            <div>
                <h2>TRADE OFFERS</h2>
                <p>Review offers, agree on a meetup, and confirm completed exchanges.</p>
            </div>
            <div class="topbar-actions">
                <button class="icon-button" id="notificationBtn" type="button"
                        aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i><span class="notification-dot"></span>
                </button>
                <button class="profile-button" id="profileBtn" type="button"
                        aria-label="User profile">
                    <i class="fa-solid fa-user"></i>
                </button>
            </div>
        </header>

        <section class="trade-content">
            <div class="page-message" id="pageMessage" role="status" hidden></div>
            <nav class="trade-tabs" aria-label="Filter trade offers">
                <button class="trade-tab active" type="button" data-filter="received">Received Offers</button>
                <button class="trade-tab" type="button" data-filter="sent">Sent Offers</button>
                <button class="trade-tab" type="button" data-filter="accepted">Accepted Offers</button>
                <button class="trade-tab" type="button" data-filter="completed">Completed Trades</button>
            </nav>
            <div class="trade-offer-list" id="tradeOfferList" aria-live="polite"></div>
            <div class="trade-empty" id="tradeOfferEmpty" hidden>
                <i class="fa-regular fa-handshake" aria-hidden="true"></i>
                <h3>No offers here yet</h3>
                <p>Offers you send or receive will appear in this section.</p>
                <a class="seller-action" href="dashboard.php">Browse listings</a>
            </div>
            <p class="trade-storage-note">
                Offers are currently stored in this browser and are visible to
                accounts using this same browser. No remote notification is sent.
            </p>
        </section>
    </main>
</div>
<script src="../../shared/js/auth.js?v=profile-photo-2"></script>
<script src="../js/trade-offers.js"></script>
<script src="../js/message-notifications.js"></script>
</body>
</html>
