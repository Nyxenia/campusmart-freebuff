(function () {
    "use strict";

    const STORAGE_KEY = "campusMart.tradeOffers";
    let activeProduct = null;
    let currentUser = null;
    let ownListings = [];
    let selectedFilter = "received";

    function readOffers() {
        let serialized;
        try {
            serialized = localStorage.getItem(STORAGE_KEY);
        } catch {
            throw new Error("Saved trade offers could not be accessed in this browser.");
        }
        if (serialized === null) {
            return [];
        }

        let offers;
        try {
            offers = JSON.parse(serialized);
        } catch {
            throw new Error("Saved trade offers are invalid. Repair or remove the browser data before continuing.");
        }
        if (!Array.isArray(offers) || !offers.every(function (offer) {
            return offer && typeof offer.id === "string" &&
                typeof offer.fromUsername === "string" &&
                typeof offer.toUsername === "string" &&
                typeof offer.productName === "string" &&
                ["price", "trade"].includes(offer.offerType) &&
                ["pending", "accepted", "declined", "completed"].includes(offer.status) &&
                Array.isArray(offer.completedBy);
        })) {
            throw new Error("Saved trade offers are invalid. Repair or remove the browser data before continuing.");
        }
        return offers;
    }

    function writeOffers(offers) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(offers));
        } catch {
            throw new Error("Your trade offer could not be saved in this browser.");
        }
    }

    function displayPageMessage(text) {
        const message = document.getElementById("pageMessage");
        if (message) {
            message.textContent = text;
            message.hidden = false;
        }
    }

    function displayFormError(text) {
        const error = document.getElementById("tradeOfferError");
        if (error) {
            error.textContent = text;
            error.hidden = false;
        }
    }

    function clearFormError() {
        const error = document.getElementById("tradeOfferError");
        if (error) {
            error.textContent = "";
            error.hidden = true;
        }
    }

    function formatPrice(price) {
        return Number(price).toLocaleString("en-PH", {
            style: "currency",
            currency: "PHP",
            minimumFractionDigits: 2
        });
    }

    function newOfferId() {
        if (window.crypto && typeof window.crypto.randomUUID === "function") {
            return window.crypto.randomUUID();
        }
        return Date.now().toString(36) + "-" +
            Math.random().toString(36).slice(2);
    }

    async function populateOwnListings() {
        const listingSelect = document.getElementById("offeredListing");
        const hint = document.getElementById("listingHint");
        if (!listingSelect) {
            return;
        }
        listingSelect.replaceChildren();
        const placeholder = document.createElement("option");
        placeholder.value = "";
        placeholder.textContent = "Choose one of your active listings";
        listingSelect.appendChild(placeholder);

        try {
            const listings = await window.CampusMartAuth.getListings();
            ownListings = listings.filter(listing =>
                listing.status === "active" && listing.title && listing.id
            );
        } catch (error) {
            ownListings = [];
            hint.textContent = error instanceof Error
                ? error.message
                : "Your listings could not be loaded.";
            return;
        }

        ownListings.forEach(function (listing) {
            const option = document.createElement("option");
            option.value = listing.id;
            option.textContent = listing.title + " · " +
                formatPrice(listing.price || 0);
            listingSelect.appendChild(option);
        });
        hint.textContent = ownListings.length
            ? "Choose from your own active listings."
            : "You need an active listing before you can offer an item for exchange.";
    }

    function updateOfferTypeFields() {
        const type = document.getElementById("tradeOfferType").value;
        const priceFields = document.getElementById("priceOfferFields");
        const tradeFields = document.getElementById("tradeOfferFields");
        const priceInput = document.getElementById("offeredPrice");
        const listingSelect = document.getElementById("offeredListing");
        const isTrade = type === "trade";
        priceFields.hidden = isTrade;
        tradeFields.hidden = !isTrade;
        priceInput.required = !isTrade;
        listingSelect.required = isTrade;
    }

    async function openOffer(product) {
        const dialog = document.getElementById("tradeOfferDialog");
        if (!dialog || !product || !product.productId ||
            !product.productName || !product.sellerUsername) {
            return false;
        }
        if (!currentUser) {
            window.location.href = "login.php";
            return false;
        }
        if (product.sellerUsername.toLowerCase() === currentUser.toLowerCase()) {
            displayPageMessage("You cannot make an offer on your own listing.");
            return false;
        }

        activeProduct = product;
        document.getElementById("tradeOfferProduct").textContent =
            product.productName + " · Asking " + formatPrice(product.productPrice);
        const message = document.getElementById("offerMessage");
        message.value = "Hi! I'm interested in " + product.productName +
            ". Would you consider my offer?";
        document.getElementById("tradeOfferForm").reset();
        message.value = "Hi! I'm interested in " + product.productName +
            ". Would you consider my offer?";
        clearFormError();
        await populateOwnListings();
        updateOfferTypeFields();
        if (typeof dialog.showModal === "function") {
            dialog.showModal();
            return true;
        }
        return false;
    }

    window.CampusMartTradeOffers = { openOffer: openOffer };

    function createAction(label, action, className) {
        const button = document.createElement("button");
        button.type = "button";
        button.className = className || "seller-action";
        button.dataset.offerAction = action;
        button.textContent = label;
        return button;
    }

    function createOfferCard(offer) {
        const card = document.createElement("article");
        card.className = "trade-offer-card";

        const top = document.createElement("div");
        top.className = "trade-offer-card-heading";
        const heading = document.createElement("h3");
        heading.textContent = offer.productName;
        const status = document.createElement("span");
        status.className = "trade-status trade-status-" + offer.status;
        status.textContent = offer.status.charAt(0).toUpperCase() +
            offer.status.slice(1);
        top.append(heading, status);
        card.appendChild(top);

        const details = document.createElement("p");
        const otherUser = offer.fromUsername === currentUser
            ? "@" + offer.toUsername
            : "@" + offer.fromUsername;
        details.textContent = (offer.fromUsername === currentUser
            ? "To " : "From ") + otherUser + " · " +
            (offer.offerType === "trade"
                ? "Trade for " + offer.offeredListingName
                : "Price offer: " + formatPrice(offer.offeredPrice));
        card.appendChild(details);

        const askingPrice = document.createElement("p");
        askingPrice.className = "trade-offer-meta";
        askingPrice.textContent = "Listing price: " + formatPrice(offer.productPrice);
        card.appendChild(askingPrice);

        if (offer.message) {
            const note = document.createElement("p");
            note.className = "trade-offer-message";
            note.textContent = "“" + offer.message + "”";
            card.appendChild(note);
        }

        const date = document.createElement("time");
        date.className = "trade-offer-meta";
        date.dateTime = offer.createdAt;
        date.textContent = new Date(offer.createdAt).toLocaleString();
        card.appendChild(date);

        const actions = document.createElement("div");
        actions.className = "trade-offer-actions";
        if (offer.status === "pending" && offer.toUsername === currentUser) {
            const accept = createAction("Accept", "accept");
            accept.dataset.offerId = offer.id;
            const decline = createAction("Decline", "decline", "trade-decline");
            decline.dataset.offerId = offer.id;
            actions.append(accept, decline);
        }
        if (offer.status === "accepted") {
            const discuss = createAction("Discuss / arrange meetup", "discuss");
            discuss.dataset.offerId = offer.id;
            actions.appendChild(discuss);
            if (!offer.completedBy.includes(currentUser)) {
                const complete = createAction("Confirm exchange", "complete");
                complete.dataset.offerId = offer.id;
                actions.appendChild(complete);
            } else {
                const confirmation = document.createElement("span");
                confirmation.className = "trade-offer-meta";
                confirmation.textContent = "You confirmed the exchange.";
                actions.appendChild(confirmation);
            }
        }
        if (actions.childElementCount) {
            card.appendChild(actions);
        }
        return card;
    }

    function offersForFilter(offers) {
        if (selectedFilter === "received") {
            return offers.filter(offer => offer.toUsername === currentUser &&
                ["pending", "declined"].includes(offer.status));
        }
        if (selectedFilter === "sent") {
            return offers.filter(offer => offer.fromUsername === currentUser &&
                ["pending", "declined"].includes(offer.status));
        }
        if (selectedFilter === "accepted") {
            return offers.filter(offer => offer.status === "accepted" &&
                [offer.fromUsername, offer.toUsername].includes(currentUser));
        }
        return offers.filter(offer => offer.status === "completed" &&
            [offer.fromUsername, offer.toUsername].includes(currentUser));
    }

    function renderOffers() {
        const list = document.getElementById("tradeOfferList");
        if (!list) {
            return;
        }
        try {
            const offers = offersForFilter(readOffers()).sort((left, right) =>
                new Date(right.createdAt) - new Date(left.createdAt)
            );
            list.replaceChildren();
            offers.forEach(offer => list.appendChild(createOfferCard(offer)));
            document.getElementById("tradeOfferEmpty").hidden = offers.length > 0;
        } catch (error) {
            list.replaceChildren();
            displayPageMessage(error instanceof Error
                ? error.message
                : "Trade offers could not be loaded.");
        }
    }

    function handleOfferAction(button) {
        try {
            const offers = readOffers();
            const offer = offers.find(item => item.id === button.dataset.offerId);
            if (!offer) {
                throw new Error("This offer could not be found.");
            }
            const action = button.dataset.offerAction;
            if (action === "accept" || action === "decline") {
                if (offer.toUsername !== currentUser || offer.status !== "pending") {
                    throw new Error("Only the recipient can respond to a pending offer.");
                }
                offer.status = action === "accept" ? "accepted" : "declined";
            } else if (action === "complete") {
                if (![offer.fromUsername, offer.toUsername].includes(currentUser) ||
                    offer.status !== "accepted") {
                    throw new Error("Only the people in an accepted trade can confirm it.");
                }
                if (!offer.completedBy.includes(currentUser)) {
                    offer.completedBy.push(currentUser);
                }
                if ([offer.fromUsername, offer.toUsername].every(username =>
                    offer.completedBy.includes(username))) {
                    offer.status = "completed";
                }
            } else if (action === "discuss") {
                window.location.href = "messages.php?product=" +
                    encodeURIComponent(offer.productId);
                return;
            }
            writeOffers(offers);
            renderOffers();
        } catch (error) {
            displayPageMessage(error instanceof Error
                ? error.message
                : "The offer could not be updated.");
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        currentUser = window.CampusMartAuth.getCurrentUser();
        if (!currentUser) {
            window.location.replace("login.php");
            return;
        }

        const dialog = document.getElementById("tradeOfferDialog");
        if (dialog) {
            const form = document.getElementById("tradeOfferForm");
            document.getElementById("tradeOfferType")
                .addEventListener("change", updateOfferTypeFields);
            document.getElementById("closeTradeOffer")
                .addEventListener("click", () => dialog.close());
            document.getElementById("cancelTradeOffer")
                .addEventListener("click", () => dialog.close());
            dialog.addEventListener("click", event => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
            form.addEventListener("submit", function (event) {
                event.preventDefault();
                clearFormError();
                if (!activeProduct) {
                    displayFormError("Select a listing before submitting an offer.");
                    return;
                }
                const offerType = document.getElementById("tradeOfferType").value;
                const offer = {
                    id: newOfferId(),
                    fromUsername: currentUser,
                    toUsername: activeProduct.sellerUsername.toLowerCase(),
                    productId: activeProduct.productId,
                    productName: activeProduct.productName,
                    productPrice: Number(activeProduct.productPrice),
                    offerType: offerType,
                    offeredPrice: offerType === "price"
                        ? Number(document.getElementById("offeredPrice").value)
                        : null,
                    offeredListingId: offerType === "trade"
                        ? document.getElementById("offeredListing").value
                        : null,
                    offeredListingName: null,
                    message: document.getElementById("offerMessage").value.trim(),
                    status: "pending",
                    createdAt: new Date().toISOString(),
                    completedBy: []
                };
                if (offerType === "price" &&
                    (!Number.isFinite(offer.offeredPrice) || offer.offeredPrice <= 0)) {
                    displayFormError("Enter a price offer greater than zero.");
                    return;
                }
                if (offerType === "trade") {
                    const listing = ownListings.find(item =>
                        item.id === offer.offeredListingId
                    );
                    if (!listing) {
                        displayFormError("Choose one of your active listings to offer.");
                        return;
                    }
                    offer.offeredListingName = listing.title;
                }
                try {
                    const offers = readOffers();
                    offers.push(offer);
                    writeOffers(offers);
                    dialog.close();
                    form.reset();
                    activeProduct = null;
                    displayPageMessage("Your offer was submitted. You can track it in Trade Offers.");
                } catch (error) {
                    displayFormError(error instanceof Error
                        ? error.message
                        : "Your offer could not be saved.");
                }
            });
        }

        const tabs = document.querySelectorAll(".trade-tab");
        tabs.forEach(function (tab) {
            tab.addEventListener("click", function () {
                selectedFilter = tab.dataset.filter;
                tabs.forEach(item => item.classList.toggle("active", item === tab));
                renderOffers();
            });
        });

        const list = document.getElementById("tradeOfferList");
        if (list) {
            list.addEventListener("click", function (event) {
                const button = event.target.closest("[data-offer-action]");
                if (button) {
                    handleOfferAction(button);
                }
            });
            renderOffers();
        }

        document.querySelectorAll(".nav-link[data-page='Trade Offers']")
            .forEach(link => link.classList.toggle(
                "active",
                window.location.pathname.endsWith("trade-offers.php")
            ));

        const logoutButton = document.getElementById("logoutBtn");
        if (logoutButton) {
            logoutButton.addEventListener("click", async function () {
                if (confirm("Are you sure you want to log out?")) {
                    try {
                        await window.CampusMartAuth.endSession();
                        window.location.href = "login.php";
                    } catch (error) {
                        displayPageMessage(error instanceof Error
                            ? error.message
                            : "Could not log out.");
                    }
                }
            });
        }
        const profileButton = document.getElementById("profileBtn");
        if (profileButton) {
            profileButton.addEventListener("click", function () {
                window.location.href = "profile.php";
            });
        }
        const notificationButton = document.getElementById("notificationBtn");
        if (notificationButton) {
            notificationButton.addEventListener("click", function () {
                const dot = document.querySelector(".notification-dot");
                if (dot) {
                    dot.classList.remove("visible");
                }
                displayPageMessage("Trade updates appear in your Trade Offers page.");
            });
        }
    });
})();
