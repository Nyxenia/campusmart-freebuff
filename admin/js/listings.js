document.addEventListener("DOMContentLoaded", () => {
    const body = document.getElementById("allListings");
    const status = document.getElementById("adminStatus");
    const searchInput = document.getElementById("adminSearch");
    let items = [];
    let searchTerm = "";

    const escapeHtml = value => String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    })[character]);

    function showStatus(message, isError = false) {
        status.textContent = message;
        status.hidden = false;
        status.classList.toggle("error", isError);
    }

    function filterListings() {
        body.querySelectorAll("tr").forEach(row => {
            row.hidden = !row.textContent.toLowerCase().includes(searchTerm);
        });
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            credentials: "same-origin",
            ...options,
            headers: {
                ...(options.body ? { "Content-Type": "application/json" } : {}),
                ...(options.headers || {})
            }
        });
        const result = await response.json();
        if (response.status === 401) {
            window.location.replace("../../user/userphp/login.php");
            throw new Error("Please log in as an administrator.");
        }
        if (!response.ok) throw new Error(result.error || "The request could not be completed.");
        return result;
    }

    async function loadListings() {
        const result = await request("../../php/api/products.php?scope=admin");
        items = result.products;
        render();
    }

    function render() {
        body.innerHTML = items.map(item => {
            const pending = item.status === "pending";
            return `<tr>
                <td>${escapeHtml(item.name)}</td>
                <td>@${escapeHtml(item.sellerUsername)}</td>
                <td>₱${Number(item.price).toFixed(2)}</td>
                <td>${escapeHtml(item.date || "—")}</td>
                <td><span class="status-pill ${escapeHtml(item.status)}">${escapeHtml(item.status)}</span></td>
                <td>${pending
                    ? `<button class="small-button approve" data-id="${Number(item.id)}" data-status="available">Approve</button> <button class="small-button reject" data-id="${Number(item.id)}" data-status="rejected">Reject</button>`
                    : "—"}</td>
            </tr>`;
        }).join("");
        filterListings();
        document.getElementById("listingsPanelCount").textContent = `${items.length} listings`;
        document.getElementById("listingsEmpty").hidden = items.length > 0;
        document.getElementById("listingNavCount").textContent = items.filter(item => item.status === "pending").length;
    }

    loadListings().catch(error => showStatus(error.message || "Listings could not be loaded.", true));

    body.addEventListener("click", async event => {
        const button = event.target.closest("button[data-id]");
        if (!button) return;
        button.disabled = true;
        status.hidden = true;
        try {
            await request("../../php/api/products.php?action=moderate", {
                method: "POST",
                body: JSON.stringify({ id: Number(button.dataset.id), status: button.dataset.status })
            });
            await loadListings();
            showStatus(`Listing ${button.dataset.status === "available" ? "approved" : "rejected"}.`);
        } catch (error) {
            showStatus(error.message || "The listing could not be updated.", true);
        } finally {
            button.disabled = false;
        }
    });

    searchInput.addEventListener("input", () => {
        searchTerm = searchInput.value.trim().toLowerCase();
        filterListings();
    });
});
