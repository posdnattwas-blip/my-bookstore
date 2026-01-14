<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Premium Login | Experience the Future</title>
  <link rel="stylesheet" href="global.css" />
  <link rel="stylesheet" href="auth.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
</head>

<body>
  <div class="background-container">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
  </div>

  <main class="login-wrapper">
    <div class="login-card animate-scale-in">
      <div class="login-header">
        <h1>Welcome Back</h1>
        <p>Enter your details to access your account</p>
      </div>

      <form id="loginForm" class="login-form">
        <div class="input-group">
          <label for="username">Username</label>
          <div class="input-field">
            <i class="fas fa-user-circle"></i>
            <input type="text" id="username" placeholder="Enter your username" required />
          </div>
        </div>

        <div class="input-group">
          <label for="password">Password</label>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" placeholder="••••••••" required />
            <button type="button" id="togglePassword" class="toggle-password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="login-options">
          <label class="checkbox-container">
            <input type="checkbox" />
            <span class="checkmark"></span>
            Remember me
          </label>
          <a href="forgot_password.php" class="forgot-password">Forgot password?</a>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
          <span>Sign In</span>
          <div class="loader" id="loader"></div>
        </button>

        <div class="divider">
          <span>or continue with</span>
        </div>

        <div class="social-login">
          <button type="button" class="social-btn">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" />
          </button>
          <button type="button" class="social-btn">
            <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" alt="Facebook" />
          </button>
          <button type="button" class="social-btn">
            <img src="https://www.svgrepo.com/show/448234/apple.svg" alt="Apple" />
          </button>
        </div>
      </form>

      <div class="login-footer">
        <p>Don't have an account? <a href="register.php">Create account</a></p>
      </div>
    </div>
  </main>
  <script src="db.js"></script>
  <script src="script.js"></script>
</body>

</html>