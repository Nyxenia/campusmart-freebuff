document.addEventListener("DOMContentLoaded", () => {
    const grid = document.getElementById("promoGrid");
    const dialog = document.getElementById("promoDialog");
    const form = document.getElementById("promoForm");
    const message = document.getElementById("adminStatus");
    const searchInput = document.getElementById("adminSearch");
    const emptyState = document.getElementById("promosEmpty");
    const noResults = document.getElementById("promosNoResults");
    let promotions = [];
    let searchTerm = "";

    const escapeHtml = value => String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    })[character]);

    function showMessage(text, isError = false) {
        message.textContent = text;
        message.hidden = false;
        message.classList.toggle("error", isError);
    }

    function filterPromotions() {
        const cards = [...grid.querySelectorAll(".promo-card")];
        let visibleCount = 0;
        cards.forEach(card => {
            const matches = card.textContent.toLowerCase().includes(searchTerm);
            card.hidden = !matches;
            if (matches) visibleCount += 1;
        });
        emptyState.hidden = promotions.length > 0;
        noResults.hidden = !searchTerm || visibleCount > 0 || promotions.length === 0;
    }

    async function request(options = {}) {
        const response = await fetch("../../php/api/admin_promos.php", {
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

    async function loadPromotions() {
        const result = await request();
        promotions = result.promotions;
        render();
    }

    function render() {
        grid.innerHTML = promotions.map(promo => `<article class="promo-card">
            <div class="promo-card-top"><div><h3>${escapeHtml(promo.title)}</h3><p>${escapeHtml(promo.description)}</p></div>
            <button class="promo-toggle" type="button" data-action="toggle" data-id="${promo.id}" data-active="${!promo.active}">${promo.active ? "Active" : "Paused"}</button></div>
            <div class="promo-card-bottom"><span>All students</span><button class="delete-promo" type="button" data-action="delete" data-id="${promo.id}">Delete</button></div>
        </article>`).join("");
        filterPromotions();
        document.getElementById("promosPanelCount").textContent = `${promotions.length} promotions`;
    }

    loadPromotions().catch(error => showMessage(error.message || "Promotions could not be loaded.", true));

    searchInput.addEventListener("input", () => {
        searchTerm = searchInput.value.trim().toLowerCase();
        filterPromotions();
    });

    grid.addEventListener("click", async event => {
        const button = event.target.closest("button[data-action]");
        if (!button) return;
        button.disabled = true;
        message.hidden = true;
        const active = button.dataset.active === "true";
        try {
            await request({
                method: "POST",
                body: JSON.stringify({
                    action: button.dataset.action,
                    id: Number(button.dataset.id),
                    ...(button.dataset.action === "toggle" ? { active } : {})
                })
            });
            await loadPromotions();
            showMessage(button.dataset.action === "delete" ? "Promotion deleted." : `Promotion ${active ? "activated" : "paused"}.`);
        } catch (error) {
            showMessage(error.message || "The promotion could not be updated.", true);
        } finally {
            button.disabled = false;
        }
    });

    document.getElementById("addPromoButton").addEventListener("click", () => dialog.showModal());
    document.getElementById("closePromoDialog").addEventListener("click", () => dialog.close());
    document.getElementById("cancelPromo").addEventListener("click", () => dialog.close());

    form.addEventListener("submit", async event => {
        event.preventDefault();
        if (!form.reportValidity()) return;
        const values = new FormData(form);
        const submitButton = form.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        try {
            await request({
                method: "POST",
                body: JSON.stringify({
                    action: "create",
                    title: String(values.get("title")).trim(),
                    description: String(values.get("description")).trim()
                })
            });
            await loadPromotions();
            form.reset();
            dialog.close();
            showMessage("Promotion saved to MySQL.");
        } catch (error) {
            showMessage(error.message || "The promotion could not be saved.", true);
        } finally {
            submitButton.disabled = false;
        }
    });
});
