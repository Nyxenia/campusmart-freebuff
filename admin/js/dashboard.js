document.addEventListener("DOMContentLoaded", () => {
    const status = document.getElementById("adminStatus");
    const searchInput = document.getElementById("adminSearch");
    let searchTerm = "";
    document.getElementById("todayLabel").textContent = new Date().toLocaleDateString([], {
        weekday: "short", month: "short", day: "numeric"
    });

    const escapeHtml = value => String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    })[character]);

    function showError(error) {
        status.textContent = error.message || "Dashboard data could not be loaded.";
        status.hidden = false;
        status.classList.add("error");
    }

    function filterOverview() {
        document.querySelectorAll("tbody tr").forEach(row => {
            row.hidden = !row.textContent.toLowerCase().includes(searchTerm);
        });
    }

    async function loadDashboard() {
        const response = await fetch("../../php/api/admin_dashboard.php", { credentials: "same-origin" });
        const result = await response.json();
        if (response.status === 401) {
            window.location.replace("../../user/userphp/login.php");
            throw new Error("Please log in as an administrator.");
        }
        if (!response.ok) throw new Error(result.error || "Dashboard data could not be loaded.");

        document.getElementById("totalUsers").textContent = result.counts.students;
        document.getElementById("activeItems").textContent = result.counts.activeItems;
        document.getElementById("pendingApprovals").textContent = result.counts.pendingListings;
        document.getElementById("flaggedReports").textContent = result.counts.openReports;
        document.getElementById("listingNavCount").textContent = result.counts.pendingListings;
        document.getElementById("reportNavCount").textContent = result.counts.openReports;

        document.getElementById("overviewListings").innerHTML = result.pendingListings.map(item => `
            <tr><td>${escapeHtml(item.name)}</td><td>@${escapeHtml(item.seller)}</td>
            <td>₱${Number(item.price).toFixed(2)}</td><td><span class="status-pill">Pending</span></td>
            <td><a href="listings.php">Review</a></td></tr>`).join("");

        document.getElementById("overviewStudents").innerHTML = result.recentStudents.map(user => `
            <tr><td>@${escapeHtml(user.username)}</td><td>${escapeHtml(user.email)}</td>
            <td>${escapeHtml(user.department || "Not provided")}</td>
            <td><span class="status-pill ${user.status === "active" ? "active" : "disabled"}">${user.status === "active" ? "Active" : "Suspended"}</span></td>
            <td><a href="students.php">View</a></td></tr>`).join("");

        filterOverview();

        document.getElementById("overviewListingsEmpty")?.toggleAttribute("hidden", result.pendingListings.length > 0);
        document.getElementById("overviewStudentsEmpty")?.toggleAttribute("hidden", result.recentStudents.length > 0);
    }

    loadDashboard().catch(showError);

    searchInput.addEventListener("input", () => {
        searchTerm = searchInput.value.trim().toLowerCase();
        filterOverview();
    });
});
