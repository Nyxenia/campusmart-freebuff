document.addEventListener("DOMContentLoaded", async function () {
    const logoutButton = document.getElementById("adminSettingsLogout");
    const message = document.getElementById("adminSettingsMessage");
    const roleNotice = document.getElementById("adminSettingsRoleNotice");

    if (new URLSearchParams(window.location.search).get("from") === "marketplace") {
        roleNotice.hidden = false;
    }

    try {
        const profile = await window.CampusMartAuth.getProfile();
        if (profile.role !== "admin") {
            window.location.replace("../../user/userphp/dashboard.php");
            return;
        }
    } catch (error) {
        window.location.replace("../../user/userphp/login.php");
        return;
    }

    logoutButton.addEventListener("click", async function () {
        logoutButton.disabled = true;
        try {
            await window.CampusMartAuth.endSession();
            window.location.replace("../../user/userphp/login.php");
        } catch (error) {
            message.textContent = error instanceof Error ? error.message : "Could not log out.";
            message.hidden = false;
            logoutButton.disabled = false;
        }
    });
});
