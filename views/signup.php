<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>
        Signup - Lumen
    </title>

    <link rel="stylesheet" href="assets/css/signup.css">
</head>

<body>

    <div class="main-container">

        <!-- Left Side -->
        <div class="left-section">

            <div class="welcome-text">
                <h1>Welcome to Lumen</h1>
                <p>Your Gateway to Intelligent Learning!</p>
            </div>

        </div>

        <!-- Right Side -->
        <div class="right-section">

            <h1 class="logo">
                Please fill up the information
            </h1>

            <form id="registrationForm">

                <div class="form-row">

                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name"
                        placeholder="Name" aria-describedby="nameError" required>
                        <span class="error" id="nameError"></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email"
                        placeholder="email@email.com" aria-describedby="emailError" required>
                        <span class="error" id="emailError"></span>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password"
                        placeholder="********" aria-describedby="passwordError" required>
                        <span class="error" id="passwordError"></span>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">
                            Confirm Password
                        </label>

                        <input type="password"
                        id="confirmPassword"
                        placeholder="********" aria-describedby="confirmPasswordError" required>
                        <span class="error" id="confirmPasswordError"></span>
                    </div>

                </div>

                <!-- User Type -->
                <div class="user-type">

                    <p>What are you?</p>

                    <label>
                        <input type="radio" name="role"
                        value="Student" checked>
                        Student
                    </label>

                    <label>
                        <input type="radio" name="role"
                        value="Teacher">
                        Teacher
                    </label>

                </div>

                <button type="submit">Register</button>

                <p class="login-text">
                    Already have an account?
                    <a href="index.php?page=login">Log In</a>
                </p>

                <p id="message"></p>

            </form>

        </div>

    </div>

    <script src="assets/js/signup.js"></script>

</body>
</html>
