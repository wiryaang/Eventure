
<?php
$role = $_SESSION['user_role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics | Eventure</title>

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

        .page-header {
            background: linear-gradient(135deg, #242943, #4856a6);
            color: white;
            padding: 35px;
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            height: 100%;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #242943;
        }

        .stat-label {
            color: #777;
            font-size: 14px;
        }

        .section-card {
            border: none;
            border-radius: 14px;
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
            Back to Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <!-- Header -->
    <div class="page-header">
        <h1 class="fw-bold">Analytics Dashboard</h1>

        <p class="lead mb-0">
            Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>.
            Here's your event performance overview.
        </p>

        <span class="badge bg-light text-dark mt-3">
            <?= htmlspecialchars(ucfirst($role)) ?> Account
        </span>
    </div>

    <!-- Statistics -->
    <h4 class="fw-bold mb-4">Performance Overview</h4>

    <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm p-4">
                <div class="stat-icon">🎪</div>
                <div class="stat-label">Total Events</div>
                <div class="stat-value">
                    <?= number_format($stats['total_events']) ?>
                </div>
                <small class="text-muted">Events created</small>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm p-4">
                <div class="stat-icon">📅</div>
                <div class="stat-label">Upcoming Events</div>
                <div class="stat-value">
                    <?= number_format($stats['upcoming_events']) ?>
                </div>
                <small class="text-muted">Future scheduled events</small>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm p-4">
                <div class="stat-icon">🎟️</div>
                <div class="stat-label">Total Bookings</div>
                <div class="stat-value">
                    <?= number_format($stats['total_bookings']) ?>
                </div>
                <small class="text-muted">Non-cancelled bookings</small>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm p-4">
                <div class="stat-icon">💰</div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">
                    Rp <?= number_format($stats['total_revenue'], 0, ',', '.') ?>
                </div>
                <small class="text-muted">Confirmed payments</small>
            </div>
        </div>

    </div>

    <!-- Summary -->
    <div class="card section-card shadow-sm p-4 mb-4">

        <h4 class="fw-bold mb-3">Business Summary</h4>

        <p class="text-muted">
            Your platform currently has
            <strong><?= number_format($stats['total_events']) ?> events</strong>,
            including
            <strong><?= number_format($stats['upcoming_events']) ?> upcoming events</strong>.
            A total of
            <strong><?= number_format($stats['total_bookings']) ?> bookings</strong>
            have been recorded, generating
            <strong>Rp <?= number_format($stats['total_revenue'], 0, ',', '.') ?></strong>
            in paid transactions.
        </p>

        <p class="text-muted mb-0">
            These figures provide an overview of event activity and payment performance.
        </p>

    </div>

</div>

<footer class="text-center text-muted py-4">
    © 2026 Eventure. All rights reserved.
</footer>

</body>
</html>
