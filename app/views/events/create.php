
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event | Eventure</title>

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
            padding: 40px;
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .form-card {
            border: none;
            border-radius: 16px;
        }

        .form-label {
            font-weight: 600;
            color: #343a40;
        }

        .form-control,
        .form-select {
            padding: 11px;
            border-radius: 8px;
        }

        .btn-primary {
            background: #4856a6;
            border-color: #4856a6;
        }

        .btn-primary:hover {
            background: #343f85;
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
        <h1 class="fw-bold">Create a New Event</h1>
        <p class="lead mb-0">
            Add a new event and make it available for customers to discover.
        </p>
    </div>

    <div class="card form-card shadow-sm p-4 p-md-5">

        <h4 class="fw-bold mb-4">Event Information</h4>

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

        <form action="index.php?page=event_store" method="POST">

            <div class="mb-4">
                <label class="form-label">Event Name</label>
                <input
                    type="text"
                    name="event_name"
                    class="form-control"
                    placeholder="Enter event name"
                    maxlength="150"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Description</label>
                <textarea
                    name="description"
                    class="form-control"
                    rows="4"
                    maxlength="2000"
                    placeholder="Describe your event..."
                ></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Event Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select a Category</option>

                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category['category_id'] ?>">
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Location</label>
                <input
                    type="text"
                    name="location"
                    class="form-control"
                    placeholder="Enter event location"
                    maxlength="255"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Event Date and Time</label>
                <input
                    type="datetime-local"
                    name="event_date"
                    class="form-control"
                    required
                >
                <small class="text-muted">
                    Select a future date and time for your event.
                </small>
            </div>

            <div class="d-flex flex-wrap gap-3 mt-4">

                <button type="submit" class="btn btn-primary px-4 py-2">
                    Create Event
                </button>

                <a href="index.php?page=events"
                   class="btn btn-outline-secondary px-4 py-2">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<footer class="text-center text-muted py-4">
    © 2026 Eventure. All rights reserved.
</footer>

</body>
</html>
