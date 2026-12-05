document.addEventListener("DOMContentLoaded", async function () {
    const detailView = document.getElementById("productDetail");
    if (!detailView || document.getElementById("productDetailsDialog")) {
        return;
    }

    if (!window.CampusMartAuth.getCurrentUser()) {
        window.location.replace("login.php");
        return;
    }

    if (window.CampusMartProductsReady) {
        await window.CampusMartProductsReady;
    }

    const params = new URLSearchParams(window.location.search);
    const productId = params.get("product");
    const products = window.CampusMartProducts;
    const product = productId &&
        Object.prototype.hasOwnProperty.call(products, productId)
        ? products[productId]
        : null;
    const notFoundView = document.getElementById("productNotFound");
    const message = document.getElementById("pageMessage");

    if (!product) {
        notFoundView.hidden = false;
        return;
    }

    detailView.hidden = false;
    document.title = product.name + " - CampusMart";
    const addToCartButton = document.getElementById("addToCartBtn");
    addToCartButton.dataset.cartAdd = productId;
    const detailImageFrame = document.querySelector(".detail-image-frame");
    const detailImage = document.getElementById("detailImage");
    const thumbnailFrame = document.getElementById("detailImageThumbnails");
    const images = Array.isArray(product.images)
        ? product.images.filter(Boolean)
        : (product.image ? [product.image] : []);
    thumbnailFrame.replaceChildren();
    thumbnailFrame.hidden = images.length < 2;

    function showGalleryImage(source, selectedThumbnail) {
        detailImageFrame.replaceChildren(detailImage);
        detailImage.src = source;
        detailImage.alt = product.imageAlt;
        detailImage.onerror = function () {
            detailImage.remove();
            const imageIcon = document.createElement("i");
            imageIcon.className = "fa-regular fa-image";
            imageIcon.setAttribute("role", "img");
            imageIcon.setAttribute("aria-label", "No photo available");
            detailImageFrame.appendChild(imageIcon);
        };
        thumbnailFrame.querySelectorAll(".detail-image-thumbnail").forEach(function (thumbnail) {
            thumbnail.classList.toggle("active", thumbnail === selectedThumbnail);
            thumbnail.setAttribute("aria-pressed", String(thumbnail === selectedThumbnail));
        });
    }

    if (images.length > 0) {
        images.forEach(function (source, index) {
            const thumbnail = document.createElement("button");
            thumbnail.type = "button";
            thumbnail.className = "detail-image-thumbnail";
            thumbnail.setAttribute("aria-label", "Show photo " + (index + 1));
            const thumbnailImage = document.createElement("img");
            thumbnailImage.src = source;
            thumbnailImage.alt = "";
            thumbnail.appendChild(thumbnailImage);
            thumbnail.addEventListener("click", function () {
                showGalleryImage(source, thumbnail);
            });
            thumbnailFrame.appendChild(thumbnail);
        });
        showGalleryImage(images[0], thumbnailFrame.firstElementChild);
    } else {
        detailImage.remove();
        const imageIcon = document.createElement("i");
        imageIcon.className = "fa-regular fa-image";
        imageIcon.setAttribute("role", "img");
        imageIcon.setAttribute("aria-label", "No photo available");
        detailImageFrame.appendChild(imageIcon);
    }
    document.getElementById("detailName").textContent = product.name;
    const categoryDetails = ["Category: " + product.category];
    if (product.tag) {
        categoryDetails.push("Tag: " + product.tag);
    }
    document.getElementById("detailCategory").textContent =
        categoryDetails.join(" | ");
    document.getElementById("detailCondition").textContent =
        "Condition: " + product.condition;
    document.getElementById("detailPrice").textContent =
        Number(product.price).toLocaleString("en-PH", {
            style: "currency",
            currency: "PHP",
            minimumFractionDigits: 2
        });
    document.getElementById("detailPriceNote").textContent =
        "(" + product.priceNote + ")";
    document.getElementById("sellerName").textContent = product.seller;

    const currentUser = window.CampusMartAuth.getCurrentUser();
    const reportButton = document.getElementById("reportListingBtn");
    reportButton.dataset.productId = productId;
    reportButton.dataset.productName = product.name;
    reportButton.hidden =
        String(currentUser).toLowerCase() ===
        String(product.sellerUsername).toLowerCase();
    const sellerRatings = window.CampusMartSellerRatings;
    const sellerRating = sellerRatings.getSellerRating(product.sellerUsername);
    const ratingDisplay = document.getElementById("sellerRating");
    const sellerTradesDisplay = document.getElementById("sellerTrades");
    const starsDisplay = document.querySelector(".seller-rating .rating-stars");
    const ratingValue = sellerRating && sellerRating.average !== "New"
        ? sellerRating.average
        : product.rating;
    const numericRating = Number(ratingValue);

    const rateSellerBtn = document.getElementById("rateSellerBtn");
    rateSellerBtn.dataset.sellerUsername = product.sellerUsername;
    rateSellerBtn.dataset.sellerName = product.seller;
    const sellerUsername = String(product.sellerUsername).toLowerCase();
    const reviewerUsername = String(currentUser).toLowerCase();
    rateSellerBtn.hidden =
        !currentUser ||
        sellerUsername === reviewerUsername ||
        sellerRatings.userHasRated(product.sellerUsername, currentUser);

    ratingDisplay.textContent = ratingValue || "New";
    sellerTradesDisplay.textContent =
        sellerRating ? sellerRating.trades : product.trades;
    starsDisplay.textContent = sellerRatings.renderStars(numericRating);
    starsDisplay.setAttribute(
        "aria-label",
        Number.isFinite(numericRating) && numericRating > 0
            ? numericRating + " out of 5 stars"
            : "No ratings yet"
    );

    const description = document.getElementById("detailDescription");
    product.description.forEach(function (item) {
        const listItem = document.createElement("li");
        listItem.textContent = item;
        description.appendChild(listItem);
    });

    function showMessage(text) {
        message.textContent = text;
        message.hidden = false;
    }

    document.getElementById("chatSellerBtn")
        .addEventListener("click", function () {
            window.location.href = "messages.php?product=" +
                encodeURIComponent(productId);
        });

    document.getElementById("makeOfferBtn")
        .addEventListener("click", async function () {
            const opened = await window.CampusMartTradeOffers.openOffer({
                productId: productId,
                productName: product.name,
                productPrice: product.price,
                sellerUsername: product.sellerUsername
            });
            if (!opened) {
                showMessage("The offer form could not be opened. Please try again.");
            }
        });

    document.querySelectorAll(".nav-link").forEach(function (link) {
        link.addEventListener("click", function () {
            const page = link.dataset.page;
            if (page === "Dashboard") {
                window.location.href = "dashboard.php";
            } else if (page === "Categories") {
                window.location.href = "categories.php";
            } else if (page === "Active Sells/Selling") {
                window.location.href = "activesells.php";
            } else if (page === "Favorites/Saved") {
                window.location.href = "favorites.php";
            } else if (page === "Messages") {
                window.location.href = "messages.php";
            } else {
                showMessage(
                    page + " will be available when that section is connected."
                );
            }
        });
    });

    document.getElementById("notificationBtn")
        .addEventListener("click", function () {
            document.querySelector(".notification-dot")
                .classList.remove("visible");
            showMessage("You have no new notifications.");
        });

    document.getElementById("profileBtn")
        .addEventListener("click", function () {
            window.location.href = "profile.php";
        });

    document.getElementById("logoutBtn")
        .addEventListener("click", function () {
            if (confirm("Are you sure you want to log out?")) {
                window.CampusMartAuth.endSession();
                window.location.href = "login.php";
            }
        });
});
