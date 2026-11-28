
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tickets | Eventure</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: #171923;
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        .event-header {
            background: linear-gradient(135deg, #242943, #4856a6);
            color: white;
            padding: 35px;
            border-radius: 16px;
        }

        .content-card {
            border: none;
            border-radius: 16px;
        }

        .ticket-card {
            border: 1px solid #e9e9ef;
            border-radius: 12px;
            padding: 22px;
            transition: 0.2s;
        }

        .ticket-card:hover {
            border-color: #4856a6;
            transform: translateY(-2px);
        }

        .btn-primary {
            background: #4856a6;
            border: none;
        }

        .btn-primary:hover {
            background: #343f85;
        }

        .ticket-price {
            color: #4856a6;
            font-size: 21px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<nav class="navbar px-4 py-3">
    <div class="container">
        <a class="navbar-brand" href="index.php?page=home">
            Eventure.
        </a>

        <a href="index.php?page=events" class="btn btn-outline-light">
            Explore Events
        </a>
    </div>
</nav>

<div class="container py-5">

    <!-- Event Information -->
    <div class="event-header shadow-sm mb-4">

        <span class="badge bg-light text-dark mb-3">
            Event Details
        </span>

        <h2 class="fw-bold mb-3">
            <?= htmlspecialchars($event['event_name']) ?>
        </h2>

        <p class="mb-4 opacity-75">
            <?= htmlspecialchars($event['description'] ?? '') ?>
        </p>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="bg-white bg-opacity-10 rounded p-3">
                    <small class="opacity-75">Location</small>
                    <div class="fw-semibold">
                        <?= htmlspecialchars($event['location']) ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="bg-white bg-opacity-10 rounded p-3">
                    <small class="opacity-75">Event Date</small>
                    <div class="fw-semibold">
                        <?= htmlspecialchars($event['event_date']) ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Available Tickets -->
    <div class="card content-card shadow-sm">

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

            <div class="mb-4">
                <h3 class="fw-bold mb-1">Choose Your Tickets</h3>
                <p class="text-muted">
                    Select a ticket type and quantity to continue.
                </p>
            </div>

            <?php if (empty($tickets)): ?>

                <div class="text-center py-5">
                    <h5 class="text-muted">No tickets available</h5>
                    <p class="text-muted mb-0">
                        There are currently no tickets for this event.
                    </p>
                </div>

            <?php else: ?>

                <div class="d-flex flex-column gap-3">

                    <?php foreach ($tickets as $ticket): ?>

                        <div class="ticket-card">

                            <div class="row align-items-center g-3">

                                <div class="col-md-7">

                                    <h5 class="fw-bold mb-2">
                                        <?= htmlspecialchars($ticket['ticket_name']) ?>
                                    </h5>

                                    <div class="ticket-price">
                                        Rp<?= number_format($ticket['price'], 0, ',', '.') ?>
                                    </div>

                                    <p class="text-muted mb-0 mt-2">
                                        <?= (int)$ticket['quantity'] ?> tickets remaining
                                    </p>

                                </div>

                                <div class="col-md-5">

                                    <?php if ($ticket['quantity'] > 0): ?>

                                        <form action="index.php?page=booking_store" method="POST">

                                            <input
                                                type="hidden"
                                                name="ticket_id"
                                                value="<?= (int)$ticket['ticket_id'] ?>"
                                            >

                                            <label class="form-label fw-semibold">
                                                Quantity
                                            </label>

                                            <div class="input-group">

                                                <input
                                                    type="number"
                                                    name="quantity"
                                                    class="form-control"
                                                    min="1"
                                                    max="<?= (int)$ticket['quantity'] ?>"
                                                    value="1"
                                                    required
                                                >

                                                <button type="submit" class="btn btn-primary">
                                                    Book Now
                                                </button>

                                            </div>

                                        </form>

                                    <?php else: ?>

                                        <span class="badge bg-danger px-3 py-2">
                                            Sold Out
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>
    </div>

    <div class="mt-4">
        <a href="index.php?page=events" class="btn btn-outline-secondary">
            ← Back to Events
        </a>
    </div>

</div>

</body>
</html>
