<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorites/Saved - CampusMart</title>

    <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/favorites.css">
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
            <button class="nav-link active" data-page="Favorites/Saved" type="button" aria-current="page">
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
        <header class="topbar favorites-topbar">
            <label class="search-box" for="favoriteSearch">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="favoriteSearch" type="search"
                       placeholder="Search textbooks, uniforms, gadgets, course codes..."
                       aria-label="Search saved items">
            </label>
            <div class="topbar-actions">
                <button class="icon-button" id="notificationBtn" type="button" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <span class="notification-dot"></span>
                </button>
                <button class="profile-button" id="profileBtn" type="button" aria-label="User profile">
                    <i class="fa-solid fa-user"></i>
                </button>
            </div>
        </header>

        <div class="favorites-content">
            <div class="page-message" id="pageMessage" role="status" hidden></div>
            <header class="favorites-heading">
                <h2>MY FAVORITES/SAVED</h2>
                <p>
                    Total Estimated Value: <strong id="favoriteTotal">₱0.00</strong>
                    <span aria-hidden="true">|</span>
                    Potential Savings: <strong id="potentialSavings">₱0.00</strong>
                    <span>~35% vs Store Prices</span>
                </p>
            </header>
            <div class="favorites-list" id="favoritesList"></div>
            <div class="favorites-empty" id="favoritesEmpty" hidden>
                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                <h3>No saved items yet</h3>
                <p>Save something from the Dashboard and it will appear here.</p>
                <a class="favorite-primary-action" href="dashboard.php">Browse items</a>
            </div>
            <p class="favorites-no-results" id="favoritesNoResults" hidden>
                No saved items match your search.
            </p>
        </div>
    </main>
</div>
<script src="../../shared/js/auth.js?v=profile-photo-2"></script>
<script src="../js/product-catalog.js"></script>
<script src="../js/favorites.js"></script>
<script src="../js/message-notifications.js"></script>
</body>
</html>
