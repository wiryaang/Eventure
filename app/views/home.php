
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventure | Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #171923;
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(135deg, #242943, #4856a6);
            color: white;
            padding: 55px 40px;
            border-radius: 16px;
            margin-bottom: 35px;
        }

        .dashboard-card {
            border: none;
            border-radius: 14px;
            transition: transform 0.2s;
            height: 100%;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .dashboard-card a {
            text-decoration: none;
            color: inherit;
        }

        .card-icon {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .footer {
            color: #888;
            text-align: center;
            padding: 30px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg px-4 py-3">
    <div class="container">
        <a class="navbar-brand" href="index.php?page=home">
            Eventure.
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="index.php?page=logout" class="btn btn-outline-light">
                Logout
            </a>
        <?php endif; ?>
    </div>
</nav>

<div class="container py-5">

    <?php if (isset($_SESSION['user_id'])): ?>

        <div class="hero">
            <h1 class="fw-bold">
                Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!
            </h1>

            <p class="lead mb-0">
                Manage your events, discover new experiences,
                and keep track of your activities.
            </p>

            <p class="mt-3 mb-0">
                Account type:
                <strong><?= htmlspecialchars(ucfirst($_SESSION['user_role'])) ?></strong>
            </p>
        </div>

        <h3 class="fw-bold mb-4">Your Dashboard</h3>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card dashboard-card shadow-sm p-4">
                    <a href="index.php?page=events">
                        <div class="card-icon">🎟️</div>
                        <h5>Explore Events</h5>
                        <p class="text-muted">
                            Browse events and discover upcoming experiences.
                        </p>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card dashboard-card shadow-sm p-4">
                    <a href="index.php?page=my_bookings">
                        <div class="card-icon">📋</div>
                        <h5>My Bookings</h5>
                        <p class="text-muted">
                            View your booking history and payment status.
                        </p>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card dashboard-card shadow-sm p-4">
                    <a href="index.php?page=recommendations">
                        <div class="card-icon">✨</div>
                        <h5>Recommended Events</h5>
                        <p class="text-muted">
                            Discover events based on your interests.
                        </p>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card dashboard-card shadow-sm p-4">
                    <a href="index.php?page=interests">
                        <div class="card-icon">❤️</div>
                        <h5>My Interests</h5>
                        <p class="text-muted">
                            Customize your event preferences.
                        </p>
                    </a>
                </div>
            </div>

            <?php if (in_array($_SESSION['user_role'], ['admin', 'organizer'])): ?>

                <div class="col-md-4">
                    <div class="card dashboard-card shadow-sm p-4">
                        <a href="index.php?page=analytics">
                            <div class="card-icon">📊</div>
                            <h5>Analytics Dashboard</h5>
                            <p class="text-muted">
                                Monitor event performance, bookings, and revenue.
                            </p>
                        </a>
                    </div>
                </div>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="hero text-center">
            <h1 class="display-4 fw-bold">Discover. Book. Experience.</h1>

            <p class="lead">
                Your next unforgettable event starts here.
            </p>

            <div class="mt-4">
                <a href="index.php?page=login" class="btn btn-light btn-lg me-2">
                    Login
                </a>

                <a href="index.php?page=register" class="btn btn-outline-light btn-lg">
                    Create Account
                </a>
            </div>
        </div>

    <?php endif; ?>

</div>

<div class="footer">
    <p>© 2026 Eventure. All rights reserved.</p>
</div>

</body>
</html>
