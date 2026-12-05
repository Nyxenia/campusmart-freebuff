(function () {
    "use strict";

    const AUTH_ENDPOINT = "../../php/api/auth.php";
    const PRODUCTS_ENDPOINT = "../../php/api/products.php";
    const CATEGORIES_ENDPOINT = "../../php/api/categories.php";
    const CURRENT_USER_KEY = "campusMart.currentUser";
    const CURRENT_ROLE_KEY = "campusMart.currentRole";
    const CURRENT_ID_KEY = "campusMart.currentId";

    async function request(url, options) {
        const body = options && options.body;
        const isFormData = typeof FormData !== "undefined" && body instanceof FormData;
        const response = await fetch(url, {
            credentials: "same-origin",
            ...options,
            headers: {
                ...(body && !isFormData ? { "Content-Type": "application/json" } : {}),
                ...(options && options.headers ? options.headers : {})
            }
        });
        let result;
        try {
            result = await response.json();
        } catch {
            throw new Error("CampusMart received an invalid response. Open it through the PHP web server.");
        }
        if (!response.ok) {
            const error = new Error(result.error || "The request could not be completed.");
            error.status = response.status;
            throw error;
        }
        return result;
    }

    function cacheUser(user) {
        if (!user) {
            return;
        }
        sessionStorage.setItem(CURRENT_USER_KEY, user.username);
        sessionStorage.setItem(CURRENT_ROLE_KEY, user.role || "student");
        sessionStorage.setItem(CURRENT_ID_KEY, String(user.id));
    }

    function clearCachedUser() {
        sessionStorage.removeItem(CURRENT_USER_KEY);
        sessionStorage.removeItem(CURRENT_ROLE_KEY);
        sessionStorage.removeItem(CURRENT_ID_KEY);
    }

    function toListing(product) {
        const status = product.status === "available" || product.status === "reserved"
            ? "active"
            : product.status;
        const images = Array.isArray(product.images)
            ? product.images.slice(0, 3).map(image => String(image || ""))
            : [
                product.image || "",
                product.image_2 || "",
                product.image_3 || ""
            ];
        while (images.length < 3) {
            images.push("");
        }
        return {
            id: String(product.id),
            title: product.name,
            category: product.category,
            tag: product.tag || "",
            condition: product.condition || "",
            price: Number(product.price),
            priceType: product.priceNote || "Fixed Price",
            date: product.date || "",
            status,
            image: product.image || images.find(Boolean) || "",
            images
        };
    }

    window.CampusMartAuth = {
        async createAccount({ fullName, email, username, password }) {
            const normalizedUsername = String(username || "").trim().toLowerCase();
            const normalizedEmail = String(email || "").trim().toLowerCase();
            const normalizedFullName = String(fullName || "").trim();

            if (!normalizedFullName || normalizedFullName.length > 100) {
                throw new Error("Enter your full name (up to 100 characters).");
            }
            if (!/^[a-z0-9_]{3,24}$/.test(normalizedUsername)) {
                throw new Error("Username must be 3 to 24 characters using letters, numbers, or underscores.");
            }
            if (normalizedEmail.length > 100 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(normalizedEmail)) {
                throw new Error("Enter a valid email address (up to 100 characters).");
            }
            if (typeof password !== "string" || password.length < 8 || password.length > 200) {
                throw new Error("Password must be between 8 and 200 characters.");
            }

            return request(AUTH_ENDPOINT + "?action=signup", {
                method: "POST",
                body: JSON.stringify({
                    fullName: normalizedFullName,
                    email: normalizedEmail,
                    username: normalizedUsername,
                    password
                })
            });
        },

        async authenticate(username, password) {
            const result = await request(AUTH_ENDPOINT + "?action=login", {
                method: "POST",
                body: JSON.stringify({ username, password })
            });
            cacheUser(result.user);
            return result.user;
        },

        getCurrentUser() {
            return sessionStorage.getItem(CURRENT_USER_KEY);
        },

        getCurrentRole() {
            return sessionStorage.getItem(CURRENT_ROLE_KEY);
        },

        async getProfile() {
            const result = await request(AUTH_ENDPOINT + "?action=current");
            if (!result.user) {
                clearCachedUser();
                throw new Error("Please log in to view your profile.");
            }
            cacheUser(result.user);
            return result.user;
        },

        async updateProfile(profile) {
            const result = await request(AUTH_ENDPOINT + "?action=profile", {
                method: "POST",
                body: JSON.stringify(profile)
            });
            cacheUser(result.user);
            return result.user;
        },

        async getCategories() {
            const result = await request(CATEGORIES_ENDPOINT);
            return result.categories;
        },

        async getListings() {
            const result = await request(PRODUCTS_ENDPOINT + "?scope=mine");
            return result.products.map(toListing);
        },

        async saveListing(listing) {
            const imageFiles = Array.isArray(listing.imageFiles) ? listing.imageFiles : [];
            if (typeof File !== "undefined" && imageFiles.some(file => file instanceof File)) {
                const body = new FormData();
                Object.entries(listing).forEach(([key, value]) => {
                    if (
                        !["image", "images", "imageFile", "imageFiles"].includes(key)
                        && value !== undefined
                        && value !== null
                    ) {
                        body.append(key, String(value));
                    }
                });
                imageFiles.forEach((file, index) => {
                    if (file instanceof File) {
                        body.append("image_" + index, file, file.name);
                    }
                });
                const result = await request(PRODUCTS_ENDPOINT, {
                    method: "POST",
                    body
                });
                return toListing(result.product);
            }

            const payload = Object.assign({}, listing);
            delete payload.imageFile;
            delete payload.imageFiles;
            delete payload.image;
            delete payload.images;
            const result = await request(PRODUCTS_ENDPOINT, {
                method: "POST",
                body: JSON.stringify(payload)
            });
            return toListing(result.product);
        },

        async deleteListing(id) {
            await request(PRODUCTS_ENDPOINT, {
                method: "DELETE",
                body: JSON.stringify({ id })
            });
        },

        async endSession() {
            try {
                await request(AUTH_ENDPOINT + "?action=logout", {
                    method: "POST",
                    body: JSON.stringify({})
                });
            } finally {
                clearCachedUser();
            }
        }
    };

    function renderProfileButtons(photo) {
        document.querySelectorAll(".profile-button").forEach(function (button) {
            button.replaceChildren();
            if (photo) {
                const image = document.createElement("img");
                image.src = photo;
                image.alt = "";
                image.style.width = "100%";
                image.style.height = "100%";
                image.style.objectFit = "cover";
                image.style.borderRadius = "50%";
                button.appendChild(image);
            } else {
                const icon = document.createElement("i");
                icon.className = "fa-solid fa-user";
                icon.setAttribute("aria-hidden", "true");
                button.appendChild(icon);
            }
        });
    }

    window.CampusMartProfileHeader = { render: renderProfileButtons };

    document.addEventListener("DOMContentLoaded", async function () {
        if (!document.querySelector(".profile-button") || !window.CampusMartAuth.getCurrentUser()) {
            return;
        }
        try {
            const profile = await window.CampusMartAuth.getProfile();
            renderProfileButtons(profile.profilePhoto || "");
        } catch {
            // Keep the default avatar if the profile cannot be loaded.
        }
    });
}());
