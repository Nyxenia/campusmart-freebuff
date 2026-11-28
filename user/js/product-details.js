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
    document.getElementById("sellerRating").textContent = product.rating;
    document.getElementById("sellerTrades").textContent = product.trades;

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

    document.getElementById("buyNowBtn")
        .addEventListener("click", function () {
            showMessage("Checkout will be available when payments are connected.");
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
