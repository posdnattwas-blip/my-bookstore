<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | BookHub</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="background-container">
        <!-- Background handling handled by global.css/js now -->
    </div>

    <main class="login-wrapper">
        <div class="login-card animate-scale-in">
            <div class="login-header">
                <h1>Recovery</h1>
                <p>Reset your access credentials</p>
            </div>

            <form id="resetForm" class="login-form">
                <!-- Step 1: Username -->
                <div id="step1">
                    <div class="input-group">
                        <label for="resetUsername">Username</label>
                        <div class="input-field">
                            <i class="fas fa-user"></i>
                            <input type="text" id="resetUsername" placeholder="Enter your username" required>
                        </div>
                    </div>
                    <button type="button" class="submit-btn" onclick="verifyUser()">
                        <span>Verify User</span>
                        <div class="loader" id="loader1"></div>
                    </button>
                </div>

                <!-- Step 2: New Password (Initially Hidden) -->
                <div id="step2" style="display: none; animation: fadeIn 0.5s;">
                    <div class="input-group">
                        <label for="newPassword">New Password</label>
                        <div class="input-field">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="newPassword" placeholder="New password">
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="confirmNewPassword">Confirm Password</label>
                        <div class="input-field">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirmNewPassword" placeholder="Confirm new password">
                        </div>
                    </div>
                    <button type="submit" class="submit-btn">
                        <span>Reset Password</span>
                        <div class="loader" id="loader2"></div>
                    </button>
                </div>
            </form>

            <div class="login-footer">
                <p>Remembered it? <a href="index.php">Back to Login</a></p>
            </div>
        </div>
    </main>

    <script src="translate.js"></script>
    <script>
        let verifiedUser = null;

        async function verifyUser() {
            const username = document.getElementById('resetUsername').value;
            if (!username) { alert("Please enter username"); return; }

            const btn = document.querySelector('#step1 button');
            const loader = document.getElementById('loader1');

            btn.querySelector('span').style.display = 'none';
            loader.style.display = 'block';

            try {
                // Check if user exists (Reusing get_users or similar logic, or just trusting the reset flow for this demo)
                // For this demo, we'll hit a new endpoint or just mock it if needed. 
                // Let's build a quick check api.
                const res = await fetch('api/check_user.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username })
                });
                const result = await res.json();

                if (result.success) {
                    verifiedUser = username;
                    document.getElementById('step1').style.display = 'none';
                    document.getElementById('step2').style.display = 'block';
                    document.getElementById('newPassword').required = true;
                    document.getElementById('confirmNewPassword').required = true;
                } else {
                    alert("User not found!");
                }
            } catch (e) {
                console.error(e);
                alert("Error connecting to server");
            } finally {
                btn.querySelector('span').style.display = 'block';
                loader.style.display = 'none';
            }
        }

        document.getElementById('resetForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!verifiedUser) return;

            const newPass = document.getElementById('newPassword').value;
            const confirmPass = document.getElementById('confirmNewPassword').value;

            if (newPass !== confirmPass) {
                alert("Passwords do not match!");
                return;
            }

            const btn = document.querySelector('#step2 button');
            const loader = document.getElementById('loader2');
            btn.querySelector('span').style.display = 'none';
            loader.style.display = 'block';

            try {
                const res = await fetch('api/reset_password.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username: verifiedUser, new_password: newPass })
                });
                const result = await res.json();

                if (result.success) {
                    alert("Password reset successful! Please login.");
                    window.location.href = 'index.php';
                } else {
                    alert("Failed: " + result.message);
                }
            } catch (e) {
                alert("Error resetting password");
            } finally {
                btn.querySelector('span').style.display = 'block';
                loader.style.display = 'none';
            }
        });
    </script>
</body>

</html>