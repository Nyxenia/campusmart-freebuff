function togglePassword(inputId, button) {

    const input = document.getElementById(inputId);
    const isVisible = input.type === "password";

    input.type = isVisible ? "text" : "password";
    button.setAttribute("aria-label", isVisible ? "Hide password" : "Show password");
    button.setAttribute("aria-pressed", String(isVisible));
    button.classList.toggle("is-visible", isVisible);

}


// CREATE ACCOUNT FORM VALIDATION

document.getElementById("signupForm").addEventListener("submit", async function(event) {

    event.preventDefault();

    const fullName = document.getElementById("fullName").value;
    const email = document.getElementById("email").value;
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    if (password !== confirmPassword) {

        alert("Passwords do not match!");

        return;

    }

    try {
        await window.CampusMartAuth.createAccount({ fullName, email, username, password });
        alert("Account created! You can now log in.");
        window.location.href = "login.php";
    } catch (error) {
        alert(error instanceof Error ? error.message : "Could not create the account.");
    }

});
