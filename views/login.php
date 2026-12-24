<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>LUMEN | Login</title>

    <link rel="stylesheet" href="assets/css/login.css?v=2">
    <script src="assets/js/login.js?v=2" defer></script>
</head>

<body>

    <main class="login-container">

        <section class="login-card">

            <h1>LUMEN</h1>

            <h2 id="formTitle">Welcome Back</h2>

            <p id="formSubtitle">
                Login to continue your learning journey.
            </p>

            <form id="loginForm">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($rememberedEmail, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Enter your email"
                    aria-describedby="emailError"
                    required
                >
                <span class="error" id="emailError"></span>

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    aria-describedby="passwordError"
                    required
                >
                <span class="error" id="passwordError"></span>

                <label class="remember-email">
                    <input type="checkbox" id="rememberEmail" name="rememberEmail"
                           <?php if ($rememberedEmail !== "") { echo "checked"; } ?>>
                    Remember my email
                </label>

                <button type="submit" id="loginButton">
                    LOGIN
                </button>

            </form>

            <p id="message"></p>

            <p>
                Don't have an account?
                <a href="index.php?page=signup" id="signupLink">
                    Sign Up
                </a>
            </p>

        </section>

    </main>

</body>
</html>
