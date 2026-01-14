<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Premium Experience</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="auth.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="background-container">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <main class="login-wrapper">
        <div class="login-card register-card animate-scale-in">
            <div class="login-header">
                <h1>Create Account</h1>
                <p>Join our community of future thinkers</p>
            </div>

            <form id="registerForm" class="login-form">
                <div class="input-group">
                    <label for="fullname">Full Name</label>
                    <div class="input-field">
                        <i class="fas fa-user"></i>
                        <input type="text" id="fullname" placeholder="John Doe" required>
                    </div>
                </div>

                <div class="input-group">
                    <label for="username">Username</label>
                    <div class="input-field">
                        <i class="fas fa-id-badge"></i>
                        <input type="text" id="username" placeholder="Choose a username" required>
                    </div>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label for="password">Password</label>
                        <div class="input-field">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="confirmPassword">Confirm</label>
                        <div class="input-field">
                            <i class="fas fa-shield-alt"></i>
                            <input type="password" id="confirmPassword" placeholder="••••••••" required>
                        </div>
                    </div>
                </div>

                <div class="login-options">
                    <label class="checkbox-container">
                        <input type="checkbox" required>
                        <span class="checkmark"></span>
                        I agree to the <a href="#" class="terms-link">Terms & Conditions</a>
                    </label>
                </div>

                <button type="submit" class="submit-btn" id="registerBtn">
                    <span>Create Account</span>
                    <div class="loader" id="loader"></div>
                </button>

                <div class="divider">
                    <span>or sign up with</span>
                </div>

                <div class="social-login">
                    <button type="button" class="social-btn">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google">
                    </button>
                    <button type="button" class="social-btn">
                        <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" alt="Facebook">
                    </button>
                    <button type="button" class="social-btn">
                        <img src="https://www.svgrepo.com/show/447411/github-fill.svg" alt="GitHub">
                    </button>
                </div>
            </form>

            <div class="login-footer">
                <p>Already have an account? <a href="index.php">Sign In</a></p>
            </div>
        </div>
    </main>

    <script src="db.js"></script>
    <script src="script.js"></script>
</body>

</html>