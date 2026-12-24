const loginForm = document.getElementById("loginForm");

const message = document.getElementById("message");
const email = document.getElementById("email");
const password = document.getElementById("password");

loginForm.noValidate = true;

function showLoginErrors(emailError, passwordError) {
    document.getElementById("emailError").textContent = emailError;
    document.getElementById("passwordError").textContent = passwordError;
    email.setAttribute("aria-invalid", emailError !== "");
    password.setAttribute("aria-invalid", passwordError !== "");
    if (emailError) {
        email.focus();
    } else if (passwordError) {
        password.focus();
    } else {
        return false;
    }
    return true;
}

loginForm.addEventListener("submit", function (event) {
    event.preventDefault();
    message.innerText = "";

    const emailValue = email.value.trim();
    let emailError = "";
    if (!emailValue) {
        emailError = "Email is required.";
    } else if (email.validity.typeMismatch || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
        emailError = "Invalid email address.";
    }

    let passwordError = "";
    if (!password.value.trim()) {
        passwordError = "Password is required.";
    }
    if (showLoginErrors(emailError, passwordError)) {
        return;
    }

    fetch("index.php?action=login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            email: emailValue,
            password: password.value,
            rememberEmail: document.getElementById("rememberEmail").checked
        })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            window.location.href = result.redirect;
        } else if (result.errors) {
            showLoginErrors(result.errors.email || "", result.errors.password || "");
        } else {
            message.innerText = result.message;
        }
    })
    .catch(() => {
        message.innerText = "Server error. Please try again.";
    });
});
