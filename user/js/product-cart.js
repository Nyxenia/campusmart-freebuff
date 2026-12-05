document.addEventListener("DOMContentLoaded", async function () {
    if (window.CampusMartProductsReady) {
        await window.CampusMartProductsReady;
    }
    const products = window.CampusMartProducts;
    const topbarActions = document.querySelector(".topbar-actions");
    if (!products || !topbarActions) {
        return;
    }

    const storageKey = "campusmartCart";
    let announcement = null;
    let announcementTimer;

    const cartButton = document.createElement("button");
    cartButton.className = "icon-button cart-button";
    cartButton.type = "button";
    cartButton.setAttribute("aria-label", "Shopping cart, 0 items");
    cartButton.innerHTML =
        '<i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>' +
        '<span class="cart-count" aria-hidden="true">0</span>';
    topbarActions.prepend(cartButton);

    const dialog = document.createElement("dialog");
    dialog.className = "cart-dialog";
    dialog.setAttribute("aria-labelledby", "cartHeading");

    const header = document.createElement("header");
    header.className = "cart-dialog-header";
    const title = document.createElement("h2");
    title.id = "cartHeading";
    title.textContent = "Your Cart";
    const closeButton = document.createElement("button");
    closeButton.className = "cart-close-button";
    closeButton.type = "button";
    closeButton.setAttribute("aria-label", "Close cart");
    closeButton.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';
    header.append(title, closeButton);

    const content = document.createElement("div");
    content.className = "cart-dialog-content";
    const message = document.createElement("p");
    message.className = "cart-message";
    message.setAttribute("role", "status");
    const list = document.createElement("div");
    list.className = "cart-items";
    const total = document.createElement("p");
    total.className = "cart-total";
    content.append(message, list, total);
    dialog.append(header, content);
    document.body.appendChild(dialog);

    function showAnnouncement(text, isError) {
        const announcementText = String(text || "").trim();
        if (!announcementText) {
            return;
        }
        if (!announcement) {
            announcement = document.createElement("p");
            announcement.className = "cart-announcement";
            announcement.setAttribute("role", "status");
            announcement.setAttribute("aria-live", "polite");
            document.body.appendChild(announcement);
        }
        announcement.textContent = announcementText;
        announcement.classList.toggle("is-error", Boolean(isError));
        announcement.hidden = false;
        window.clearTimeout(announcementTimer);
        announcementTimer = window.setTimeout(function () {
            announcement.hidden = true;
        }, 4000);
    }

    function readCart() {
        try {
            const stored = localStorage.getItem(storageKey);
            if (stored === null) {
                return [];
            }
            const cart = JSON.parse(stored);
            if (!Array.isArray(cart) || cart.some(id =>
                typeof id !== "string" ||
                !Object.prototype.hasOwnProperty.call(products, id))) {
                throw new Error("The saved cart contains invalid items.");
            }
            return [...new Set(cart)];
        } catch (error) {
            showAnnouncement(error instanceof Error
                ? error.message
                : "Your cart could not be read from this browser.", true);
            console.error("Could not read the CampusMart cart.", error);
            return null;
        }
    }

    function writeCart(cart) {
        try {
            localStorage.setItem(storageKey, JSON.stringify(cart));
            return true;
        } catch (error) {
            showAnnouncement(error instanceof Error
                ? error.message
                : "Your cart could not be saved in this browser.", true);
            console.error("Could not save the CampusMart cart.", error);
            return false;
        }
    }

    function updateCount(cart) {
        const count = cart.length;
        cartButton.querySelector(".cart-count").textContent = String(count);
        cartButton.setAttribute(
            "aria-label",
            "Shopping cart, " + count + (count === 1 ? " item" : " items")
        );
    }

    function formatPrice(price) {
        return Number(price).toLocaleString("en-PH", {
            style: "currency",
            currency: "PHP",
            minimumFractionDigits: 2
        });
    }

    function renderCart() {
        const cart = readCart();
        if (cart === null) {
            message.textContent = "Cart contents could not be loaded.";
            message.hidden = false;
            list.replaceChildren();
            total.hidden = true;
            return;
        }

        updateCount(cart);
        list.replaceChildren();
        if (cart.length === 0) {
            message.textContent = "Your cart is empty.";
            message.hidden = false;
            total.hidden = true;
            return;
        }

        message.hidden = true;
        let totalPrice = 0;
        cart.forEach(function (productId) {
            const product = products[productId];
            totalPrice += Number(product.price);

            const row = document.createElement("article");
            row.className = "cart-item";
            const imageFrame = document.createElement("div");
            imageFrame.className = "cart-item-image";
            if (product.image) {
                const image = document.createElement("img");
                image.src = product.image;
                image.alt = "";
                image.addEventListener("error", function () {
                    const fallback = document.createElement("i");
                    fallback.className = "fa-regular fa-image";
                    fallback.setAttribute("aria-hidden", "true");
                    imageFrame.replaceChildren(fallback);
                }, { once: true });
                imageFrame.appendChild(image);
            } else {
                const icon = document.createElement("i");
                icon.className = "fa-regular fa-image";
                icon.setAttribute("aria-hidden", "true");
                imageFrame.appendChild(icon);
            }

            const details = document.createElement("div");
            details.className = "cart-item-details";
            const name = document.createElement("h3");
            name.textContent = product.name;
            const price = document.createElement("p");
            price.textContent = formatPrice(product.price);
            details.append(name, price);

            const remove = document.createElement("button");
            remove.className = "cart-remove-button";
            remove.type = "button";
            remove.dataset.removeProduct = productId;
            remove.textContent = "Remove";
            row.append(imageFrame, details, remove);
            list.appendChild(row);
        });

        total.textContent = "Estimated total: " + formatPrice(totalPrice);
        total.hidden = false;
    }

    window.CampusMartCart = {
        add: function (productId) {
            if (!Object.prototype.hasOwnProperty.call(products, productId)) {
                showAnnouncement("That item is not available to add to your cart.", true);
                return false;
            }
            const cart = readCart();
            if (cart === null) {
                return false;
            }
            if (cart.includes(productId)) {
                showAnnouncement(products[productId].name + " is already in your cart.");
                return false;
            }
            cart.push(productId);
            if (!writeCart(cart)) {
                return false;
            }
            updateCount(cart);
            showAnnouncement(products[productId].name + " added to your cart.");
            return true;
        },
        open: function () {
            renderCart();
            dialog.showModal();
        }
    };

    cartButton.addEventListener("click", window.CampusMartCart.open);
    closeButton.addEventListener("click", function () {
        dialog.close();
    });
    dialog.addEventListener("click", function (event) {
        if (event.target === dialog) {
            dialog.close();
        }
        const removeButton = event.target.closest("[data-remove-product]");
        if (!removeButton) {
            return;
        }
        const cart = readCart();
        if (cart === null) {
            return;
        }
        const nextCart = cart.filter(id =>
            id !== removeButton.dataset.removeProduct);
        if (writeCart(nextCart)) {
            showAnnouncement("Item removed from your cart.");
            renderCart();
        }
    });
    document.addEventListener("click", function (event) {
        const addButton = event.target.closest("[data-cart-add]");
        if (!addButton) {
            return;
        }
        if (window.CampusMartCart.add(addButton.dataset.cartAdd)) {
            addButton.textContent = "Added to Cart";
            addButton.disabled = true;
        }
    });
    window.addEventListener("storage", function (event) {
        if (event.key === storageKey) {
            renderCart();
        }
    });

    renderCart();
});
