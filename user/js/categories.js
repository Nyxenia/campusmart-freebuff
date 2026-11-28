document.addEventListener("DOMContentLoaded", async function () {
    let currentUser;
    try {
        currentUser = await window.CampusMartAuth.getCurrentUser();
    } catch (error) {
        const status = document.getElementById("pageMessage");
        status.textContent = error instanceof Error ? error.message : "Could not verify your account.";
        status.hidden = false;
        return;
    }
    if (!currentUser) {
        window.location.replace("login.php");
        return;
    }

    const searchInput = document.getElementById("categorySearch");
    const categoryCards = Array.from(
        document.querySelectorAll(".category-hub-card")
    );
    const departmentCards = Array.from(
        document.querySelectorAll(".department-hub-card")
    );
    const noResults = document.getElementById("categoryNoResults");
    const pageMessage = document.getElementById("pageMessage");

    function filterHubs() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        categoryCards.concat(departmentCards).forEach(function (card) {
            const searchText = (
                card.dataset.search + " " + card.textContent
            ).toLowerCase();
            card.hidden = !searchText.includes(searchTerm);

            if (!card.hidden) {
                visibleCount++;
            }
        });

        noResults.hidden = visibleCount > 0;
    }

    function showMessage(message) {
        pageMessage.textContent = message;
        pageMessage.hidden = false;
    }

    searchInput.addEventListener("input", filterHubs);

    categoryCards.forEach(function (card) {
        card.addEventListener("click", function () {
            const params = new URLSearchParams({
                category: card.dataset.category
            });
            window.location.href = "dashboard.php?" + params.toString();
        });
    });

    departmentCards.forEach(function (card) {
        card.addEventListener("click", function () {
            const params = new URLSearchParams({
                department: card.dataset.department
            });
            window.location.href = "dashboard.php?" + params.toString();
        });
    });

    document.querySelectorAll(".nav-link").forEach(function (link) {
        link.addEventListener("click", function () {
            const page = link.dataset.page;

            if (page === "Dashboard") {
                window.location.href = "dashboard.php";
            } else if (page === "Active Sells/Selling") {
                window.location.href = "activesells.php";
            } else if (page === "Favorites/Saved") {
                window.location.href = "favorites.php";
            } else if (page === "Messages") {
                window.location.href = "messages.php";
            } else if (page !== "Categories") {
                showMessage(
                    page + " will be available when that section is connected."
                );
            }
        });
    });

    document.getElementById("notificationBtn")
        .addEventListener("click", function () {
            document.querySelector(".notification-dot")
                .classList.remove("visible");
            showMessage("You have no new notifications.");
        });

    document.getElementById("profileBtn")
        .addEventListener("click", function () {
            window.location.href = "profile.php";
        });

    document.getElementById("logoutBtn")
        .addEventListener("click", async function () {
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