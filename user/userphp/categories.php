<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusMart - Categories</title>

    <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&family=Konkhmer+Sleokchher&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/categories.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <img src="../../images/image.png" alt="">
            </div>
            <h1>CampusMart</h1>
        </div>

        <nav class="sidebar-menu" aria-label="Main navigation">
            <button class="nav-link" data-page="Dashboard" type="button">
                <img src="../../images/dashboard.png" alt="" class="nav-custom-icon">
                <span>Dashboard</span>
            </button>
            <button class="nav-link active" data-page="Categories" type="button" aria-current="page">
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
        <header class="topbar">
            <label class="search-box" for="categorySearch">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="categorySearch" type="search"
                       placeholder="Search categories, departments, course tags..."
                       aria-label="Search categories and departments">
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

        <div class="categories-content">
            <div class="page-message" id="pageMessage" role="status" hidden></div>

            <header class="categories-intro">
                <h2>CATEGORIES &amp; DEPARTMENT HUBS</h2>
                <p>Browse items tailored by category or directly by your college department.</p>
            </header>

            <section class="category-section" aria-labelledby="browseCategoriesTitle">
                <h3 class="section-title" id="browseCategoriesTitle">BROWSE BY CATEGORY</h3>
                <div class="category-hub-grid" id="categoryHubGrid">
                    <button class="category-hub-card" type="button" data-category="Books"
                            data-search="textbooks gen ed books major textbooks lab manuals books">
                        <span class="hub-card-heading"><i class="fa-solid fa-book"></i><strong>Textbooks</strong></span>
                        <span class="hub-count">1 Active Item</span>
                        <span class="hub-details">• Gen Ed Books<br>• Major Textbooks<br>• Lab Manuals</span>
                    </button>
                    <button class="category-hub-card" type="button" data-category="Uniforms"
                            data-search="pe uniforms college pe shirts department shirts lab gowns">
                        <span class="hub-card-heading"><i class="fa-solid fa-shirt"></i><strong>PE &amp; Uniforms</strong></span>
                        <span class="hub-count">1 Active Item</span>
                        <span class="hub-details">• College PE Shirts<br>• Department Shirts<br>• Lab Gowns</span>
                    </button>
                    <button class="category-hub-card" type="button" data-category="Gadgets"
                            data-search="electronics calculators scientific calculator gadgets">
                        <span class="hub-card-heading"><i class="fa-solid fa-calculator"></i><strong>Calculators</strong></span>
                        <span class="hub-count">1 Active Item</span>
                        <span class="hub-details">• Scientific Calculators<br>• Course Essentials<br>• Accessories</span>
                    </button>
                    <button class="category-hub-card" type="button" data-category="Gadgets"
                            data-search="electronics laptops tablets gadgets accessories">
                        <span class="hub-card-heading"><i class="fa-solid fa-laptop"></i><strong>Laptops &amp; Tablets</strong></span>
                        <span class="hub-count">1 Active Item</span>
                        <span class="hub-details">• Laptops &amp; Tablets<br>• Chargers<br>• Accessories</span>
                    </button>
                    <button class="category-hub-card" type="button" data-category="Lab Kits"
                            data-search="lab kits laboratory science equipment">
                        <span class="hub-card-heading"><i class="fa-solid fa-flask"></i><strong>Lab Kits</strong></span>
                        <span class="hub-count">0 Active Items</span>
                        <span class="hub-details">• Laboratory Sets<br>• Safety Equipment<br>• Science Tools</span>
                    </button>
                    <button class="category-hub-card" type="button" data-category="Stationery"
                            data-search="stationery drafting supplies rulers notebooks">
                        <span class="hub-card-heading"><i class="fa-solid fa-ruler-combined"></i><strong>Stationery</strong></span>
                        <span class="hub-count">1 Active Item</span>
                        <span class="hub-details">• Drafting Supplies<br>• Notebooks<br>• Writing Tools</span>
                    </button>
                    <button class="category-hub-card" type="button" data-category="Uniforms"
                            data-search="medical uniforms nursing scrubs ca hs">
                        <span class="hub-card-heading"><i class="fa-solid fa-user-nurse"></i><strong>Medical Uniforms</strong></span>
                        <span class="hub-count">1 Active Item</span>
                        <span class="hub-details">• Nursing Scrubs<br>• Lab Gowns<br>• Clinical Wear</span>
                    </button>
                    <button class="category-hub-card" type="button" data-category="Others"
                            data-search="other supplies bags accessories school essentials">
                        <span class="hub-card-heading"><i class="fa-solid fa-ellipsis"></i><strong>Other Supplies</strong></span>
                        <span class="hub-count">0 Active Items</span>
                        <span class="hub-details">• Bags<br>• School Essentials<br>• Accessories</span>
                    </button>
                </div>
            </section>

            <p class="category-no-results" id="categoryNoResults" hidden>
                No matching categories or departments. Try a different search.
            </p>

            <section class="department-section" aria-labelledby="departmentHubsTitle">
                <h3 class="section-title" id="departmentHubsTitle">BROWSE BY COLLEGE / DEPARTMENT HUB</h3>
                <div class="department-hub-list" id="departmentHubList">
                    <button class="department-hub-card" type="button" data-department="CETA"
                            data-search="college engineering technology architecture ceta calculators programming books laptops usb hubs">
                        <span class="department-copy">
                            <strong>College of Engineering, Technology and Architecture (CETA)</strong>
                            <small>Popular: Calculators, Drafting Supplies, Tablets</small>
                        </span>
                        <span class="department-count">View 4 items <i class="fa-solid fa-arrow-right"></i></span>
                    </button>
                    <button class="department-hub-card" type="button" data-department="CAS"
                            data-search="college arts sciences cas chemistry textbooks">
                        <span class="department-copy">
                            <strong>College of Arts and Sciences (CAS)</strong>
                            <small>Popular: Chemistry Textbooks, General Education Books</small>
                        </span>
                        <span class="department-count">View 1 item <i class="fa-solid fa-arrow-right"></i></span>
                    </button>
                    <button class="department-hub-card" type="button" data-department="CAHS"
                            data-search="college allied health sciences cahs nursing scrubs medical uniforms">
                        <span class="department-copy">
                            <strong>College of Allied Health Sciences (CAHS)</strong>
                            <small>Popular: Nursing Scrubs, Medical Uniforms</small>
                        </span>
                        <span class="department-count">View 1 item <i class="fa-solid fa-arrow-right"></i></span>
                    </button>
                    <button class="department-hub-card" type="button" data-department="All"
                            data-search="all colleges departments campus-wide listings">
                        <span class="department-copy">
                            <strong>All Campus Departments</strong>
                            <small>Browse every item currently listed across campus</small>
                        </span>
                        <span class="department-count">View 6 items <i class="fa-solid fa-arrow-right"></i></span>
                    </button>
                </div>
            </section>
        </div>
    </main>
</div>

<script src="../../shared/js/auth.js?v=profile-photo-2"></script>
<script src="../js/categories.js"></script>
<script src="../js/message-notifications.js"></script>
</body>
</html>