
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Eventure</title>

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

        .booking-card {
            border: none;
            border-radius: 14px;
            transition: transform 0.2s;
        }

        .booking-card:hover {
            transform: translateY(-3px);
        }

        .booking-label {
            color: #777;
            font-size: 14px;
        }

        .booking-value {
            font-weight: 600;
            color: #242943;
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

    <div class="page-header">
        <h1 class="fw-bold">My Bookings</h1>
        <p class="lead mb-0">
            Keep track of your event reservations and payments.
        </p>
    </div>

    <?php if (empty($bookings)): ?>

        <div class="card booking-card shadow-sm p-5 text-center">
            <div style="font-size: 45px;">🎟️</div>

            <h4 class="fw-bold mt-3">No Bookings Yet</h4>

            <p class="text-muted">
                You haven't booked any events yet.
                Start exploring and find your next experience!
            </p>

            <a href="index.php?page=events" class="btn btn-primary mx-auto">
                Explore Events
            </a>
        </div>

    <?php else: ?>

        <h4 class="fw-bold mb-4">Your Booking History</h4>

        <div class="row g-4">

            <?php foreach ($bookings as $booking): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card booking-card shadow-sm p-4 h-100">

                        <div class="d-flex justify-content-between align-items-start mb-3">

                            <span class="badge bg-primary">
                                Booking #<?= (int)$booking['booking_id'] ?>
                            </span>

                            <?php if ($booking['booking_status'] === 'pending'): ?>

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            <?php elseif ($booking['booking_status'] === 'confirmed'): ?>

                                <span class="badge bg-success">
                                    Confirmed
                                </span>

                            <?php else: ?>

                                <span class="badge bg-secondary">
                                    <?= htmlspecialchars(ucfirst($booking['booking_status'])) ?>
                                </span>

                            <?php endif; ?>

                        </div>

                        <h5 class="fw-bold mb-3">
                            <?= htmlspecialchars($booking['event_name']) ?>
                        </h5>

                        <div class="mb-2">
                            <div class="booking-label">Ticket Type</div>
                            <div class="booking-value">
                                <?= htmlspecialchars($booking['ticket_name']) ?>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="booking-label">Quantity</div>
                            <div class="booking-value">
                                <?= (int)$booking['quantity'] ?> ticket(s)
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="booking-label">Booking Date</div>
                            <div class="booking-value">
                                <?= htmlspecialchars($booking['booking_date']) ?>
                            </div>
                        </div>

                        <hr>

                        <div class="booking-label">Total Amount</div>

                        <h4 class="fw-bold mb-3">
                            Rp <?= number_format($booking['total_price'], 0, ',', '.') ?>
                        </h4>

                        <?php if ($booking['booking_status'] === 'pending'): ?>

                            <a href="index.php?page=payment&booking_id=<?= (int)$booking['booking_id'] ?>"
                               class="btn btn-primary w-100">
                                Pay Now
                            </a>

                        <?php elseif ($booking['booking_status'] === 'confirmed'): ?>

                            <div class="alert alert-success mb-0 text-center">
                                Payment completed
                            </div>

                        <?php else: ?>

                            <div class="alert alert-secondary mb-0 text-center">
                                Booking <?= htmlspecialchars($booking['booking_status']) ?>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <div class="mt-4">
        <a href="index.php?page=events" class="btn btn-outline-primary">
            + Explore More Events
        </a>
    </div>

</div>

<footer class="text-center text-muted py-4">
    © 2026 Eventure. All rights reserved.
</footer>

</body>
</html>
