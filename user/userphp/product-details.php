<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - CampusMart</title>

    <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&family=Konkhmer+Sleokchher&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/product-details.css?v=product-gallery-1">
    <link rel="stylesheet" href="../css/product-cart.css?v=cart-toast-1">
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
            <button class="nav-link active" data-page="Dashboard" type="button" aria-current="page">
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
        <header class="topbar details-topbar">
            <a class="details-back" href="dashboard.php" aria-label="Back to dashboard">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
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

        <div class="product-details-content">
            <div class="page-message" id="pageMessage" role="status" hidden></div>

            <section class="product-detail-page" id="productDetail" hidden>
                <div class="product-detail-main">
                    <div class="detail-gallery">
                        <div class="detail-image-frame">
                            <img id="detailImage" src="" alt="">
                        </div>
                        <div class="detail-image-thumbnails" id="detailImageThumbnails" hidden></div>
                    </div>

                    <div class="product-summary">
                        <h2 id="detailName"></h2>
                        <p id="detailCategory"></p>
                        <p id="detailCondition"></p>
                        <p class="detail-price-line">
                            <span>PRICE:</span>
                            <strong id="detailPrice"></strong>
                            <small id="detailPriceNote"></small>
                        </p>
                        <div class="detail-description">
                            <h3>ITEM DESCRIPTION</h3>
                            <ul id="detailDescription"></ul>
                        </div>
                    </div>
                </div>

                <section class="seller-information" aria-labelledby="sellerHeading">
                    <h3 id="sellerHeading">SELLER INFORMATION</h3>
                    <p class="seller-handle">
                        <i class="fa-solid fa-user"></i>
                        <span id="sellerName"></span>
                    </p>
                    <p class="seller-rating">
                        <span class="rating-stars" aria-label="5 out of 5 stars">★★★★★</span>
                        <span><strong id="sellerRating"></strong> Rating</span>
                        <span>(<strong id="sellerTrades"></strong> successful trades)</span>
                    </p>
                    <div class="seller-actions">
                        <button class="seller-action" id="chatSellerBtn" type="button">
                            <i class="fa-solid fa-message"></i>
                            Chat Seller
                        </button>
                        <button class="seller-action" id="makeOfferBtn" type="button">
                            <i class="fa-solid fa-handshake"></i>
                            Make an Offer
                        </button>

                        <button class="seller-action" id="addToCartBtn"
                                type="button" data-cart-add="">
                            <i class="fa-solid fa-cart-plus" aria-hidden="true"></i>
                            Add to Cart
                        </button>
                        <button class="seller-action" id="reportListingBtn" type="button">
                            <i class="fa-solid fa-flag" aria-hidden="true"></i>
                            Report Listing
                        </button>
                        <button class="seller-action" id="rateSellerBtn" type="button">
                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                            Rate Seller
                        </button>
                    </div>
                </section>
            </section>

            <dialog class="seller-rating-dialog" id="sellerRatingDialog" aria-labelledby="sellerRatingHeading">
                <header class="details-modal-header">
                    <h2 id="sellerRatingHeading">Rate <span id="ratingSellerName"></span></h2>
                    <button class="details-modal-close" id="closeSellerRating" type="button" aria-label="Close rating form">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </header>
                <form class="trade-offer-form" id="sellerRatingForm">
                    <p class="seller-rating-hint">How was your experience with this seller?</p>
                    <div class="star-rating" id="starRating" role="radiogroup" aria-label="Select a rating">
                        <button type="button" class="star-btn" data-rating="1" aria-label="1 star">★</button>
                        <button type="button" class="star-btn" data-rating="2" aria-label="2 stars">★</button>
                        <button type="button" class="star-btn" data-rating="3" aria-label="3 stars">★</button>
                        <button type="button" class="star-btn" data-rating="4" aria-label="4 stars">★</button>
                        <button type="button" class="star-btn" data-rating="5" aria-label="5 stars">★</button>
                    </div>
                    <input type="hidden" id="selectedRating" name="rating" value="">
                    <label for="sellerReviewComment">Review (optional)</label>
                    <textarea id="sellerReviewComment" name="comment" rows="3" maxlength="500" placeholder="Tell other students about this seller..."></textarea>
                    <p class="page-message seller-rating-error" id="sellerRatingError" role="alert" hidden></p>
                    <div class="trade-offer-form-actions">
                        <button class="seller-action" id="submitSellerRating" type="submit">Submit Rating</button>
                        <button class="trade-offer-cancel" id="cancelSellerRating" type="button">Cancel</button>
                    </div>
                    <p class="seller-rating-hint" id="existingRatingHint" hidden>You have already rated this seller.</p>
                </form>
            </dialog>

            <section class="product-not-found" id="productNotFound" hidden>
                <h2>Product not found</h2>
                <p>That listing may have been removed or the link is invalid.</p>
                <a class="seller-action" href="dashboard.php">Back to dashboard</a>
            </section>
        </div>
    </main>
</div>

<dialog class="trade-offer-dialog" id="tradeOfferDialog"
        aria-labelledby="tradeOfferHeading">
    <header class="details-modal-header">
        <h2 id="tradeOfferHeading">Make an Offer</h2>
        <button class="details-modal-close" id="closeTradeOffer"
                type="button" aria-label="Close offer form">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </header>
    <form class="trade-offer-form" id="tradeOfferForm">
        <p class="trade-offer-product" id="tradeOfferProduct"></p>
        <label for="tradeOfferType">Offer type</label>
        <select id="tradeOfferType" name="offerType" required>
            <option value="price">Price Offer</option>
            <option value="trade">Trade / Swap</option>
        </select>
        <div id="priceOfferFields">
            <label for="offeredPrice">Your price offer (PHP)</label>
            <input id="offeredPrice" name="offeredPrice" type="number"
                   min="0.01" step="0.01" inputmode="decimal"
                   placeholder="Enter your offer">
        </div>
        <div id="tradeOfferFields" hidden>
            <label for="offeredListing">Select an item to offer</label>
            <select id="offeredListing" name="offeredListing">
                <option value="">Choose one of your active listings</option>
            </select>
            <p class="trade-offer-hint" id="listingHint">
                Choose from your own active listings.
            </p>
        </div>
        <label for="offerMessage">Message to seller</label>
        <textarea id="offerMessage" name="message" rows="4" maxlength="500"
                  placeholder="Add a note for the seller"></textarea>
        <p class="page-message trade-offer-error" id="tradeOfferError"
           role="alert" hidden></p>
        <div class="trade-offer-form-actions">
            <button class="seller-action" type="submit">Submit Offer</button>
            <button class="trade-offer-cancel" id="cancelTradeOffer"
                    type="button">Cancel</button>
        </div>
        <p class="trade-offer-hint">
            Your offer will be saved to this browser. The seller can review it
            from Trade Offers.
        </p>
    </form>
</dialog>

<dialog class="trade-offer-dialog safety-report-dialog" id="safetyReportDialog" aria-labelledby="safetyReportHeading">
    <header class="details-modal-header">
        <h2 id="safetyReportHeading">Report this listing</h2>
        <button class="details-modal-close" id="closeSafetyReport" type="button" aria-label="Close report form">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </header>
    <form class="trade-offer-form" id="safetyReportForm">
        <p class="trade-offer-product" id="safetyReportProduct"></p>
        <label for="safetyReportReason">Reason</label>
        <select id="safetyReportReason" name="reason" required>
            <option value="">Choose a reason</option>
            <option>Misleading information</option>
            <option>Prohibited item</option>
            <option>Suspected scam</option>
            <option>Harassment or safety concern</option>
            <option>Other</option>
        </select>
        <label for="safetyReportDetails">Details</label>
        <textarea id="safetyReportDetails" name="details" rows="4" maxlength="1000" required placeholder="Tell us why this listing should be reviewed"></textarea>
        <p class="page-message trade-offer-error" id="safetyReportError" role="alert" hidden></p>
        <div class="trade-offer-form-actions">
            <button class="seller-action" id="submitSafetyReport" type="submit">Submit report</button>
            <button class="trade-offer-cancel" id="cancelSafetyReport" type="button">Cancel</button>
        </div>
    </form>
</dialog>

<script src="../../shared/js/auth.js?v=product-gallery-1"></script>
<script src="../js/product-catalog.js?v=product-gallery-1"></script>
<script src="../js/product-cart.js?v=cart-toast-2"></script>
<script src="../js/seller-ratings.js?v=rating-ui-1"></script>
<script src="../js/seller-rating-ui.js?v=rating-ui-1"></script>
<script src="../js/product-details.js?v=product-gallery-1"></script>
<script src="../js/safety-report.js?v=report-listing-1"></script>
<script src="../js/trade-offers.js"></script>
<script src="../js/message-notifications.js"></script>
</body>
</html>
