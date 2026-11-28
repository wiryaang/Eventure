
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Interests | Eventure</title>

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

        .interest-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px;
            height: 100%;
            cursor: pointer;
            transition: all 0.2s;
        }

        .interest-card:hover {
            border-color: #4856a6;
            transform: translateY(-3px);
        }

        .interest-card:has(input:checked) {
            border-color: #4856a6;
            background: #f0f1ff;
        }

        .interest-card input {
            accent-color: #4856a6;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .interest-card span {
            font-weight: 600;
            color: #343a40;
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
        <h1 class="fw-bold">Select Your Event Interests</h1>
        <p class="lead mb-0">
            Choose the categories you're interested in so Eventure
            can recommend relevant events.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">

        <h4 class="fw-bold mb-2">What interests you?</h4>

        <p class="text-muted mb-4">
            Select one or more categories to personalize your recommendations.
        </p>

        <form action="index.php?page=interests_store" method="POST">

            <div class="row g-3 mb-4">

                <?php foreach ($categories as $category): ?>

                    <div class="col-12 col-md-6 col-lg-4">

                        <label class="interest-card d-flex align-items-center gap-3">

                            <input
                                type="checkbox"
                                name="categories[]"
                                value="<?= (int)$category['category_id'] ?>"
                                <?= in_array(
                                    $category['category_id'],
                                    $selectedInterests
                                ) ? 'checked' : '' ?>
                            >

                            <span>
                                <?= htmlspecialchars($category['category_name']) ?>
                            </span>

                        </label>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="d-flex flex-wrap gap-3">

                <button type="submit" class="btn btn-primary px-4 py-2">
                    Save My Interests
                </button>

                <a href="index.php?page=recommendations"
                   class="btn btn-outline-primary px-4 py-2">
                    View Recommendations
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
