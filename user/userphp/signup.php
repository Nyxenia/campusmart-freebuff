
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CampusMart - Create Account</title>

<link rel="stylesheet"
href="../css/signup.css?v=mobile-layout-2">
<link href="https://fonts.googleapis.com/css2?family=Konkhmer+Sleokchher&family=Kosugi+Maru&family=Mouse+Memoirs&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Konkhmer+Sleokchher&family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet">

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

        <!-- CAMPUSMART LOGO -->

        <div class="brand-header">

            <img
                src="../../images/image.png"
                alt="CampusMart Shopping Bag Logo"
                class="logo-image"
            >

            <h1 class="brand-title">CampusMart</h1>

        </div>

        <!-- DESCRIPTION -->

        <div class="description">

            <p>
                Join students saving money on<br>
                school essentials.
            </p>

            <ul>
                <li>Buy secondhand textbooks</li>
                <li>Trade uniforms &amp; school supplies</li>
                <li>Connect with student sellers</li>
            </ul>

        </div>

        <!-- CAMPUS ILLUSTRATION -->

        <div class="illustration-container">

            <img
                src="../../images/illustration.png"
                alt="CampusMart School Essentials Illustration"
            >

        </div>

    </div>


    <!-- =================================
         RIGHT WHITE PANEL
    ================================== -->

    <div class="right-panel">

        <div class="form-content">

            <h2 class="form-heading">
                Create Account
            </h2>

            <form id="signupForm">

                <!-- FULL NAME -->

                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input
                        type="text"
                        id="fullName"
                        class="custom-input"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >
                </div>

                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Your Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        class="custom-input"
                        maxlength="100"
                        required
                    >

                </div>

                <!-- USERNAME -->

                <div class="form-group">

                    <label for="username">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        class="custom-input"
                        minlength="3"
                        maxlength="24"
                        pattern="[A-Za-z0-9_]{3,24}"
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
                            class="custom-input"
                            minlength="8"
                            maxlength="200"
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

                <!-- CONFIRM PASSWORD -->

                <div class="form-group">

                    <label for="confirmPassword">
                        Confirm Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="confirmPassword"
                            class="custom-input"
                            minlength="8"
                            maxlength="200"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            aria-label="Show password"
                            aria-pressed="false"
                            onclick="togglePassword('confirmPassword', this)"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                                <path class="eye-slash" d="M4 4l16 16"></path>
                            </svg>
                        </button>

                    </div>

                </div>

                <!-- CREATE ACCOUNT BUTTON -->

                <button
                    type="submit"
                    class="btn-create"
                >
                    Create Account
                </button>

                <!-- LOGIN LINK -->

                <p class="login-text">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

            </form>

        </div>

    </div>

</div>
<script src="../../shared/js/auth.js"></script>
<script src="../js/signup.js"></script>
</body>
</html>
