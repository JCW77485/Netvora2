<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Social Analytics SaaS</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="dark-mode">
    <div class="login-container">
        <form id="login-form" class="login-box">
            <h1>Netvora2 Login</h1>
            <div id="error-message" class="error-msg" style="display: none;"></div>
            <div class="input-group">
                <label for="login_id">Username or Email</label>
                <input type="text" id="login_id" name="login_id" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-primary">Sign In</button>
        </form>
    </div>

    <script>
        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const errorMsg = document.getElementById('error-message');

            try {
                const response = await fetch('/api/auth.php?action=login', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    window.location.href = '/dashboard';
                } else {
                    errorMsg.textContent = result.message;
                    errorMsg.style.display = 'block';
                }
            } catch (err) {
                errorMsg.textContent = 'An error occurred. Please try again.';
                errorMsg.style.display = 'block';
            }
        });
    </script>
</body>
</html>
