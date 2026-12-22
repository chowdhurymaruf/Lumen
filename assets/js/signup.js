const registrationForm = document.getElementById("registrationForm");
const nameInput = document.getElementById("name");
const email = document.getElementById("email");
const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirmPassword");
const message = document.getElementById("message");

registrationForm.noValidate = true;

registrationForm.addEventListener("submit", function (event) {
    event.preventDefault();
    message.textContent = "";

    const emailValue = email.value.trim();
    let emailError = "";
    if (!emailValue) {
        emailError = "Email is required.";
    } else if (email.validity.typeMismatch || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
        emailError = "Invalid email address.";
    }

    let confirmPasswordError = "";
    if (!confirmPassword.value.trim()) {
        confirmPasswordError = "Confirm your password.";
    } else if (password.value !== confirmPassword.value) {
        confirmPasswordError = "Passwords do not match.";
    }

    const fieldErrors = [
        [nameInput, nameInput.value.trim() ? "" : "Name is required."],
        [email, emailError],
        [password, password.value.trim() ? "" : "Password is required."],
        [confirmPassword, confirmPasswordError]
    ];

    for (const [field, error] of fieldErrors) {
        document.getElementById(field.id + "Error").textContent = error;
        field.setAttribute("aria-invalid", String(Boolean(error)));
    }

    const firstInvalidField = fieldErrors.find(([, error]) => error);
    if (firstInvalidField) {
        firstInvalidField[0].focus();
        return;
    }
    const role = document.querySelector('input[name="role"]:checked').value;

    fetch("index.php?action=signup", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            name: nameInput.value.trim(),
            email: emailValue,
            password: password.value,
            confirmPassword: confirmPassword.value,
            role: role
        })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            alert("Registration Successful! Welcome to Lumen!");
            window.location.href = "index.php?page=login";
        } else if (result.errors) {
            for (const [field] of fieldErrors) {
                if (result.errors[field.id]) {
                    document.getElementById(field.id + "Error").textContent = result.errors[field.id];
                    field.setAttribute("aria-invalid", "true");
                }
            }
            message.textContent = result.errors.role || "";
            const invalid = fieldErrors.find(([field]) => result.errors[field.id]);
            if (invalid) invalid[0].focus();
        } else {
            message.textContent = result.message;
        }
    })
    .catch(() => {
        message.textContent = "Server error. Please try again.";
    });
});
