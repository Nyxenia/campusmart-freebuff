
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CampusMart - Log In</title>
<meta name="description" content="A student marketplace for textbooks, uniforms, gadgets, and school supplies.">
<link rel="icon" type="image/png" href="/images/image.png">
<meta property="og:type" content="website">
<meta property="og:title" content="CampusMart — Campus Marketplace">
<meta property="og:description" content="A marketplace for students to buy, sell, and trade school essentials.">
<meta property="og:image" content="https://campusmarttradingapp.freepage.cc/images/image.png">

<link rel="stylesheet"
href="../css/login.css?v=mobile-layout-2">

<link href="https://fonts.googleapis.com/css2?family=Konkhmer+Sleokchher&family=Kosugi+Maru&family=Mouse+Memoirs&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>



</style>
    <link rel="stylesheet" href="../css/responsive.css">
</head>

<body>

<div class="main-card">

    <!-- =================================
         LEFT PURPLE PANEL
    ================================== -->

    <div class="left-panel">

        <!-- BRAND HEADER -->

        <div class="brand-header">

            <div class="brand-row">

                <span class="welcome-text">
                    Welcome to
                </span>

                <div class="logo-container">

                    <img
                        src="../../images/image.png"
                        alt="CampusMart Logo"
                        class="logo-image"
                    >

                    <h1 class="brand-title">
                        CampusMart
                    </h1>

                </div>

            </div>

        </div>

        <!-- DESCRIPTION -->

        <div class="description">

            <p>
                A student marketplace for textbooks,
                uniforms, gadgets, and school supplies.
            </p>

        </div>

        <!-- CAMPUS ILLUSTRATION -->

        <div class="illustration-container">

            <img
                src="../../images/illustration.png"
                alt="CampusMart School Essentials Illustration"
            >

        </div>

        <!-- BOTTOM QUOTE -->

        <div class="quote">

            "Save money, trade safely<br>
            with your school<br>
            community."

        </div>

    </div>


    <!-- =================================
         RIGHT WHITE LOGIN PANEL
    ================================== -->

    <div class="right-panel">

        <div class="form-content">

            <h2 class="form-heading">
                Log In
            </h2>

            <form id="loginForm" method="post">

                <!-- USERNAME -->

                <div class="form-group">

                    <label for="username">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="custom-input"
                        required
                    >

                </div>

                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="custom-input"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            aria-label="Show password"
                            aria-pressed="false"
                            onclick="togglePassword('password', this)"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                                <path class="eye-slash" d="M4 4l16 16"></path>
                            </svg>
                        </button>

                    </div>

                </div>

                <!-- REMEMBER ME AND FORGOT PASSWORD -->

                <div class="form-options">

                    <label class="remember-label">

                        <input
                            type="checkbox"
                            id="rememberMe"
                            name="rememberMe"
                        >

                        Remember me

                    </label>

                    <a class="forgot-link" href="forgot-password.php">Forgot password?</a>

                </div>

                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    class="btn-login"
                >
                    Log In
                </button>

                <a href="signup.php" class="signup-link">
                    Create an account
                </a>

            </form>

        </div>

    </div>

</div>
<script src="../../shared/js/auth.js"></script>
<script src="../js/login.js"></script>
</body>
</html>
