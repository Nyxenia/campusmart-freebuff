// SHOW / HIDE PASSWORD

function togglePassword(inputId, button) {

    const input = document.getElementById(inputId);
    const isVisible = input.type === "password";

    input.type = isVisible ? "text" : "password";
    button.setAttribute("aria-label", isVisible ? "Hide password" : "Show password");
    button.setAttribute("aria-pressed", String(isVisible));
    button.classList.toggle("is-visible", isVisible);

}


// LOGIN FORM

document.getElementById("loginForm").addEventListener("submit", async function(event) {

    event.preventDefault();

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    if (username.trim() === "" || password.trim() === "") {

        alert("Please enter your username and password.");

        return;

    }

    try {
        const account = await window.CampusMartAuth.authenticate(username, password);

        if (!account) {
            alert("Incorrect username or password.");
            return;
        }

        window.location.href = account.role === "admin" ? "../../admin/adminphp/admin.php" : "dashboard.php";
    } catch (error) {
        alert(error instanceof Error ? error.message : "Could not validate your login.");
    }

});
