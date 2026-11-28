
<?php
$displayName = $_SESSION['user_name'] ?? 'Guest';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommended Events | Eventure</title>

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

        .score-badge {
            background: #e8f5ee;
            color: #198754;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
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

        <a href="index.php?page=home" class="btn btn-outline-light">
            Back to Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="page-header">
        <h1 class="fw-bold">Recommended for You</h1>
        <p class="lead mb-0">
            Discover events selected based on your interests and booking activity.
        </p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Your Personalized Events</h4>
            <p class="text-muted mb-0">
                Events selected especially for you.
            </p>
        </div>

        <a href="index.php?page=events" class="btn btn-outline-primary">
            Explore All Events
        </a>
    </div>

    <div class="row g-4">

        <?php if (empty($recommendations)): ?>

            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                    <h4 class="fw-bold">No Recommendations Yet</h4>
                    <p class="text-muted">
                        There are currently no upcoming events to recommend.
                        Check back later for new experiences.
                    </p>

                    <a href="index.php?page=events"
                       class="btn btn-primary mx-auto">
                        Browse All Events
                    </a>
                </div>
            </div>

        <?php else: ?>

            <?php foreach ($recommendations as $event): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card event-card shadow-sm p-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="event-category">
                                <?= htmlspecialchars($event['category_name'] ?? 'Uncategorized') ?>
                            </span>

                            <span class="score-badge">
                                Recommendation Score: <?= (int)$event['recommendation_score'] ?>
                            </span>
                        </div>

                        <h5 class="fw-bold mb-3">
                            <?= htmlspecialchars($event['event_name']) ?>
                        </h5>

                        <p class="event-description">
                            <?= htmlspecialchars($event['description'] ?? 'No description available.') ?>
                        </p>

                        <hr>

                        <p class="mb-2">
                            <strong>Location:</strong><br>
                            <?= htmlspecialchars($event['location'] ?? 'Not specified') ?>
                        </p>

                        <p class="mb-4">
                            <strong>Date:</strong><br>
                            <?= htmlspecialchars($event['event_date']) ?>
                        </p>

                        <div class="mt-auto">
                            <a href="index.php?page=book&event_id=<?= (int)$event['event_id'] ?>"
                               class="btn btn-primary w-100">
                                View Tickets & Book
                            </a>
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
