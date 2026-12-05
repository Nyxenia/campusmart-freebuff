document.addEventListener("DOMContentLoaded", () => {
    const body = document.getElementById("allStudents");
    const dialog = document.getElementById("studentProfileDialog");
    const message = document.getElementById("adminStatus");
    const searchInput = document.getElementById("adminSearch");
    let users = [];
    let searchTerm = "";

    const escapeHtml = value => String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    })[character]);
    const setText = (id, value) => {
        document.getElementById(id).textContent = value || "Not provided";
    };

    function showMessage(text, isError = false) {
        message.textContent = text;
        message.hidden = false;
        message.classList.toggle("error", isError);
    }

    function filterStudents() {
        body.querySelectorAll("tr").forEach(row => {
            row.hidden = !row.textContent.toLowerCase().includes(searchTerm);
        });
    }

    async function request(options = {}) {
        const response = await fetch("../../php/api/admin_users.php", {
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

    async function loadUsers() {
        const result = await request();
        users = result.users;
        render();
    }

    function render() {
        body.innerHTML = users.map(user => {
            const active = user.status === "active";
            return `<tr>
                <td>@${escapeHtml(user.username)}</td>
                <td>${escapeHtml(user.email)}</td>
                <td>${escapeHtml(user.department || "Not provided")}</td>
                <td><span class="status-pill ${active ? "active" : "disabled"}">${active ? "Active" : "Suspended"}</span></td>
                <td><div class="action-group">
                    <button class="small-button" data-profile="${Number(user.id)}" type="button">View profile</button>
                    <button class="small-button ${active ? "reject" : "approve"}" data-status="${active ? "disabled" : "active"}" data-toggle="${Number(user.id)}" type="button">${active ? "Suspend" : "Reactivate"}</button>
                </div></td>
            </tr>`;
        }).join("");
        filterStudents();
        document.getElementById("studentsPanelCount").textContent = `${users.length} accounts`;
        document.getElementById("studentsEmpty").hidden = users.length > 0;
    }

    loadUsers().catch(error => showMessage(error.message || "Student accounts could not be loaded.", true));

    body.addEventListener("click", async event => {
        const profileButton = event.target.closest("button[data-profile]");
        if (profileButton) {
            const user = users.find(entry => entry.id === Number(profileButton.dataset.profile));
            if (!user) return;
            setText("studentProfileName", user.fullName);
            setText("studentProfileHandle", `@${user.username}`);
            setText("studentProfileEmail", user.email);
            setText("studentProfileCourse", user.department);
            setText("studentProfileYear", user.yearLevel);
            setText("studentProfileBio", user.bio);
            setText("studentProfileStatus", user.status === "active" ? "Active" : "Suspended");
            dialog.showModal();
            return;
        }

        const toggleButton = event.target.closest("button[data-toggle]");
        if (!toggleButton) return;
        const account = users.find(user => user.id === Number(toggleButton.dataset.toggle));
        if (toggleButton.dataset.status === "disabled" && account &&
            !window.confirm(`Suspend @${account.username}? They will lose access to CampusMart immediately.`)) {
            return;
        }
        toggleButton.disabled = true;
        message.hidden = true;
        try {
            await request({
                method: "POST",
                body: JSON.stringify({
                    id: Number(toggleButton.dataset.toggle),
                    status: toggleButton.dataset.status
                })
            });
            await loadUsers();
            showMessage(`Student account ${toggleButton.dataset.status === "active" ? "reactivated" : "suspended"}.`);
        } catch (error) {
            showMessage(error.message || "The account status could not be changed.", true);
        } finally {
            toggleButton.disabled = false;
        }
    });

    document.getElementById("closeStudentProfile").addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", event => {
        if (event.target === dialog) dialog.close();
    });

    searchInput.addEventListener("input", () => {
        searchTerm = searchInput.value.trim().toLowerCase();
        filterStudents();
    });
});
