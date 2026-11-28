document.addEventListener("DOMContentLoaded", function () {
    const messagesLink = document.querySelector('[data-page="Messages"], .sidebar-menu a[href="messages.php"]');
    if (!messagesLink) return;

    let unreadTotal = 0;
    let badge = messagesLink.querySelector(".message-unread-badge");
    if (!badge) {
        badge = document.createElement("span");
        badge.className = "message-unread-badge";
        badge.hidden = true;
        messagesLink.appendChild(badge);
    }

    async function refreshUnreadCount() {
        try {
            const response = await fetch("../../php/api/messages.php?action=list", {
                credentials: "same-origin",
                headers: { Accept: "application/json" }
            });
            if (!response.ok) return;
            const result = await response.json();
            unreadTotal = (result.conversations || []).reduce(
                (total, conversation) => total + Number(conversation.unreadCount || 0),
                0
            );

            badge.textContent = unreadTotal > 99 ? "99+" : String(unreadTotal);
            badge.hidden = unreadTotal === 0;
            const label = unreadTotal > 0
                ? "Messages, " + unreadTotal + " unread"
                : "Messages";
            messagesLink.setAttribute("aria-label", label);

            const notificationDot = document.querySelector("#notificationBtn .notification-dot");
            if (notificationDot) {
                notificationDot.classList.toggle("visible", unreadTotal > 0);
            }
            const notificationButton = document.getElementById("notificationBtn");
            if (notificationButton) {
                notificationButton.setAttribute("aria-label", unreadTotal > 0
                    ? "Notifications, " + unreadTotal + " unread messages"
                    : "Notifications");
            }
        } catch {
            // Keep the page usable when chat polling is temporarily unavailable.
        }
    }

    document.addEventListener("click", function (event) {
        if (unreadTotal > 0 && event.target.closest("#notificationBtn")) {
            window.location.href = "messages.php";
        }
    });

    refreshUnreadCount();
    window.setInterval(refreshUnreadCount, 5000);
});
