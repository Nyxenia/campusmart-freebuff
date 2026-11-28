document.addEventListener("DOMContentLoaded", async function () {
    if (!window.CampusMartAuth.getCurrentUser()) {
        window.location.replace("login.php");
        return;
    }

    if (window.CampusMartProductsReady) {
        await window.CampusMartProductsReady;
    }

    const productCatalog = Object.entries(window.CampusMartProducts || {}).map(function (entry) {
        const productId = entry[0];
        const product = entry[1];
        return {
            id: product.id || productId,
            name: product.name,
            fullName: product.name,
            category: product.category,
            condition: product.condition,
            department: product.department || "",
            price: product.price,
            image: product.image,
            seller: product.seller,
            rating: product.rating
        };
    });

    const favoritesList = document.getElementById("favoritesList");
    const searchInput = document.getElementById("favoriteSearch");
    const pageMessage = document.getElementById("pageMessage");
    const favoritesEmpty = document.getElementById("favoritesEmpty");
    const noResults = document.getElementById("favoritesNoResults");
    let favorites;

    function showMessage(text) {
        pageMessage.textContent = text;
        pageMessage.hidden = false;
    }

    function loadFavorites() {
        let serialized;
        try {
            serialized = localStorage.getItem("campusmartFavorites");
        } catch {
            showMessage("Saved favorites could not be accessed in this browser.");
            return false;
        }

        if (serialized === null) {
            favorites = new Set();
            return true;
        }

        try {
            const savedNames = JSON.parse(serialized);
            if (!Array.isArray(savedNames) ||
                savedNames.some(function (name) {
                    return typeof name !== "string";
                })) {
                throw new Error("Favorites must be a list of item names.");
            }
            favorites = new Set(savedNames);
            return true;
        } catch {
            showMessage("Saved favorites are invalid. Remove or repair the favorites data before continuing.");
            return false;
        }
    }

    function saveFavorites() {
        try {
            localStorage.setItem("campusmartFavorites", JSON.stringify([...favorites]));
            return true;
        } catch {
            showMessage("Your favorites could not be saved in this browser.");
            return false;
        }
    }

    function formatPrice(price) {
        return Number(price).toLocaleString("en-PH", {
            style: "currency",
            currency: "PHP",
            minimumFractionDigits: 2
        });
    }

    function createAction(label, iconClass, action, href) {
        const element = href
            ? document.createElement("a")
            : document.createElement("button");
        if (element.tagName === "BUTTON") {
            element.type = "button";
            element.dataset.action = action;
        } else {
            element.href = href;
        }
        element.className = "favorite-primary-action";
        const icon = document.createElement("i");
        icon.className = iconClass;
        icon.setAttribute("aria-hidden", "true");
        element.append(icon, document.createTextNode(label));
        return element;
    }

    function createFavoriteCard(product) {
        const card = document.createElement("article");
        card.className = "favorite-item-card";
        card.dataset.productId = product.id;

        const imageFrame = document.createElement("div");
        imageFrame.className = "favorite-item-image";
        if (product.image) {
            const image = document.createElement("img");
            image.src = product.image;
            image.alt = "";
            image.addEventListener("error", function () {
                const fallback = document.createElement("i");
                fallback.className = "fa-regular fa-image";
                fallback.setAttribute("role", "img");
                fallback.setAttribute("aria-label", "No photo available");
                imageFrame.replaceChildren(fallback);
            }, { once: true });
            imageFrame.appendChild(image);
        } else {
            const imageIcon = document.createElement("i");
            imageIcon.className = "fa-regular fa-image";
            imageIcon.setAttribute("aria-hidden", "true");
            imageFrame.appendChild(imageIcon);
        }

        const content = document.createElement("div");
        content.className = "favorite-item-copy";

        const title = document.createElement("h3");
        title.className = "favorite-item-name";
        title.textContent = product.name;
        content.appendChild(title);

        const saved = document.createElement("span");
        saved.className = "favorite-saved-label";
        const savedIcon = document.createElement("i");
        savedIcon.className = "fa-solid fa-heart";
        savedIcon.setAttribute("aria-hidden", "true");
        saved.append(savedIcon, document.createTextNode("Saved"));
        content.appendChild(saved);

        [
            "Category: " + product.category,
            "Condition: " + product.condition,
            "Seller: " + product.seller + " · ★★★★★ (" + product.rating + ")",
            "Price: " + formatPrice(product.price)
        ].forEach(function (text, index) {
            const meta = document.createElement("p");
            meta.className = "favorite-meta" +
                (index === 2 ? " favorite-seller" : "") +
                (index === 3 ? " favorite-price" : "");
            if (index === 2) {
                const rating = document.createElement("span");
                rating.className = "favorite-rating-stars";
                rating.textContent = "★★★★★";
                meta.append(
                    document.createTextNode("Seller: " + product.seller + " · "),
                    rating,
                    document.createTextNode(" (" + product.rating + ")")
                );
            } else {
                meta.textContent = text;
            }
            content.appendChild(meta);
        });

        const actions = document.createElement("div");
        actions.className = "favorite-actions";
        actions.appendChild(
            createAction("Chat Seller", "fa-regular fa-message", "chat")
        );
        actions.appendChild(
            createAction("Make an Offer", "fa-solid fa-handshake", "offer")
        );
        actions.appendChild(
            createAction("View Item", "fa-solid fa-arrow-up-right-from-square", "details",
                "product-details.php?product=" + encodeURIComponent(product.id))
        );
        const remove = document.createElement("button");
        remove.type = "button";
        remove.className = "favorite-secondary-action remove-favorite";
        remove.dataset.action = "remove";
        const heart = document.createElement("i");
        heart.className = "fa-solid fa-heart";
        heart.setAttribute("aria-hidden", "true");
        remove.append(heart, document.createTextNode("Remove"));
        actions.appendChild(remove);

        content.appendChild(actions);
        card.append(imageFrame, content);
        return card;
    }

    function renderFavorites() {
        const query = searchInput.value.trim().toLowerCase();
        const matchingProducts = productCatalog.filter(function (product) {
            return favorites.has(product.name) || favorites.has(product.fullName);
        });
        const visibleProducts = matchingProducts.filter(function (product) {
            return (
                product.name + " " + product.fullName + " " +
                product.category + " " + product.department + " " +
                product.condition + " " + product.seller
            ).toLowerCase().includes(query);
        });

        favoritesList.replaceChildren();
        visibleProducts.forEach(function (product) {
            favoritesList.appendChild(createFavoriteCard(product));
        });

        const total = matchingProducts.reduce(function (sum, product) {
            return sum + product.price;
        }, 0);
        document.getElementById("favoriteTotal").textContent = formatPrice(total);
        document.getElementById("potentialSavings").textContent =
            formatPrice(total * 0.35);

        favoritesEmpty.hidden = matchingProducts.length > 0;
        noResults.hidden = matchingProducts.length === 0 || visibleProducts.length > 0;
    }

    if (!loadFavorites()) {
        return;
    }
    renderFavorites();
    searchInput.addEventListener("input", renderFavorites);

    favoritesList.addEventListener("click", function (event) {
        const actionButton = event.target.closest("button[data-action]");
        if (!actionButton) {
            return;
        }
        const card = actionButton.closest(".favorite-item-card");
        const product = productCatalog.find(function (item) {
            return item.id === card.dataset.productId;
        });
        if (!product) {
            showMessage("That saved item could not be found.");
            return;
        }

        if (actionButton.dataset.action === "remove") {
            favorites.delete(product.name);
            favorites.delete(product.fullName);
            if (saveFavorites()) {
                renderFavorites();
                showMessage(product.name + " was removed from your saved items.");
            }
        } else if (actionButton.dataset.action === "chat") {
            window.location.href = "messages.php?product=" +
                encodeURIComponent(product.id);
        } else if (actionButton.dataset.action === "offer") {
            showMessage("Offers are not connected yet. You can message the seller to discuss this item.");
        }
    });

    document.querySelectorAll(".nav-link").forEach(function (link) {
        link.addEventListener("click", function () {
            const destinations = {
                "Dashboard": "dashboard.php",
                "Categories": "categories.php",
                "Active Sells/Selling": "activesells.php",
                "Favorites/Saved": "favorites.php",
                "Messages": "messages.php"
            };
            const destination = destinations[link.dataset.page];
            if (destination) {
                window.location.href = destination;
            }
        });
    });

    document.getElementById("notificationBtn").addEventListener("click", function () {
        document.querySelector(".notification-dot").classList.remove("visible");
        showMessage("You have no new notifications.");
    });
    document.getElementById("profileBtn").addEventListener("click", function () {
        window.location.href = "profile.php";
    });
    document.getElementById("logoutBtn").addEventListener("click", async function () {
        if (confirm("Are you sure you want to log out?")) {
            try {
                await window.CampusMartAuth.endSession();
                window.location.href = "login.php";
            } catch (error) {
                showMessage(error instanceof Error ? error.message : "Could not log out.");
            }
        }
    });
});
