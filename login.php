
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In | Safario</title>

    <!-- Favicon -->
    <link rel="icon" type="image/webp" href="assets/img/logo/safario-icon.webp">

    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/sign-style.css">

    <link rel="stylesheet" href="assets/css/loader-style.css">
</head>

<body>

    <div class="page-loader" id="loader">
        <div class="loader">
            <img src="assets/img/loader/safario-loading.gif" alt="Loading SAFARIO">
        </div>
    </div>

    <div class="auth-wrapper">

        <div class="auth-card">

            <div class="row g-0 h-100">

                <!-- Left Image Section -->
                <div class="col-md-5 auth-image-section">

                    <img src="assets/img/banner/sign-banner.webp"
                        class="auth-image" alt="Beautiful Travel Destination">

                    <div class="auth-image-overlay">

                        <a href="index.php" class="auth-logo text-white">
                            SAFARIO<span>.</span>
                        </a>

                        <div class="image-content">
                            <h2>Explore the World,<br> Create Memories.</h2>

                            <p>
                                Discover beautiful destinations, plan your
                                next adventure and make every journey special.
                            </p>
                        </div>

                        <small>
                            <i class="bi bi-globe-americas me-2"></i>
                            Your journey begins here.
                        </small>

                    </div>

                </div>

                <!-- Right Form Section -->
                <div class="col-md-7">

                    <div class="auth-content">

                        <a href="index.php" class="auth-logo">
                            SAFARIO<span>.</span>
                        </a>

                        <!-- Sign In Form -->
                        <div id="loginForm" class="auth-form active">

                            <h3 class="auth-heading">Welcome Back!</h3>

                            <p class="auth-subtitle">
                                Sign in to continue your travel journey.
                            </p>

                            <form action="login-process.php" method="POST">

                                <div class="auth-input-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email"
                                        class="form-control"
                                        placeholder="Enter your email" required>
                                </div>

                                <div class="auth-input-group">
                                    <label>Password</label>
                                    <input type="password" name="password"
                                        class="form-control"
                                        placeholder="Enter your password" required>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                            name="remember_me" id="rememberMe" value="1">

                                        <label class="form-check-label remember-label"
                                            for="rememberMe">
                                            Remember Me
                                        </label>
                                    </div>

                                    <a href="forgot-password.php" class="forgot-link">
                                        Forgot Password?
                                    </a>

                                </div>

                                <button type="submit" class="btn btn-auth">
                                    Sign In
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>

                            </form>

                            <div class="auth-switch">
                                Don't have an account?
                                <a href="javascript:void(0)" onclick="showForm('register')">
                                    Sign Up
                                </a>
                            </div>

                        </div>

                        <!-- Sign Up Form -->
                        <div id="registerForm" class="auth-form">

                            <h3 class="auth-heading">Create Account</h3>

                            <p class="auth-subtitle">
                                Join Safario and start exploring the world.
                            </p>

                            <form action="register-process.php" method="POST">

                                <div class="auth-input-group">
                                    <label>Full Name</label>
                                    <input type="text" name="name"
                                        class="form-control"
                                        placeholder="Enter your full name" required>
                                </div>

                                <div class="auth-input-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email"
                                        class="form-control"
                                        placeholder="Enter your email" required>
                                </div>

                                <div class="auth-input-group">
                                    <label>Mobile Number</label>
                                    <input type="tel" name="mobile"
                                        class="form-control"
                                        placeholder="Enter 10 digit mobile number"
                                        pattern="[0-9]{10}" maxlength="10" required>
                                </div>

                                <div class="auth-input-group">
                                    <label>Password</label>
                                    <input type="password" name="password"
                                        class="form-control"
                                        placeholder="Create password"
                                        minlength="8" required>
                                </div>

                                <div class="auth-input-group">
                                    <label>Confirm Password</label>
                                    <input type="password" name="confirm_password"
                                        class="form-control"
                                        placeholder="Confirm password" required>
                                </div>

                                <button type="submit" class="btn btn-auth mt-2">
                                    Create Account
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>

                            </form>

                            <div class="auth-switch">
                                Already have an account?
                                <a href="javascript:void(0)" onclick="showForm('login')">
                                    Sign In
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="assets/js/main.js"></script>

</body>
</html>
