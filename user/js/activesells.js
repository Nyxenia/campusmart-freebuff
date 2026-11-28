document.addEventListener("DOMContentLoaded", async function () {
    const currentUser = window.CampusMartAuth.getCurrentUser();
    if (!currentUser) {
        window.location.replace("login.php");
        return;
    }

    const addItemView = document.getElementById("addItemView");
    const listingForm = document.getElementById("listingForm");
    const photoInput = document.getElementById("photoInput");
    const photoPreview = document.getElementById("photoPreview");
    const photoCount = document.getElementById("photoCount");
    const pageMessage = document.getElementById("pageMessage");
    const formMessage = document.getElementById("formMessage");
    let editingId = null;
    let selectedPhotos = [];
    let listings;

    function showMessage(element, text) {
        element.textContent = text;
        element.hidden = false;
    }

    function hideMessage(element) {
        element.hidden = true;
        element.textContent = "";
    }

    async function saveListings(nextListings) {
        try {
            for (const nextListing of nextListings) {
                const current = listings.find(entry => entry.id === nextListing.id);
                if (current && ["title", "category", "tag", "condition", "price",
                    "priceType", "date", "status", "image"].every(key =>
                    current[key] === nextListing[key])) {
                    continue;
                }
                const saved = await window.CampusMartAuth.saveListing(nextListing);
                if (current) {
                    nextListing.id = saved.id;
                } else {
                    nextListing.id = saved.id;
                }
            }
            for (const existing of listings) {
                if (!nextListings.some(entry => entry.id === existing.id)) {
                    await window.CampusMartAuth.deleteListing(existing.id);
                }
            }
            listings = await window.CampusMartAuth.getListings();
            return true;
        } catch (error) {
            showMessage(pageMessage, error instanceof Error
                ? error.message
                : "Your listings could not be saved in this browser.");
            return false;
        }
    }

    async function loadListings() {
        try {
            listings = await window.CampusMartAuth.getListings();
        } catch (error) {
            if (error.status === 401) {
                window.location.replace("login.php");
                return false;
            }
            showMessage(pageMessage, error instanceof Error
                ? error.message
                : "Your listings could not be loaded from this browser.");
            return false;
        }
        return true;
    }

    async function loadCategories() {
        const select = document.getElementById("itemCategory");
        const categories = await window.CampusMartAuth.getCategories();
        select.replaceChildren(new Option("Select category", ""));
        categories.forEach(function (category) {
            select.add(new Option(category.name, category.name));
        });
    }

    function makeAction(label, action, isSecondary) {
        const button = document.createElement("button");
        button.type = "button";
        button.className = "listing-action" +
            (isSecondary ? " danger-action" : "");
        button.dataset.action = action;
        button.textContent = label;
        return button;
    }

    function createListingCard(listing) {
        const card = document.createElement("article");
        card.className = "seller-listing-card";

        const imageFrame = document.createElement("div");
        imageFrame.className = "seller-listing-image";
        if (listing.image) {
            const image = document.createElement("img");
            image.src = listing.image;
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
        card.appendChild(imageFrame);

        const info = document.createElement("div");
        info.className = "seller-listing-info";

        const name = document.createElement("h3");
        name.className = "seller-listing-name";
        name.textContent = listing.title || "Untitled draft";
        info.appendChild(name);

        const category = document.createElement("div");
        category.className = "listing-meta";
        category.textContent = "Category: " + (listing.category || "Not selected");
        info.appendChild(category);

        const condition = document.createElement("div");
        condition.className = "listing-meta";
        condition.textContent = "Condition: " + (listing.condition || "Not selected");
        info.appendChild(condition);

        const price = document.createElement("div");
        price.className = "listing-meta listing-price";
        price.textContent = "Price: ₱" +
            Number(listing.price || 0).toLocaleString("en-PH", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        info.appendChild(price);

        const details = document.createElement("div");
        details.className = "listing-meta listing-details";
        if (listing.status === "active") {
            details.textContent = "Date Posted: " + (listing.date || "Today") +
                (listing.buyer ? " · Buyer: " + listing.buyer : "");
        } else if (listing.status === "pending") {
            details.textContent = "Submitted for admin review · " + (listing.date || "Today");
        } else if (listing.status === "sold") {
            details.textContent = "Date Posted: " + (listing.date || "—") +
                " · Views: " + (listing.views || 0) +
                " · Active Chats: " + (listing.activeChats || 0);
        } else {
            details.textContent = "Draft · Not published";
        }
        info.appendChild(details);

        const status = document.createElement("div");
        status.className = "listing-meta listing-status";
        const statusIcon = document.createElement("i");
        statusIcon.className = "fa-solid fa-circle status-dot status-" + listing.status;
        statusIcon.setAttribute("aria-hidden", "true");
        status.append("Status: [ ", statusIcon, " " +
            listing.status.charAt(0).toUpperCase() + listing.status.slice(1) + " ]");
        info.appendChild(status);

        const actions = document.createElement("div");
        actions.className = "listing-card-actions";
        if (listing.status === "active") {
            actions.appendChild(makeAction("View Chat", "chat"));
            actions.appendChild(makeAction("Leave Review for Buyer", "review"));
            actions.appendChild(makeAction("Edit Listing", "edit", true));
            actions.appendChild(makeAction("Mark as Sold", "mark-sold"));
        } else if (listing.status === "sold") {
            actions.appendChild(makeAction("Edit Listing", "edit", true));
            actions.appendChild(makeAction("Mark as Active", "mark-active"));
        } else if (listing.status === "pending") {
            actions.appendChild(makeAction("Edit Listing", "edit", true));
        } else {
            actions.appendChild(makeAction(
                listing.status === "rejected" ? "Edit & Resubmit" : "Edit Draft",
                "edit"
            ));
            actions.appendChild(makeAction(
                listing.status === "rejected" ? "Resubmit Listing" : "Publish Listing",
                "publish"
            ));
        }
        actions.appendChild(makeAction("Delete", "delete", true));
        info.appendChild(actions);
        card.appendChild(info);
        card.dataset.listingId = listing.id;
        return card;
    }

    function renderListings() {
        const groups = [
            { status: "active", container: "activeListingCards", count: "activeCount", empty: "activeEmpty" },
            { status: "sold", container: "soldListingCards", count: "soldCount", empty: "soldEmpty" },
            { status: "draft", container: "draftListingCards", count: "draftCount", empty: "draftEmpty" }
        ];

        groups.forEach(function (group) {
            const entries = listings.filter(function (listing) {
                if (group.status === "active") {
                    return ["active", "pending"].includes(listing.status);
                }
                if (group.status === "draft") {
                    return ["draft", "rejected"].includes(listing.status);
                }
                return listing.status === group.status;
            });
            const container = document.getElementById(group.container);
            container.replaceChildren();
            entries.forEach(function (listing) {
                container.appendChild(createListingCard(listing));
            });
            document.getElementById(group.count).textContent = String(entries.length);
            document.getElementById(group.empty).hidden = entries.length > 0;
        });
    }

    function showForm(listing) {
        hideMessage(pageMessage);
        hideMessage(formMessage);
        addItemView.showModal();
        listingForm.reset();
        selectedPhotos = [];
        photoInput.value = "";
        renderPhotoPreview();
        editingId = listing ? listing.id : null;
        document.getElementById("submitButtonText").textContent =
            listing ? "Save Changes" : "Add New Item";

        if (listing) {
            document.getElementById("itemTitle").value = listing.title || "";
            document.getElementById("itemCategory").value = listing.category || "";
            document.getElementById("itemTag").value = listing.tag || "";
            document.getElementById("itemPrice").value = listing.price || "";
            const condition = listing.condition;
            const priceType = listing.priceType;
            listingForm.querySelectorAll('input[name="condition"]').forEach(function (input) {
                input.checked = input.value === condition;
            });
            listingForm.querySelectorAll('input[name="priceType"]').forEach(function (input) {
                input.checked = input.value === priceType;
            });
            if (listing.image && listing.image.startsWith("data:image/")) {
                selectedPhotos = [listing.image];
                renderPhotoPreview();
            }
        }
    }

    function closeForm() {
        hideMessage(formMessage);
        if (addItemView.open) {
            addItemView.close();
        }
        listingForm.reset();
        selectedPhotos = [];
        photoInput.value = "";
        editingId = null;
    }

    function renderPhotoPreview() {
        photoPreview.replaceChildren();
        for (let index = 0; index < 3; index++) {
            const tile = document.createElement("button");
            tile.type = "button";
            tile.className = "photo-upload-tile";
            tile.setAttribute("aria-label", index === 0
                ? "Choose cover photo"
                : "Choose photo " + (index + 1));
            const preview = document.createElement("span");
            preview.className = "photo-preview";

            if (selectedPhotos[index]) {
                const image = document.createElement("img");
                image.src = selectedPhotos[index];
                image.alt = index === 0 ? "Cover photo preview" : "Photo " + (index + 1) + " preview";
                preview.appendChild(image);
            } else {
                const icon = document.createElement("i");
                icon.className = "fa-solid fa-plus";
                icon.setAttribute("aria-hidden", "true");
                preview.append(
                    icon,
                    document.createTextNode(index === 0 ? " Cover" : " Photo " + (index + 1))
                );
            }
            tile.appendChild(preview);
            photoPreview.appendChild(tile);
        }
        photoCount.textContent = selectedPhotos.length
            ? selectedPhotos.length + " of 5 photos selected. The first is the cover."
            : "Choose up to 5 item photos.";
    }

    function readPhoto(file) {
        return new Promise(function (resolve, reject) {
            if (!file.type.startsWith("image/")) {
                reject(new Error("Choose an image file."));
                return;
            }
            if (file.size > 3500000) {
                reject(new Error("Choose a photo smaller than 3.5 MB."));
                return;
            }
            const reader = new FileReader();
            reader.addEventListener("load", function () {
                if (typeof reader.result !== "string") {
                    reject(new Error("A selected photo could not be read."));
                    return;
                }
                resolve(reader.result);
            });
            reader.addEventListener("error", function () {
                reject(new Error("A selected photo could not be read."));
            });
            reader.readAsDataURL(file);
        });
    }

    function collectFormData(status) {
        const formData = new FormData(listingForm);
        const existing = editingId
            ? listings.find(function (listing) {
                return listing.id === editingId;
            })
            : null;
        const priceValue = String(formData.get("price") || "");

        return {
            id: editingId || "listing-" + Date.now() + "-" + Math.random().toString(36).slice(2, 8),
            title: String(formData.get("title") || "").trim(),
            category: String(formData.get("category") || ""),
            tag: String(formData.get("tag") || "").trim(),
            condition: String(formData.get("condition") || ""),
            price: Number(priceValue),
            priceType: String(formData.get("priceType") || ""),
            date: existing && existing.date
                ? existing.date
                : new Date().toLocaleDateString("en-US", {
                    month: "short",
                    day: "2-digit",
                    year: "numeric"
                }),
            status: status,
            image: selectedPhotos[0] || (existing && existing.image) || "",
            buyer: existing && existing.buyer,
            views: existing && existing.views,
            activeChats: existing && existing.activeChats
        };
    }

    async function saveListing(status) {
        const listing = collectFormData(status);
        const nextListings = listings.slice();
        if (editingId) {
            const oldListing = nextListings.findIndex(entry => entry.id === editingId);
            if (oldListing === -1) {
                showMessage(formMessage, "That listing could not be found. Return to your listings and try again.");
                return;
            }
            nextListings[oldListing] = listing;
        } else {
            nextListings.unshift(listing);
        }
        if (!await saveListings(nextListings)) {
            return;
        }
        closeForm();
        renderListings();
        showMessage(pageMessage, status === "draft"
            ? "Your draft has been saved."
            : "Your item has been submitted for admin review.");
    }

    async function changeListing(id, action) {
        const currentListing = listings.find(function (entry) {
            return entry.id === id;
        });
        if (!currentListing) {
            showMessage(pageMessage, "That listing could not be found.");
            return;
        }

        if (action === "chat") {
            window.location.href = "messages.php?sellerProduct=" +
                encodeURIComponent(currentListing.id);
            return;
        }
        if (action === "review") {
            showMessage(pageMessage, "Buyer reviews will be available when completed orders are connected.");
            return;
        }
        if (action === "edit") {
            showForm(currentListing);
            return;
        }

        const nextListings = listings.map(entry => Object.assign({}, entry));
        const listing = nextListings.find(entry => entry.id === id);
        if (action === "delete") {
            if (!confirm("Delete \"" + (currentListing.title || "this draft") + "\"? This cannot be undone.")) {
                return;
            }
            const remainingListings = nextListings.filter(entry => entry.id !== id);
            if (await saveListings(remainingListings)) {
                renderListings();
                showMessage(pageMessage, "The listing was deleted.");
            }
            return;
        } else if (action === "mark-sold") {
            listing.status = "sold";
        } else if (action === "mark-active") {
            listing.status = "active";
        } else if (action === "publish") {
            showForm(listing);
            return;
        }

        if (await saveListings(nextListings)) {
            renderListings();
            showMessage(pageMessage, listing.status === "sold"
                ? "The listing was marked as sold."
                : "The listing was submitted for admin review.");
        }
    }

    try {
        await loadCategories();
    } catch (error) {
        showMessage(pageMessage, error instanceof Error
            ? error.message
            : "Categories could not be loaded from the database.");
        return;
    }

    if (!await loadListings()) {
        return;
    }
    renderListings();

    document.getElementById("openAddItem").addEventListener("click", function () {
        showForm(null);
    });

    document.getElementById("backToListings").addEventListener("click", closeForm);
    addItemView.addEventListener("click", function (event) {
        if (event.target === addItemView) {
            closeForm();
        }
    });
    listingForm.addEventListener("submit", async function (event) {
        event.preventDefault();
        if (!listingForm.reportValidity()) {
            return;
        }
        await saveListing("active");
    });

    document.getElementById("saveDraftButton").addEventListener("click", async function () {
        await saveListing("draft");
    });

    document.getElementById("itemPrice").addEventListener("input", function (event) {
        const input = event.currentTarget;
        const cursorPosition = input.selectionStart;
        const beforeCursor = input.value.slice(0, cursorPosition);
        const sanitized = input.value
            .replace(/[^0-9.]/g, "")
            .replace(/(\..*)\./g, "$1")
            .replace(/^(\d*\.\d{0,2}).*$/, "$1");

        if (input.value !== sanitized) {
            const sanitizedBeforeCursor = beforeCursor
                .replace(/[^0-9.]/g, "")
                .replace(/(\..*)\./g, "$1")
                .replace(/^(\d*\.\d{0,2}).*$/, "$1");
            input.value = sanitized;
            input.setSelectionRange(
                sanitizedBeforeCursor.length,
                sanitizedBeforeCursor.length
            );
        }
    });

    photoPreview.addEventListener("click", function (event) {
        if (event.target.closest(".photo-upload-tile")) {
            photoInput.click();
        }
    });

    photoPreview.addEventListener("dragover", function (event) {
        event.preventDefault();
        photoPreview.parentElement.classList.add("drag-over");
    });

    photoPreview.addEventListener("dragleave", function (event) {
        if (!photoPreview.contains(event.relatedTarget)) {
            photoPreview.parentElement.classList.remove("drag-over");
        }
    });

    photoPreview.addEventListener("drop", function (event) {
        event.preventDefault();
        photoPreview.parentElement.classList.remove("drag-over");
        if (!event.dataTransfer) {
            showMessage(formMessage, "Dropped photos could not be accessed.");
            return;
        }
        const transfer = new DataTransfer();
        Array.from(event.dataTransfer.files).forEach(function (file) {
            transfer.items.add(file);
        });
        photoInput.files = transfer.files;
        photoInput.dispatchEvent(new Event("change", { bubbles: true }));
    });

    photoInput.addEventListener("change", async function () {
        const files = Array.from(photoInput.files || []);
        if (files.length > 5) {
            photoInput.value = "";
            showMessage(formMessage, "Choose no more than 5 photos.");
            return;
        }
        if (files.some(function (file) {
            return !file.type.startsWith("image/");
        })) {
            photoInput.value = "";
            showMessage(formMessage, "Only image files can be uploaded.");
            return;
        }
        if (files.some(function (file) {
            return file.size > 1024 * 1024;
        })) {
            photoInput.value = "";
            showMessage(formMessage, "Each photo must be 1 MB or smaller so it can be saved with your listing.");
            return;
        }
        if (files.reduce(function (total, file) {
            return total + file.size;
        }, 0) > 2 * 1024 * 1024) {
            photoInput.value = "";
            showMessage(formMessage, "The combined photo size must be 2 MB or smaller.");
            return;
        }

        try {
            selectedPhotos = await Promise.all(files.map(readPhoto));
            hideMessage(formMessage);
            renderPhotoPreview();
        } catch (error) {
            showMessage(formMessage, error.message);
        }
    });

    document.querySelectorAll(".listing-card-list").forEach(function (container) {
        container.addEventListener("click", function (event) {
            const button = event.target.closest("button[data-action]");
            if (!button) {
                return;
            }
            const card = button.closest(".seller-listing-card");
            if (card) {
                changeListing(card.dataset.listingId, button.dataset.action);
            }
        });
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
                showMessage(pageMessage, "Your messages will be available when seller messaging is connected.");
            }
        });
    });

    function notifyUnavailable() {
        showMessage(
            addItemView.open ? formMessage : pageMessage,
            "You have no new notifications."
        );
    }

    document.getElementById("notificationBtn").addEventListener("click", notifyUnavailable);
    document.getElementById("formNotificationBtn").addEventListener("click", notifyUnavailable);
    document.getElementById("profileBtn").addEventListener("click", function () {
        window.location.href = "profile.php";
    });
    document.getElementById("formProfileBtn").addEventListener("click", function () {
        window.location.href = "profile.php";
    });

    document.getElementById("logoutBtn").addEventListener("click", async function () {
        if (confirm("Are you sure you want to log out?")) {
            try {
                await window.CampusMartAuth.endSession();
                window.location.href = "login.php";
            } catch (error) {
                showMessage(pageMessage, error instanceof Error ? error.message : "Could not log out.");
            }
        }
    });
});
