const loginForm = document.getElementById("loginForm");

const adminButton = document.getElementById("adminButton");

const formTitle = document.getElementById("formTitle");

const formSubtitle = document.getElementById("formSubtitle");

const loginButton = document.getElementById("loginButton");

const signupLink = document.getElementById("signupLink");

const message = document.getElementById("message");
const email = document.getElementById("email");
const password = document.getElementById("password");

loginForm.noValidate = true;

let loginMode = "user";

adminButton.addEventListener("click", function () {

    if (loginMode === "user") {

        loginMode = "admin";

        formTitle.innerText = "Admin Login";
        formSubtitle.innerText = "Access the administration panel";

        loginButton.innerText = "ADMIN LOGIN";
        adminButton.innerText = "Back to User Login";

        signupLink.style.display = "none";

    } else {

        loginMode = "user";

        formTitle.innerText = "Welcome Back";
        formSubtitle.innerText =
            "Login to continue your learning journey.";

        loginButton.innerText = "LOGIN";
        adminButton.innerText = "Login as Admin";

        signupLink.style.display = "inline";

    }

    message.innerText = "";

});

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

    const passwordError = password.value.trim() ? "" : "Password is required.";
    document.getElementById("emailError").textContent = emailError;
    document.getElementById("passwordError").textContent = passwordError;
    email.setAttribute("aria-invalid", String(Boolean(emailError)));
    password.setAttribute("aria-invalid", String(Boolean(passwordError)));

    if (emailError || passwordError) {
        (emailError ? email : password).focus();
        return;
    }

    if (loginMode === "admin") {
        message.innerText =
            "Admin form validated. Authentication is not connected yet.";
        return;
    }

    fetch("php/login.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            email: emailValue,
            password: password.value
        })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            window.location.href = "home.html";
        } else {
            message.innerText = result.message;
        }
    })
    .catch(() => {
        message.innerText = "Server error. Please try again.";
    });
});