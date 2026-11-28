document.addEventListener("DOMContentLoaded", async function () {
    const logoutButton = document.getElementById("settingsLogout");
    const message = document.getElementById("settingsMessage");

    try {
        const profile = await window.CampusMartAuth.getProfile();
        if (profile.role === "admin") {
            window.location.replace("../../admin/adminphp/settings.php?from=marketplace");
            return;
        }
    } catch (error) {
        window.location.replace("login.php");
        return;
    }

    logoutButton.addEventListener("click", async function () {
        logoutButton.disabled = true;
        try {
            await window.CampusMartAuth.endSession();
            window.location.replace("login.php");
        } catch (error) {
            message.textContent = error instanceof Error ? error.message : "Could not log out.";
            message.hidden = false;
            logoutButton.disabled = false;
        }
    });
});
