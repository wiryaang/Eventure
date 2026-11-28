
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tickets | Eventure</title>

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

        .page-header {
            background: linear-gradient(135deg, #242943, #4856a6);
            color: white;
            padding: 35px;
            border-radius: 16px;
        }

        .content-card {
            border: none;
            border-radius: 16px;
        }

        .btn-primary {
            background: #4856a6;
            border: none;
        }

        .btn-primary:hover {
            background: #343f85;
        }

        .ticket-card {
            border: 1px solid #e9e9ef;
            border-radius: 12px;
            padding: 20px;
        }
    </style>
</head>

<body>

<nav class="navbar px-4 py-3">
    <div class="container">
        <a class="navbar-brand" href="index.php?page=home">Eventure.</a>

        <a href="index.php?page=events" class="btn btn-outline-light">
            Back to Events
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="page-header shadow-sm mb-4">
        <h2 class="fw-bold mb-2">Ticket Management</h2>
        <h5 class="mb-0"><?= htmlspecialchars($event['event_name']) ?></h5>
        <p class="mb-0 mt-2 opacity-75">
            Create and manage ticket options for your event.
        </p>
    </div>

    <div class="row g-4">

        <!-- Add Ticket Form -->
        <div class="col-lg-5">
            <div class="card content-card shadow-sm h-100">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-3">Add New Ticket</h4>

                    <form action="index.php?page=ticket_store" method="POST">

                        <input
                            type="hidden"
                            name="event_id"
                            value="<?= (int)$event['event_id'] ?>"
                        >

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Ticket Name
                            </label>

                            <input
                                type="text"
                                name="ticket_name"
                                class="form-control"
                                placeholder="e.g. Regular, VIP"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Ticket Price (IDR)
                            </label>

                            <input
                                type="number"
                                name="price"
                                class="form-control"
                                min="0"
                                step="0.01"
                                placeholder="100000"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Available Quantity
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                class="form-control"
                                min="0"
                                placeholder="100"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Add Ticket
                        </button>

                    </form>

                </div>
            </div>
        </div>

        <!-- Existing Tickets -->
        <div class="col-lg-7">
            <div class="card content-card shadow-sm">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-3">Existing Tickets</h4>

                    <?php if (empty($tickets)): ?>

                        <div class="text-center py-5">
                            <h5 class="text-muted">No tickets yet</h5>
                            <p class="text-muted mb-0">
                                Add your first ticket using the form.
                            </p>
                        </div>

                    <?php else: ?>

                        <div class="d-flex flex-column gap-3">

                            <?php foreach ($tickets as $ticket): ?>

                                <div class="ticket-card">

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                        <div>
                                            <h5 class="fw-bold mb-2">
                                                <?= htmlspecialchars($ticket['ticket_name']) ?>
                                            </h5>

                                            <p class="text-muted mb-1">
                                                Price:
                                                <span class="fw-semibold text-dark">
                                                    Rp<?= number_format($ticket['price'], 0, ',', '.') ?>
                                                </span>
                                            </p>

                                            <p class="text-muted mb-0">
                                                Available:
                                                <?= (int)$ticket['quantity'] ?> tickets
                                            </p>
                                        </div>

                                        <span class="badge rounded-pill bg-primary px-3 py-2">
                                            <?= (int)$ticket['quantity'] > 0 ? 'Available' : 'Sold Out' ?>
                                        </span>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </div>
            </div>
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
