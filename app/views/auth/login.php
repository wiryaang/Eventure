
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Eventure</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: #171923;
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        .login-card {
            border: none;
            border-radius: 16px;
            max-width: 450px;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, #242943, #4856a6);
            color: white;
            padding: 30px;
            border-radius: 16px 16px 0 0;
            text-align: center;
        }

        .btn-primary {
            background: #4856a6;
            border: none;
        }

        .btn-primary:hover {
            background: #343f85;
        }

        .footer {
            margin-top: auto;
            text-align: center;
            color: #888;
            padding: 25px;
        }
    </style>
</head>

<body>

<nav class="navbar px-4 py-3">
    <div class="container">
        <a class="navbar-brand" href="index.php?page=home">
            Eventure.
        </a>

        <a href="index.php?page=home" class="btn btn-outline-light">
            Home
        </a>
    </div>
</nav>

<div class="container flex-grow-1 d-flex align-items-center justify-content-center py-5">

    <div class="card login-card shadow">

        <div class="login-header">
            <h2 class="fw-bold">Welcome Back</h2>
            <p class="mb-0">
                Sign in to continue your Eventure experience.
            </p>
        </div>

        <div class="card-body p-4 p-md-5">
            <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

            <form action="index.php?page=login_submit" method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email Address</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control form-control-lg"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control form-control-lg"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    Login
                </button>

            </form>

            <div class="text-center mt-4">
                <p class="text-muted mb-0">
                    Don't have an account?
                    <a href="index.php?page=register"
                       class="text-decoration-none fw-semibold">
                        Register here
                    </a>
                </p>
            </div>

        </div>
    </div>

</div>

<footer class="footer">
    © 2026 Eventure. All rights reserved.
</footer>

</body>
</html>
