
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password | Safario</title>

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

                <!-- Image Section -->
                <div class="col-md-5 auth-image-section">

                    <img src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1000&q=85"
                        class="auth-image" alt="Travel Destination">

                    <div class="auth-image-overlay">

                        <a href="index.php" class="auth-logo text-white">
                            SAFARIO<span>.</span>
                        </a>

                        <div class="image-content">
                            <h2>A Fresh Start to Your Journey.</h2>
                            <p>
                                Set a new password and get ready for
                                your next unforgettable adventure.
                            </p>
                        </div>

                        <small>
                            <i class="bi bi-globe-americas me-2"></i>
                            Your journey begins here.
                        </small>

                    </div>

                </div>

                <!-- Form Section -->
                <div class="col-md-7">

                    <div class="auth-content">

                        <a href="index.php" class="auth-logo">
                            SAFARIO<span>.</span>
                        </a>

                        <div class="auth-form active">

                            <div class="auth-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>

                            <h3 class="auth-heading">Reset Password</h3>

                            <p class="auth-subtitle">
                                Create a new password for your Safario account.
                            </p>

                            <form action="#" method="POST" id="resetPasswordForm">

                                <div class="auth-input-group">

                                    <label>New Password</label>

                                    <input type="password"
                                        name="password"
                                        id="newPassword"
                                        class="form-control"
                                        placeholder="Enter new password"
                                        minlength="8"
                                        required>

                                </div>

                                <div class="auth-input-group">

                                    <label>Confirm Password</label>

                                    <input type="password"
                                        name="confirm_password"
                                        id="confirmPassword"
                                        class="form-control"
                                        placeholder="Confirm new password"
                                        minlength="8"
                                        required>

                                </div>

                                <button type="submit" class="btn btn-auth mt-3">
                                    Reset Password
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>

                            </form>

                            <div class="auth-switch">
                                <a href="login.php">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Back to Sign In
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
