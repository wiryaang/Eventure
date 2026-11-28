
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment | Eventure</title>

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

        .payment-card {
            border: none;
            border-radius: 16px;
            max-width: 600px;
            margin: auto;
        }

        .payment-header {
            background: linear-gradient(135deg, #242943, #4856a6);
            color: white;
            padding: 30px;
            border-radius: 16px 16px 0 0;
        }

        .payment-total {
            background: #f5f6fa;
            border-radius: 12px;
            padding: 20px;
        }

        .payment-icon {
            font-size: 35px;
        }
    </style>
</head>

<body>

<nav class="navbar px-4 py-3">
    <div class="container">
        <a class="navbar-brand" href="index.php?page=home">
            Eventure.
        </a>

        <a href="index.php?page=my_bookings" class="btn btn-outline-light">
            My Bookings
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="card payment-card shadow">

        <div class="payment-header">
            <div class="payment-icon">💳</div>
            <h2 class="fw-bold mt-2">Complete Your Payment</h2>
            <p class="mb-0">
                You're one step away from confirming your booking.
            </p>
        </div>

        <div class="card-body p-4 p-md-5">

            <div class="mb-4">
                <p class="text-muted mb-1">Booking Reference</p>
                <h5 class="fw-bold">
                    #<?= (int)$booking['booking_id'] ?>
                </h5>
            </div>

            <div class="payment-total mb-4">
                <p class="text-muted mb-1">Total Amount Due</p>

                <h2 class="fw-bold mb-0" style="color: #4856a6;">
                    Rp <?= number_format($booking['total_price'], 0, ',', '.') ?>
                </h2>
            </div>

            <h5 class="fw-bold mb-3">Select Payment Method</h5>

            <form action="index.php?page=payment_store" method="POST">

                <input
                    type="hidden"
                    name="booking_id"
                    value="<?= (int)$booking['booking_id'] ?>"
                >

                <div class="mb-4">

                    <select
                        name="payment_method"
                        id="payment_method"
                        class="form-select form-select-lg"
                        required
                    >
                        <option value="">Choose a payment method</option>
                        <option value="Bank Transfer">🏦 Bank Transfer</option>
                        <option value="E-Wallet">📱 E-Wallet</option>
                        <option value="Credit Card">💳 Credit Card</option>
                    </select>

                </div>

                <div class="alert alert-info">
                    <strong>Note:</strong> This is a simulated payment system
                    for the Eventure project. No actual money will be transferred.
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100"
                        style="background: #4856a6; border: none;">
                    Confirm Payment
                </button>

            </form>

            <div class="text-center mt-4">
                <a href="index.php?page=my_bookings"
                   class="text-decoration-none text-muted">
                    ← Back to My Bookings
                </a>
            </div>

        </div>
    </div>

</div>

<footer class="text-center text-muted py-4">
    © 2026 Eventure. All rights reserved.
</footer>

</body>
</html>
