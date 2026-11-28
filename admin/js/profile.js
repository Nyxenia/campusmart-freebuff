document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("adminProfileForm");
    const message = document.getElementById("profileStatus");
    const saveButton = form.querySelector('button[type="submit"]');
    const photoInput = document.getElementById("adminProfilePhoto");
    const profileAvatar = document.getElementById("adminProfileAvatar");
    const headerAvatar = document.getElementById("headerAdminAvatar");
    let current = null;
    let selectedPhoto = "";

    function renderAvatar(target, photo) {
        target.replaceChildren();
        if (photo) {
            const image = document.createElement("img");
            image.src = photo;
            image.alt = "Admin profile photo";
            target.appendChild(image);
        } else {
            const icon = document.createElement("i");
            icon.className = "fa-solid fa-user";
            icon.setAttribute("aria-hidden", "true");
            target.appendChild(icon);
        }
    }

    function resizePhoto(file) {
        return new Promise((resolve, reject) => {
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
            image.addEventListener("load", () => {
                URL.revokeObjectURL(objectUrl);
                const scale = Math.min(1, 400 / Math.max(image.naturalWidth, image.naturalHeight));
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
            image.addEventListener("error", () => {
                URL.revokeObjectURL(objectUrl);
                reject(new Error("The selected file could not be opened as an image."));
            }, { once: true });
            image.src = objectUrl;
        });
    }

    function fill(profile) {
        form.elements.name.value = profile.fullName || "";
        form.elements.email.value = profile.email;
        form.elements.bio.value = profile.bio;
        document.getElementById("headerAdminName").textContent = profile.fullName || "Admin";
        selectedPhoto = profile.profilePhoto || "";
        renderAvatar(profileAvatar, selectedPhoto);
        renderAvatar(headerAvatar, selectedPhoto);
    }

    function showMessage(text, isError = false) {
        message.textContent = text;
        message.hidden = false;
        message.classList.toggle("error", isError);
    }

    async function loadProfile() {
        try {
            current = await window.CampusMartAuth.getProfile();
            if (current.role !== "admin") {
                window.location.replace("../../user/userphp/dashboard.php");
                return;
            }
            fill(current);
        } catch (error) {
            window.location.replace("../../user/userphp/login.php");
        }
    }

    loadProfile();

    photoInput.addEventListener("change", async () => {
        const file = photoInput.files && photoInput.files[0];
        if (!file) return;
        try {
            selectedPhoto = await resizePhoto(file);
            renderAvatar(profileAvatar, selectedPhoto);
            renderAvatar(headerAvatar, selectedPhoto);
            message.hidden = true;
        } catch (error) {
            showMessage(error instanceof Error ? error.message : "Could not load that photo.", true);
        } finally {
            photoInput.value = "";
        }
    });

    document.getElementById("removeAdminPhoto").addEventListener("click", () => {
        selectedPhoto = "";
        renderAvatar(profileAvatar, selectedPhoto);
        renderAvatar(headerAvatar, selectedPhoto);
        message.hidden = true;
    });

    form.addEventListener("submit", async event => {
        event.preventDefault();
        if (!form.reportValidity() || !current) {
            return;
        }

        saveButton.disabled = true;
        try {
            current = await window.CampusMartAuth.updateProfile({
                fullName: form.elements.name.value.trim(),
                username: current.username,
                email: form.elements.email.value.trim(),
                department: current.department || "",
                yearLevel: current.yearLevel || "",
                bio: form.elements.bio.value.trim(),
                profilePhoto: selectedPhoto
            });
            fill(current);
            showMessage("Admin profile saved to your CampusMart account.");
        } catch (error) {
            showMessage(error instanceof Error ? error.message : "The profile could not be saved.", true);
        } finally {
            saveButton.disabled = false;
        }
    });

    document.getElementById("resetAdminProfile").addEventListener("click", () => {
        if (current) fill(current);
        message.hidden = true;
    });
});
