const registrationForm = document.getElementById("registrationForm");
const nameInput = document.getElementById("name");
const email = document.getElementById("email");
const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirmPassword");
const message = document.getElementById("message");

registrationForm.noValidate = true;

function showErrors(errors) {
    const fields = [nameInput, email, password, confirmPassword];
    let firstInvalid = null;
    for (const field of fields) {
        const error = errors[field.id] || "";
        document.getElementById(field.id + "Error").textContent = error;
        field.setAttribute("aria-invalid", error !== "");
        if (error && !firstInvalid) {
            firstInvalid = field;
        }
    }
    message.textContent = errors.role || "";
    if (firstInvalid) {
        firstInvalid.focus();
        return true;
    }
    return Boolean(errors.role);
}

registrationForm.addEventListener("submit", function (event) {
    event.preventDefault();
    message.textContent = "";

    const emailValue = email.value.trim();
    const errors = {};
    if (!nameInput.value.trim()) {
        errors.name = "Name is required.";
    }
    if (!emailValue) {
        errors.email = "Email is required.";
    } else if (email.validity.typeMismatch || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
        errors.email = "Invalid email address.";
    }

    if (!password.value.trim()) {
        errors.password = "Password is required.";
    }
    if (!confirmPassword.value.trim()) {
        errors.confirmPassword = "Confirm your password.";
    } else if (password.value !== confirmPassword.value) {
        errors.confirmPassword = "Passwords do not match.";
    }

    const role = document.querySelector('input[name="role"]:checked');
    if (!role) {
        errors.role = "Select Student or Teacher.";
    }
    if (showErrors(errors)) {
        return;
    }

    fetch("index.php?action=signup", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            name: nameInput.value.trim(),
            email: emailValue,
            password: password.value,
            confirmPassword: confirmPassword.value,
            role: role.value
        })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            alert("Registration Successful! Welcome to Lumen!");
            window.location.href = "index.php?page=login";
        } else if (result.errors) {
            showErrors(result.errors);
        } else {
            message.textContent = result.message;
        }
    })
    .catch(() => {
        message.textContent = "Server error. Please try again.";
    });
});
