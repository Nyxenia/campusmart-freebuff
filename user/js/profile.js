document.addEventListener("DOMContentLoaded", async function () {
    const pageMessage = document.getElementById("pageMessage");
    const profileForm = document.getElementById("profileForm");
    const profileAvatar = document.getElementById("profileAvatar");
    const profileHandle = document.getElementById("profileHandle");
    const photoInput = document.getElementById("profilePhoto");
    const bioInput = document.getElementById("profileBio");
    const bioCount = document.getElementById("bioCount");
    let originalProfile;
    let selectedPhoto = "";

    function showMessage(text) {
        pageMessage.textContent = text;
        pageMessage.hidden = false;
    }

    function renderAvatar(photo) {
        profileAvatar.replaceChildren();
        if (photo) {
            const image = document.createElement("img");
            image.src = photo;
            image.alt = "Profile photo";
            profileAvatar.appendChild(image);
        } else {
            const icon = document.createElement("i");
            icon.className = "fa-solid fa-user";
            icon.setAttribute("aria-hidden", "true");
            profileAvatar.appendChild(icon);
        }
        window.CampusMartProfileHeader?.render(photo);
    }

    function fillForm(profile) {
        profileForm.elements.username.value = profile.username;
        profileForm.elements.email.value = profile.email;
        profileForm.elements.department.value = profile.department || "";
        profileForm.elements.yearLevel.value = profile.yearLevel || "";
        bioInput.value = profile.bio || "";
        bioCount.textContent = String(bioInput.value.length);
        selectedPhoto = profile.profilePhoto || "";
        renderAvatar(selectedPhoto);
        profileHandle.textContent = "@" + profile.username;
    }

    function resizePhoto(file) {
        return new Promise(function (resolve, reject) {
            if (!file.type.startsWith("image/")) {
                reject(new Error("Choose an image file."));
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                reject(new Error("Choose a photo smaller than 5 MB."));
                return;
            }
            const objectUrl = URL.createObjectURL(file);
            const image = new Image();
            image.addEventListener("load", function () {
                URL.revokeObjectURL(objectUrl);
                const maxSide = 400;
                const scale = Math.min(1, maxSide / Math.max(image.naturalWidth, image.naturalHeight));
                const canvas = document.createElement("canvas");
                canvas.width = Math.max(1, Math.round(image.naturalWidth * scale));
                canvas.height = Math.max(1, Math.round(image.naturalHeight * scale));
                const context = canvas.getContext("2d");
                if (!context) {
                    reject(new Error("This browser could not process the selected photo."));
                    return;
                }
                context.drawImage(image, 0, 0, canvas.width, canvas.height);
                try {
                    resolve(canvas.toDataURL("image/jpeg", 0.82));
                } catch {
                    reject(new Error("The selected photo could not be processed."));
                }
            }, { once: true });
            image.addEventListener("error", function () {
                URL.revokeObjectURL(objectUrl);
                reject(new Error("The selected file could not be opened as an image."));
            }, { once: true });
            image.src = objectUrl;
        });
    }

    try {
        if (!window.CampusMartAuth.getCurrentUser()) {
            window.location.replace("login.php");
            return;
        }
        if (window.CampusMartAuth.getCurrentRole() === "admin") {
            window.location.replace("../../admin/adminphp/profile.php");
            return;
        }
        originalProfile = await window.CampusMartAuth.getProfile();
        fillForm(originalProfile);
    } catch (error) {
        showMessage(error instanceof Error ? error.message : "Could not load your profile.");
        profileForm.hidden = true;
        return;
    }

    photoInput.addEventListener("change", async function () {
        const file = photoInput.files && photoInput.files[0];
        if (!file) {
            return;
        }
        try {
            selectedPhoto = await resizePhoto(file);
            renderAvatar(selectedPhoto);
            pageMessage.hidden = true;
        } catch (error) {
            showMessage(error instanceof Error ? error.message : "Could not load that photo.");
        } finally {
            photoInput.value = "";
        }
    });

    document.getElementById("removePhotoButton").addEventListener("click", function () {
        selectedPhoto = "";
        renderAvatar("");
    });

    bioInput.addEventListener("input", function () {
        bioCount.textContent = String(bioInput.value.length);
    });

    profileForm.addEventListener("submit", async function (event) {
        event.preventDefault();
        if (!profileForm.reportValidity()) {
            return;
        }
        try {
            originalProfile = await window.CampusMartAuth.updateProfile({
                username: profileForm.elements.username.value,
                email: profileForm.elements.email.value,
                department: profileForm.elements.department.value,
                yearLevel: profileForm.elements.yearLevel.value,
                bio: bioInput.value,
                profilePhoto: selectedPhoto
            });
            fillForm(originalProfile);
            showMessage("Your profile has been saved.");
        } catch (error) {
            showMessage(error instanceof Error ? error.message : "Your profile could not be saved.");
        }
    });

    document.getElementById("cancelProfileButton").addEventListener("click", function () {
        fillForm(originalProfile);
        pageMessage.hidden = true;
    });

    document.querySelectorAll(".nav-link").forEach(function (link) {
        const destinations = {
            "Dashboard": "dashboard.php",
            "Categories": "categories.php",
            "Active Sells/Selling": "activesells.php",
            "Favorites/Saved": "favorites.php",
            "Messages": "messages.php"
        };
        link.addEventListener("click", function () {
            if (destinations[link.dataset.page]) {
                window.location.href = destinations[link.dataset.page];
            }
        });
    });

    document.getElementById("notificationBtn").addEventListener("click", function () {
        document.querySelector(".notification-dot").classList.remove("visible");
        showMessage("You have no new notifications.");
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
