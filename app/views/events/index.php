
<?php
$displayMode = $_COOKIE['event_display'] ?? 'detailed';
$isManager = isset($_SESSION['user_role']) &&
    in_array($_SESSION['user_role'], ['admin', 'organizer']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Events | Eventure</title>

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

        .event-card {
            border: none;
            border-radius: 14px;
            height: 100%;
            transition: transform 0.2s;
        }

        .event-card:hover {
            transform: translateY(-5px);
        }

        .event-category {
            display: inline-block;
            background: #eef0ff;
            color: #4856a6;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .filter-card {
            border: none;
            border-radius: 14px;
        }

        .btn-primary {
            background: #4856a6;
            border-color: #4856a6;
        }

        .btn-primary:hover {
            background: #343f85;
        }

        .event-description {
            color: #777;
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
        <h1 class="fw-bold">Explore Events</h1>
        <p class="lead mb-0">
            Discover experiences, find exciting events, and book your next adventure.
        </p>
    </div>

    <!-- Search and Filters -->
    <div class="card filter-card shadow-sm p-4 mb-4">

        <h5 class="fw-bold mb-3">Find Your Next Event</h5>

        <form action="index.php" method="GET">
            <input type="hidden" name="page" value="events">

            <div class="row g-3">

                <div class="col-md-5">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search event name..."
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-4">
                    <select name="category_id" class="form-select">
                        <option value="">All Categories</option>

                        <?php foreach ($categories as $category): ?>
                            <option
                                value="<?= (int)$category['category_id'] ?>"
                                <?= (($_GET['category_id'] ?? '') == $category['category_id']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($category['category_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Search
                    </button>

                    <a href="index.php?page=events"
                       class="btn btn-outline-secondary">
                        Clear
                    </a>
                </div>

            </div>
        </form>
    </div>

    <!-- Event Display Preference -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

        <form action="index.php?page=events" method="POST"
              class="d-flex align-items-center gap-2">

            <label class="fw-semibold">Display:</label>

            <select name="event_display" class="form-select">
                <option value="detailed"
                    <?= $displayMode === 'detailed' ? 'selected' : '' ?>>
                    Detailed View
                </option>

                <option value="compact"
                    <?= $displayMode === 'compact' ? 'selected' : '' ?>>
                    Compact View
                </option>
            </select>

            <button type="submit" class="btn btn-outline-primary">
                Save
            </button>

        </form>

        <?php if ($isManager): ?>
            <a href="index.php?page=event_create"
               class="btn btn-primary">
                + Create New Event
            </a>
        <?php endif; ?>

    </div>

    <!-- Events -->
    <div class="row g-4">

        <?php if (empty($events)): ?>

            <div class="col-12">
                <div class="card filter-card shadow-sm p-5 text-center">
                    <h4>No Events Found</h4>
                    <p class="text-muted mb-0">
                        Try changing your search or category filters.
                    </p>
                </div>
            </div>

        <?php else: ?>

            <?php foreach ($events as $event): ?>

                <div class="<?= $displayMode === 'compact' ? 'col-12' : 'col-md-6 col-lg-4' ?>">

                    <div class="card event-card shadow-sm p-4">

                        <div class="mb-3">
                            <span class="event-category">
                                <?= htmlspecialchars($event['category_name'] ?? 'Uncategorized') ?>
                            </span>
                        </div>

                        <h5 class="fw-bold">
                            <?= htmlspecialchars($event['event_name']) ?>
                        </h5>

                        <?php if ($displayMode === 'detailed'): ?>

                            <p class="event-description">
                                <?= htmlspecialchars($event['description'] ?? '') ?>
                            </p>

                            <hr>

                            <p class="mb-2">
                                <strong>Location:</strong>
                                <?= htmlspecialchars($event['location'] ?? 'Not specified') ?>
                            </p>

                            <p class="mb-2">
                                <strong>Date:</strong>
                                <?= htmlspecialchars($event['event_date']) ?>
                            </p>

                            <p class="mb-3">
                                <strong>Organizer:</strong>
                                <?= htmlspecialchars($event['organizer_name']) ?>
                            </p>

                        <?php else: ?>

                            <p class="text-muted">
                                <?= htmlspecialchars($event['location'] ?? 'Not specified') ?>
                                | <?= htmlspecialchars($event['event_date']) ?>
                            </p>

                        <?php endif; ?>

                        <div class="mt-auto">

                            <a href="index.php?page=book&event_id=<?= (int)$event['event_id'] ?>"
                               class="btn btn-primary w-100 mb-3">
                                View Tickets & Book
                            </a>

                            <?php if ($isManager): ?>

                                <?php if (
                                    $_SESSION['user_role'] === 'admin' ||
                                    (int)$event['organizer_id'] === (int)$_SESSION['user_id']
                                ): ?>

                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="index.php?page=event_edit&event_id=<?= (int)$event['event_id'] ?>"
                                           class="btn btn-outline-primary btn-sm flex-fill">
                                            Edit
                                        </a>

                                        <a href="index.php?page=tickets&event_id=<?= (int)$event['event_id'] ?>"
                                           class="btn btn-outline-secondary btn-sm flex-fill">
                                            Tickets
                                        </a>

                                        <form action="index.php?page=event_delete"
                                              method="POST"
                                              class="flex-fill"
                                              onsubmit="return confirm('Are you sure you want to delete this event?');">

                                            <input type="hidden"
                                                   name="event_id"
                                                   value="<?= (int)$event['event_id'] ?>">

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-sm w-100">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                <?php endif; ?>

                            <?php endif; ?>

                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

<footer class="text-center text-muted py-4">
    © 2026 Eventure. All rights reserved.
</footer>

</body>
</html>
