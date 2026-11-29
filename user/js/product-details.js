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
    if (product.image) {
        detailImage.src = product.image;
        detailImage.alt = product.imageAlt;
        detailImage.addEventListener("error", function () {
            detailImage.remove();
            const imageIcon = document.createElement("i");
            imageIcon.className = "fa-regular fa-image";
            imageIcon.setAttribute("role", "img");
            imageIcon.setAttribute("aria-label", "No photo available");
            detailImageFrame.appendChild(imageIcon);
        }, { once: true });
    } else {
        detailImage.remove();
        const imageIcon = document.createElement("i");
        imageIcon.className = "fa-regular fa-image";
        imageIcon.setAttribute("role", "img");
        imageIcon.setAttribute("aria-label", "No photo available");
        detailImageFrame.appendChild(imageIcon);
    }
    document.getElementById("detailName").textContent = product.name;
    document.getElementById("detailCategory").textContent =
        "Category: " + product.category + " | Tag: " + product.tag;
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
    const sellerRating = window.CampusMartSellerRatings.getSellerRating(product.sellerUsername);
    const ratingDisplay = document.getElementById("sellerRating");
    const starsDisplay = document.querySelector(".seller-rating .rating-stars");

    if (sellerRating) {
        ratingDisplay.textContent = sellerRating.average;
        document.getElementById("sellerTrades").textContent = sellerRating.trades;
        starsDisplay.textContent = renderStars(Number(sellerRating.average));
        starsDisplay.setAttribute("aria-label", sellerRating.average + " out of 5 stars");
    } else {
        ratingDisplay.textContent = product.rating;
        document.getElementById("sellerTrades").textContent = product.trades;
    }

    const rateSellerBtn = document.getElementById("rateSellerBtn");
    const sellerRatingDialog = document.getElementById("sellerRatingDialog");
    const ratingSellerName = document.getElementById("ratingSellerName");
    const starRatingContainer = document.getElementById("starRating");
    const selectedRatingInput = document.getElementById("selectedRating");
    const sellerRatingForm = document.getElementById("sellerRatingForm");
    const sellerRatingError = document.getElementById("sellerRatingError");
    const existingRatingHint = document.getElementById("existingRatingHint");
    let selectedRating = 0;

    function renderStars(value) {
        const full = Math.floor(value);
        const hasHalf = value % 1 !== 0;
        let stars = "";
        for (let i = 1; i <= 5; i++) {
            if (i <= full) {
                stars += "★";
            } else if (hasHalf && i === full + 1) {
                stars += "½";
            } else {
                stars += "☆";
            }
        }
        return stars;
    }

    function updateStarUI() {
        starRatingContainer.querySelectorAll(".star-btn").forEach(function (btn) {
            const r = Number(btn.dataset.rating);
            if (r <= selectedRating) {
                btn.classList.add("selected");
                btn.setAttribute("aria-checked", "true");
            } else {
                btn.classList.remove("selected");
                btn.setAttribute("aria-checked", "false");
            }
        });
        selectedRatingInput.value = selectedRating;
    }

    if (rateSellerBtn && sellerRatingDialog) {
        ratingSellerName.textContent = product.seller;

        const alreadyRated = currentUser && window.CampusMartSellerRatings.userHasRated(product.sellerUsername, currentUser);
        const isSeller = currentUser && currentUser.toLowerCase() === product.sellerUsername.toLowerCase();

        if (alreadyRated || isSeller || !currentUser) {
            rateSellerBtn.hidden = true;
        }

        rateSellerBtn.addEventListener("click", function () {
            if (alreadyRated || isSeller || !currentUser) return;
            selectedRating = 0;
            updateStarUI();
            sellerRatingError.hidden = true;
            existingRatingHint.hidden = true;
            sellerRatingDialog.showModal();
        });

        starRatingContainer.querySelectorAll(".star-btn").forEach(function (btn) {
            btn.addEventListener("click", function () {
                selectedRating = Number(btn.dataset.rating);
                updateStarUI();
            });
        });

        document.getElementById("closeSellerRating").addEventListener("click", function () {
            sellerRatingDialog.close();
        });
        sellerRatingDialog.addEventListener("click", function (event) {
            if (event.target === sellerRatingDialog) sellerRatingDialog.close();
        });

        sellerRatingForm.addEventListener("submit", function (event) {
            event.preventDefault();
            if (!selectedRating || selectedRating < 1 || selectedRating > 5) {
                sellerRatingError.textContent = "Please select a star rating.";
                sellerRatingError.hidden = false;
                return;
            }
            sellerRatingError.hidden = true;
            const comment = document.getElementById("sellerReviewComment").value;
            window.CampusMartSellerRatings.addRating(product.sellerUsername, selectedRating, comment, currentUser);
            const updated = window.CampusMartSellerRatings.getSellerRating(product.sellerUsername);
            ratingDisplay.textContent = updated.average;
            starsDisplay.textContent = renderStars(Number(updated.average));
            starsDisplay.setAttribute("aria-label", updated.average + " out of 5 stars");
            document.getElementById("sellerTrades").textContent = updated.trades;
            sellerRatingForm.reset();
            selectedRating = 0;
            updateStarUI();
            sellerRatingDialog.close();
        });

        document.getElementById("cancelSellerRating").addEventListener("click", function () {
            sellerRatingDialog.close();
        });
    }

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

    const reportDialog = document.getElementById("safetyReportDialog");
    const reportForm = document.getElementById("safetyReportForm");
    const reportError = document.getElementById("safetyReportError");
    document.getElementById("reportListingBtn").addEventListener("click", () => {
        document.getElementById("safetyReportProduct").textContent = product.name;
        reportError.hidden = true;
        reportDialog.showModal();
    });
    document.getElementById("closeSafetyReport").addEventListener("click", () => reportDialog.close());
    document.getElementById("cancelSafetyReport").addEventListener("click", () => reportDialog.close());
    reportForm.addEventListener("submit", async event => {
        event.preventDefault();
        if (!reportForm.reportValidity()) return;
        const submitButton = document.getElementById("submitSafetyReport");
        submitButton.disabled = true;
        reportError.hidden = true;
        try {
            const values = new FormData(reportForm);
            const response = await fetch("../../php/api/safety_reports.php?action=submit", {
                method: "POST",
                credentials: "same-origin",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    productId: Number(productId),
                    reason: String(values.get("reason")),
                    details: String(values.get("details")).trim()
                })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || "The report could not be submitted.");
            reportForm.reset();
            reportDialog.close();
            showMessage("Your report was submitted for admin review.");
        } catch (error) {
            reportError.textContent = error.message || "The report could not be submitted.";
            reportError.hidden = false;
        } finally {
            submitButton.disabled = false;
        }
    });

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
