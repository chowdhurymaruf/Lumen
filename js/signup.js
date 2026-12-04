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

    fetch("php/signup.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            name: nameInput.value.trim(),
            email: emailValue,
            password: password.value,
            role: role
        })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            message.textContent = "Registration Successful!";
            alert("Welcome to Lumen!");
            registrationForm.reset();
        } else {
            document.getElementById("emailError").textContent = result.message;
            email.focus();
        }
    })
    .catch(() => {
        message.textContent = "Server error. Please try again.";
    });
});
