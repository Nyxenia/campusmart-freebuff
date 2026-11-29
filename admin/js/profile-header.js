document.addEventListener("DOMContentLoaded", () => {
    fetch("../../php/api/auth.php?action=current", { credentials: "same-origin" })
        .then(response => response.ok ? response.json() : null)
        .then(result => {
            const profile = result && result.user && result.user.role === "admin"
                ? result.user
                : null;
            if (!profile) return;

            const name = profile.fullName || "Admin";
            document.querySelectorAll(".admin-profile-link .admin-name, #headerAdminName").forEach(element => {
                element.textContent = name;
            });

            document.querySelectorAll(".admin-avatar").forEach(avatar => {
                avatar.replaceChildren();
                if (profile.profilePhoto) {
                    const image = document.createElement("img");
                    image.src = profile.profilePhoto;
                    image.alt = "Admin profile photo";
                    image.style.width = "100%";
                    image.style.height = "100%";
                    image.style.objectFit = "cover";
                    image.style.borderRadius = "50%";
                    avatar.appendChild(image);
                } else {
                    const icon = document.createElement("i");
                    icon.className = "fa-solid fa-user";
                    icon.setAttribute("aria-hidden", "true");
                    avatar.appendChild(icon);
                }
            });
        })
        .catch(() => {
            // Keep the default avatar and name if profile data cannot load.
        });
});
