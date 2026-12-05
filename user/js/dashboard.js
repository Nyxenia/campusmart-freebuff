// ======================================
// CAMPUSMART DASHBOARD JAVASCRIPT
// ======================================

document.addEventListener("DOMContentLoaded", async function () {

    const auth = window.CampusMartAuth;

    if (!auth || !auth.getCurrentUser || !auth.getCurrentUser()) {
        window.location.replace("login.php");
        return;
    }

    if (window.CampusMartProductsReady) {
        await window.CampusMartProductsReady;
    }

    const searchInput = document.getElementById("searchInput");
    const productCards = document.querySelectorAll(".product-card");
    const categoryButtons = document.querySelectorAll(".category-card");
    const navLinks = document.querySelectorAll(".nav-link");
    const featuredTitle = document.getElementById("featuredTitle");
    const noResults = document.getElementById("noResults");
    const clearFilterBtn = document.getElementById("clearFilterBtn");
    const pageMessage = document.getElementById("pageMessage");
    const productDetailsDialog = document.getElementById("productDetailsDialog");
    const detailMessage = document.getElementById("detailMessage");

    let selectedCategory = "All";
    let selectedDepartment = "All";

    const pageParams = new URLSearchParams(window.location.search);
    const requestedCategory = pageParams.get("category");
    const requestedDepartment = pageParams.get("department");
    const validCategories = [
        "Books",
        "Gadgets",
        "Lab Kits",
        "Stationery",
        "Uniforms",
        "Others"
    ];

    if (validCategories.includes(requestedCategory)) {
        selectedCategory = requestedCategory;
    }

    if (requestedDepartment) {
        selectedDepartment = requestedDepartment;
    }

    categoryButtons.forEach(function (button) {
        button.classList.toggle(
            "selected",
            button.dataset.category === selectedCategory
        );
    });

    // Store favorites for this browser session.
    // Favorites are also saved in localStorage.

    let favorites = new Set(
        JSON.parse(localStorage.getItem("campusmartFavorites") || "[]")
    );

    // ======================================
    // DISPLAY MESSAGES
    // ======================================

    function showMessage(message) {
        pageMessage.textContent = message;
        pageMessage.hidden = false;

        pageMessage.scrollIntoView({
            behavior: "smooth",
            block: "nearest"
        });
    }

    function hideMessage() {
        pageMessage.hidden = true;
        pageMessage.textContent = "";
    }

    // ======================================
    // SEARCH AND FILTER PRODUCTS
    // ======================================

    function filterProducts() {

        const searchTerm = searchInput.value
            .trim()
            .toLowerCase();

        const currentCards = document.querySelectorAll(".product-card");

        let visibleCount = 0;

        currentCards.forEach(function (card) {

            const name = card.dataset.name.toLowerCase();
            const category = card.dataset.category.toLowerCase();

            const matchesSearch =
                name.includes(searchTerm) ||
                category.includes(searchTerm) ||
                card.dataset.department.toLowerCase().includes(searchTerm);

            let matchesCategory = true;

            if (selectedCategory === "Favorites/Saved") {

                matchesCategory = favorites.has(card.dataset.name);

            } else if (selectedCategory !== "All") {

                matchesCategory =
                    card.dataset.category === selectedCategory;
            }

            const matchesDepartment =
                selectedDepartment === "All" ||
                card.dataset.department === selectedDepartment;

            const shouldShow =
                matchesSearch && matchesCategory && matchesDepartment;

            card.hidden = !shouldShow;

            if (shouldShow) {
                visibleCount++;
            }
        });

        noResults.hidden = visibleCount !== 0;

        if (selectedCategory === "Favorites/Saved") {
            featuredTitle.textContent = "FAVORITES / SAVED";
        } else if (selectedCategory === "All") {
            featuredTitle.textContent = "FEATURED LISTINGS";
        } else {
            featuredTitle.textContent =
                selectedCategory.toUpperCase();
        }

        clearFilterBtn.hidden =
            selectedCategory === "All" &&
            selectedDepartment === "All" &&
            searchTerm === "";
    }

    searchInput.addEventListener("input", function () {
        filterProducts();
    });

    // ======================================
    // CATEGORY FILTERS
    // ======================================

    categoryButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            selectedCategory = button.dataset.category;

            categoryButtons.forEach(function (item) {
                item.classList.remove("selected");
            });

            button.classList.add("selected");

            hideMessage();
            filterProducts();
        });
    });

    // ======================================
    // SHOW ALL PRODUCTS
    // ======================================

    clearFilterBtn.addEventListener("click", function () {

        selectedCategory = "All";
        selectedDepartment = "All";
        searchInput.value = "";

        categoryButtons.forEach(function (button) {
            button.classList.remove("selected");
        });

        navLinks.forEach(function (link) {
            link.classList.toggle(
                "active",
                link.dataset.page === "Dashboard"
            );
        });

        hideMessage();
        filterProducts();
    });

    // ======================================
    // FAVORITES
    // ======================================

    function updateFavoriteButton(button, isFavorite) {

        const icon = button.querySelector("i");

        button.classList.toggle("is-favorite", isFavorite);

        if (isFavorite) {
            icon.classList.remove("fa-regular");
            icon.classList.add("fa-solid");
            button.setAttribute(
                "aria-label",
                "Remove from favorites"
            );
        } else {
            icon.classList.remove("fa-solid");
            icon.classList.add("fa-regular");
            button.setAttribute(
                "aria-label",
                "Add to favorites"
            );
        }
    }

    productCards.forEach(function (card) {

        const productName = card.dataset.name;
        const favoriteButton = card.querySelector(".favorite-button");

        updateFavoriteButton(
            favoriteButton,
            favorites.has(productName)
        );

        favoriteButton.addEventListener("click", function (event) {

            event.stopPropagation();

            if (favorites.has(productName)) {

                favorites.delete(productName);

                showMessage(
                    productName + " removed from favorites."
                );

            } else {

                favorites.add(productName);

                showMessage(
                    productName + " added to favorites."
                );
            }

            localStorage.setItem(
                "campusmartFavorites",
                JSON.stringify([...favorites])
            );

            updateFavoriteButton(
                favoriteButton,
                favorites.has(productName)
            );

            filterProducts();
        });
    });

    function openProductDetails(card) {
        const productId = card.dataset.productId;
        const product = window.CampusMartProducts[productId];
        if (!product) {
            showMessage("Product details are not available for this item.");
            return;
        }

        const imageFrame = productDetailsDialog.querySelector(".detail-image-frame");
        const image = document.getElementById("detailImage");
        const thumbnailFrame = document.getElementById("detailImageThumbnails");
        const images = Array.isArray(product.images)
            ? product.images.filter(Boolean)
            : (product.image ? [product.image] : []);
        thumbnailFrame.replaceChildren();
        thumbnailFrame.hidden = images.length < 2;

        function showGalleryImage(source, selectedThumbnail) {
            imageFrame.replaceChildren(image);
            image.src = source;
            image.alt = product.imageAlt;
            image.onerror = function () {
                if (!productDetailsDialog.open) {
                    return;
                }
                const fallback = document.createElement("i");
                fallback.className = "fa-regular fa-image";
                fallback.setAttribute("role", "img");
                fallback.setAttribute("aria-label", "No photo available");
                imageFrame.replaceChildren(fallback);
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
            imageFrame.replaceChildren();
            const imageIcon = document.createElement("i");
            imageIcon.className = "fa-regular fa-image";
            imageIcon.setAttribute("role", "img");
            imageIcon.setAttribute("aria-label", "No photo available");
            imageFrame.appendChild(imageIcon);
        }

        document.getElementById("detailName").textContent = product.name;
        const reportButton = document.getElementById("reportListingBtn");
        reportButton.dataset.productId = productId;
        reportButton.dataset.productName = product.name;
        reportButton.hidden =
            String(product.sellerUsername).toLowerCase() ===
            String(auth.getCurrentUser()).toLowerCase();
        const addToCartButton = document.getElementById("addToCartBtn");
        addToCartButton.dataset.cartAdd = productId;
        addToCartButton.disabled = false;
        addToCartButton.innerHTML =
            '<i class="fa-solid fa-cart-plus" aria-hidden="true"></i> Add to Cart';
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
        const sellerRatings = window.CampusMartSellerRatings;
        const sellerRating =
            sellerRatings.getSellerRating(product.sellerUsername);
        const ratingValue = sellerRating && sellerRating.average !== "New"
            ? sellerRating.average
            : product.rating;
        const numericRating = Number(ratingValue);
        const ratingDisplay = document.getElementById("sellerRating");
        const sellerTradesDisplay = document.getElementById("sellerTrades");
        const starsDisplay =
            document.querySelector(".seller-rating .rating-stars");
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

        const rateSellerButton = document.getElementById("rateSellerBtn");
        rateSellerButton.dataset.sellerUsername = product.sellerUsername;
        rateSellerButton.dataset.sellerName = product.seller;
        const sellerUsername = String(product.sellerUsername).toLowerCase();
        const reviewerUsername = String(auth.getCurrentUser()).toLowerCase();
        rateSellerButton.hidden =
            sellerUsername === reviewerUsername ||
            sellerRatings.userHasRated(product.sellerUsername, auth.getCurrentUser());

        const description = document.getElementById("detailDescription");
        description.replaceChildren();
        product.description.forEach(function (item) {
            const listItem = document.createElement("li");
            listItem.textContent = item;
            description.appendChild(listItem);
        });

        detailMessage.hidden = true;
        detailMessage.textContent = "";
        document.getElementById("chatSellerBtn").onclick = function () {
            window.location.href = "messages.php?product=" +
                encodeURIComponent(productId);
        };
        document.getElementById("makeOfferBtn").onclick = async function () {
            const opened = await window.CampusMartTradeOffers.openOffer({
                productId: productId,
                productName: product.name,
                productPrice: product.price,
                sellerUsername: product.sellerUsername
            });
            if (!opened) {
                detailMessage.textContent =
                    "The offer form could not be opened. Please try again.";
                detailMessage.hidden = false;
            }
        };
        productDetailsDialog.showModal();
    }

    document.getElementById("closeProductDetails").addEventListener("click", function () {
        productDetailsDialog.close();
    });

    productDetailsDialog.addEventListener("click", function (event) {
        if (event.target === productDetailsDialog) {
            productDetailsDialog.close();
        }
    });

    productDetailsDialog.addEventListener("close", function () {
        detailMessage.hidden = true;
        detailMessage.textContent = "";
        document.getElementById("detailDescription").replaceChildren();
    });

    const productGrid = document.getElementById("productGrid");
    if (productGrid) {
        productGrid.addEventListener("click", function (event) {
            const card = event.target.closest(".product-card");
            if (!card) {
                return;
            }
            const favoriteButton = event.target.closest(".favorite-button");
            if (favoriteButton) {
                event.stopPropagation();
                const productName = card.dataset.name;
                if (favorites.has(productName)) {
                    favorites.delete(productName);
                    showMessage(productName + " removed from favorites.");
                } else {
                    favorites.add(productName);
                    showMessage(productName + " added to favorites.");
                }
                localStorage.setItem(
                    "campusmartFavorites",
                    JSON.stringify([...favorites])
                );
                updateFavoriteButton(
                    favoriteButton,
                    favorites.has(productName)
                );
                filterProducts();
                return;
            }

            openProductDetails(card);
        });

        productGrid.addEventListener("keydown", function (event) {
            const card = event.target.closest(".product-card");
            if (!card) {
                return;
            }
            if (
                event.target === card &&
                (event.key === "Enter" || event.key === " ")
            ) {
                event.preventDefault();
                openProductDetails(card);
            }
        });
    }

    // ======================================
    // SIDEBAR NAVIGATION
    // ======================================

    navLinks.forEach(function (link) {

        link.addEventListener("click", function () {

            const page = link.dataset.page;

            navLinks.forEach(function (item) {
                item.classList.remove("active");
            });

            link.classList.add("active");

            categoryButtons.forEach(function (button) {
                button.classList.remove("selected");
            });

            if (page === "Dashboard") {

                selectedCategory = "All";
                selectedDepartment = "All";
                searchInput.value = "";

                hideMessage();
                filterProducts();

            } else if (page === "Categories") {
                window.location.href = "categories.php";

            } else if (page === "Favorites/Saved") {
                window.location.href = "favorites.php";

            } else if (page === "Active Sells/Selling") {
                window.location.href = "activesells.php";

            } else if (page === "Messages") {
                window.location.href = "messages.php";
            }
        });
    });

    // ======================================
    // NOTIFICATIONS
    // ======================================

    const notificationBtn =
        document.getElementById("notificationBtn");

    const notificationDot =
        document.querySelector(".notification-dot");

    notificationBtn.addEventListener("click", function () {

        notificationDot.classList.remove("visible");

        showMessage("You have no new notifications.");

    });

    // ======================================
    // PROFILE BUTTON
    // ======================================

    document.getElementById("profileBtn")
        .addEventListener("click", function () {
            window.location.href = "profile.php";
        });

    // ======================================
    // PROMOTIONS
    // ======================================

    const promotionsSection = document.getElementById("promotionsSection");
    const promotionsList = document.getElementById("promotionsList");

    function renderPromotions(promotions) {
        if (!promotionsList) {
            return;
        }

        promotionsList.replaceChildren();
        promotions.forEach(function (promo) {
            const button = document.createElement("button");
            button.type = "button";
            button.className = "promo-card";
            button.dataset.promo = promo.title;

            const title = document.createElement("strong");
            title.textContent = promo.title;

            const description = document.createElement("span");
            description.textContent = promo.description;

            const browse = document.createElement("span");
            browse.className = "browse-text";
            browse.textContent = "[ Browse ]";

            button.append(title, description, browse);
            promotionsList.appendChild(button);
        });

        if (promotionsSection) {
            promotionsSection.hidden = promotions.length === 0;
        }
    }

    if (promotionsList) {
        promotionsList.addEventListener("click", function (event) {
            const button = event.target.closest(".promo-card");
            if (!button) {
                return;
            }
            selectedCategory = button.dataset.promo.toLowerCase().includes("book")
                ? "Books"
                : "All";
            categoryButtons.forEach(function (item) {
                item.classList.toggle(
                    "selected",
                    item.dataset.category === selectedCategory
                );
            });
            searchInput.value = "";
            hideMessage();
            filterProducts();
            featuredTitle.textContent = selectedCategory === "Books"
                ? "BOOKS — PROMOTIONS"
                : "FEATURED LISTINGS";
            document.getElementById("featuredSection").scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        });
    }

    async function loadPromotions() {
        try {
            const response = await fetch("../../php/api/promotions.php", {
                credentials: "same-origin"
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.error || "Promotions could not be loaded.");
            }
            renderPromotions(Array.isArray(result.promotions) ? result.promotions : []);
        } catch (error) {
            renderPromotions([]);
            showMessage(error instanceof Error ? error.message : "Promotions could not be loaded.");
        }
    }

    loadPromotions();

    // ======================================
    // LOG OUT
    // ======================================

    document.getElementById("logoutBtn")
        .addEventListener("click", async function () {

            const confirmLogout = confirm(
                "Are you sure you want to log out?"
            );

            if (confirmLogout) {
                try {
                    await window.CampusMartAuth.endSession();
                    window.location.href = "login.php";
                } catch (error) {
                    showMessage(error instanceof Error ? error.message : "Could not log out.");
                }
            }
        });

    // ======================================
    // INITIALIZE DASHBOARD
    // ======================================

    filterProducts();

    // Refresh products when returning to this tab (e.g. after adding a listing on activesells)
    document.addEventListener("visibilitychange", function () {
        if (!document.hidden && window.CampusMartRefreshProducts) {
            window.CampusMartRefreshProducts();
        }
    });

});
