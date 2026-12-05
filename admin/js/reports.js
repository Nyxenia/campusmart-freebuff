document.addEventListener("DOMContentLoaded", () => {
    const list = document.getElementById("reportList");
    const message = document.getElementById("adminStatus");
    const searchInput = document.getElementById("adminSearch");
    let reports = [];
    let searchTerm = "";

    const escapeHtml = value => String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    })[character]);

    function showMessage(text, isError = false) {
        message.textContent = text;
        message.hidden = false;
        message.classList.toggle("error", isError);
    }

    function filterReports() {
        list.querySelectorAll(".report-card").forEach(card => {
            card.hidden = !card.textContent.toLowerCase().includes(searchTerm);
        });
    }

    async function request(options = {}) {
        const response = await fetch("../../php/api/safety_reports.php", {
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

    async function loadReports() {
        const result = await request();
        reports = result.reports;
        render();
    }

    function render() {
        list.innerHTML = reports.map(report => `<article class="report-card">
            <div><h3>${escapeHtml(report.target)}</h3>
                <p>${escapeHtml(report.details)}</p>
                <div class="report-meta"><span>${escapeHtml(report.reason)}</span>
                    <span>Reported by @${escapeHtml(report.reporter)}</span>
                    <span>Seller ${report.sellerUsername ? `@${escapeHtml(report.sellerUsername)}` : "unknown"}</span>
                    <span>${escapeHtml(report.createdAt)}</span>
                </div>
            </div>
            <div class="action-group">
                ${report.productId ? `<button class="small-button reject" type="button" data-remove-listing="${Number(report.id)}">Remove listing</button>` : ""}
                <button class="small-button approve" type="button" data-id="${Number(report.id)}" data-status="resolved">Resolve</button>
                <button class="small-button reject" type="button" data-id="${Number(report.id)}" data-status="dismissed">Dismiss</button>
            </div>
        </article>`).join("");
        filterReports();
        document.getElementById("reportsPanelCount").textContent = `${reports.length} open reports`;
        document.getElementById("reportsEmpty").hidden = reports.length > 0;
        document.getElementById("reportNavCount").textContent = reports.length;
    }

    loadReports().catch(error => showMessage(error.message || "Reports could not be loaded.", true));

    list.addEventListener("click", async event => {
        const removeButton = event.target.closest("button[data-remove-listing]");
        if (removeButton) {
            const reportId = Number(removeButton.dataset.removeListing);
            const report = reports.find(entry => entry.id === reportId);
            if (!report || !report.productId) return;
            if (!window.confirm(
                `Remove "${report.target}" and resolve its report? This also deletes conversations for that listing.`
            )) return;

            removeButton.disabled = true;
            message.hidden = true;
            try {
                await request({
                    method: "POST",
                    body: JSON.stringify({ action: "remove", id: reportId })
                });
                await loadReports();
                showMessage("The listing was removed and its report resolved.");
            } catch (error) {
                showMessage(error.message || "The listing could not be removed.", true);
            } finally {
                removeButton.disabled = false;
            }
            return;
        }

        const button = event.target.closest("button[data-id]");
        if (!button) return;
        button.disabled = true;
        message.hidden = true;
        const outcome = button.dataset.status;
        try {
            await request({
                method: "POST",
                body: JSON.stringify({ action: "resolve", id: Number(button.dataset.id), status: outcome })
            });
            await loadReports();
            showMessage(outcome === "resolved" ? "Report resolved." : "Report dismissed.");
        } catch (error) {
            showMessage(error.message || "The report could not be updated.", true);
        } finally {
            button.disabled = false;
        }
    });

    searchInput.addEventListener("input", () => {
        searchTerm = searchInput.value.trim().toLowerCase();
        filterReports();
    });
});
