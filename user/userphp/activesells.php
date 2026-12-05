<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active Sells/Sellings - CampusMart</title>

    <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/activesells.css">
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
            <button class="nav-link active" data-page="Active Sells/Selling"
                    type="button" aria-current="page">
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
        <header class="topbar selling-topbar">
            <div class="selling-page-title">ACTIVE SELLS/SELLINGS</div>
            <div class="topbar-actions">
                <button class="add-item-button" id="openAddItem" type="button">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    Add New Item
                </button>
                <button class="icon-button" id="notificationBtn" type="button"
                        aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <span class="notification-dot"></span>
                </button>
                <button class="profile-button" id="profileBtn" type="button"
                        aria-label="User profile">
                    <i class="fa-solid fa-user"></i>
                </button>
            </div>
        </header>

        <div class="selling-content" id="listingView">
            <div class="page-message" id="pageMessage" role="status" hidden></div>

            <nav class="listing-tabs" aria-label="Listing sections">
                <span>Tabs:</span>
                <a href="#activeListings">[ Active Listings (<span id="activeCount">0</span>) ]</a>
                <a href="#soldItems">[ Sold Items (<span id="soldCount">0</span>) ]</a>
                <a href="#drafts">[ Drafts (<span id="draftCount">0</span>) ]</a>
            </nav>

            <section class="listing-section" id="activeListings"
                     aria-labelledby="activeHeading">
                <h2 id="activeHeading">ACTIVE SELLS</h2>
                <div class="listing-card-list" id="activeListingCards"></div>
                <p class="empty-listings" id="activeEmpty" hidden>
                    You don't have any active listings yet. Add an item to get started.
                </p>
            </section>

            <section class="listing-section" id="soldItems"
                     aria-labelledby="soldHeading">
                <h2 id="soldHeading">SOLD HISTORY</h2>
                <div class="listing-card-list" id="soldListingCards"></div>
                <p class="empty-listings" id="soldEmpty" hidden>
                    Sold listings will appear here.
                </p>
            </section>

            <section class="listing-section drafts-section" id="drafts"
                     aria-labelledby="draftHeading">
                <h2 id="draftHeading">DRAFTS</h2>
                <div class="listing-card-list" id="draftListingCards"></div>
                <p class="empty-listings" id="draftEmpty" hidden>
                    You don't have any saved drafts.
                </p>
            </section>
        </div>

        <dialog class="add-item-view" id="addItemView"
                aria-labelledby="addItemDialogTitle">
            <header class="form-topbar">
                <button class="form-back-button" id="backToListings" type="button"
                        aria-label="Close add item form">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <h2 id="addItemDialogTitle">List an Item</h2>
                <div class="topbar-actions">
                    <button class="icon-button" id="formNotificationBtn" type="button"
                            aria-label="Notifications">
                        <i class="fa-regular fa-bell"></i>
                    </button>
                    <button class="profile-button" id="formProfileBtn" type="button"
                            aria-label="User profile">
                        <i class="fa-solid fa-user"></i>
                    </button>
                </div>
            </header>

            <div class="item-form-content">
                <div class="page-message" id="formMessage" role="status" hidden></div>
                <p class="form-intro">List your new or pre-loved school essentials for trade or sale within the UV community.</p>

                <form id="listingForm">
                    <section class="form-section">
                        <h2>1. UPLOAD ITEM PHOTOS <span>(Max 3 photos)</span></h2>
                        <div class="photo-upload-row">
                            <input id="photoInput" type="file" accept="image/*"
                                   hidden>
                            <div class="photo-preview-grid" id="photoPreview"
                                 aria-label="Item photo previews"></div>
                            <p class="upload-hint">Drag &amp; drop or browse</p>
                        </div>
                        <p class="photo-count" id="photoCount">Choose up to 3 item photos.</p>
                    </section>

                    <section class="form-section">
                        <h2>2. ITEM DETAILS</h2>
                        <label class="field-label" for="itemTitle">Item Title</label>
                        <input class="form-control title-control" id="itemTitle"
                               name="title" type="text" maxlength="80" required
                               placeholder="e.g. Casio FX-991EX Calculator / UV PE Polo Shirt Size L">

                        <div class="field-grid">
                            <div>
                                <label class="field-label" for="itemCategory">Category</label>
                                <select class="form-control" id="itemCategory" name="category" required>
                                    <option value="">Select category</option>
                                </select>
                            </div>
                            <div>
                                <label class="field-label" for="itemTag">Course Code Tag (Optional)</label>
                                <input class="form-control" id="itemTag" name="tag"
                                       type="text" maxlength="40"
                                       placeholder="e.g. IT101 / MATH101">
                            </div>
                        </div>
                    </section>

                    <section class="form-section condition-section">
                        <h2>3. CONDITION &amp; PRICING</h2>
                        <fieldset class="condition-fieldset">
                            <legend>Condition</legend>
                            <div class="radio-options">
                                <label><input type="radio" name="condition" value="Brand New (Unused)" required> Brand New (Unused)</label>
                                <label><input type="radio" name="condition" value="Used - Like New"> Used - Like New</label>
                                <label><input type="radio" name="condition" value="Used - Good (Light wear)"> Used - Good (Light wear)</label>
                                <label><input type="radio" name="condition" value="Used - Fair (Noticeable wear)"> Used - Fair (Noticeable wear)</label>
                            </div>
                        </fieldset>

                        <div class="price-grid">
                            <div>
                                <label class="field-label" for="itemPrice">Item Price (₱)</label>
                                <input class="form-control price-control" id="itemPrice"
                                       name="price" type="text" inputmode="decimal"
                                       pattern="[0-9]+(?:\.[0-9]{1,2})?"
                                       title="Enter numbers only, with up to two decimal places."
                                       autocomplete="off" spellcheck="false"
                                       required placeholder="₱0.00">
                            </div>
                            <fieldset class="price-fieldset">
                                <legend>Price Flexibility</legend>
                                <div class="radio-options">
                                    <label><input type="radio" name="priceType" value="Fixed Price" required> Fixed Price</label>
                                    <label><input type="radio" name="priceType" value="Open to Offers / Counter-Offer"> Open to Offers / Counter-Offer</label>
                                </div>
                            </fieldset>
                        </div>
                    </section>

                    <div class="form-actions">
                        <button class="secondary-form-button" id="saveDraftButton"
                                type="button">Save as Draft</button>
                        <button class="add-item-button form-submit-button" type="submit">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            <span id="submitButtonText">Add New Item</span>
                        </button>
                    </div>
                </form>
            </div>
        </dialog>
    </main>
</div>

<script src="../../shared/js/auth.js?v=product-gallery-1"></script>
<script src="../js/activesells.js?v=product-gallery-1"></script>
<script src="../js/message-notifications.js"></script>
</body>
</html>
