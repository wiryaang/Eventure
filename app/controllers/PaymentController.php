
<?php
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../../config/database.php';

class PaymentController {
    private $db;
    private $payment;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->payment = new Payment($this->db);
    }

    public function show() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $bookingId = (int)($_GET['booking_id'] ?? 0);

        // Retrieve the booking and verify that it belongs to the user
        $sql = "SELECT * FROM bookings
                WHERE booking_id = :booking_id
                AND user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':booking_id' => $bookingId,
            ':user_id' => $_SESSION['user_id']
        ]);

        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            http_response_code(404);
            exit('Booking not found.');
        }

        if ($booking['booking_status'] !== 'pending') {
            exit('This booking has already been processed.');
        }

        require_once __DIR__ . '/../views/payments/pay.php';
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }

        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $paymentMethod = $_POST['payment_method'] ?? '';

        $allowedMethods = ['Bank Transfer', 'E-Wallet', 'Credit Card'];

        if (!in_array($paymentMethod, $allowedMethods, true)) {
            exit('Please select a valid payment method.');
        }

        $sql = "SELECT * FROM bookings
                WHERE booking_id = :booking_id
                AND user_id = :user_id
                AND booking_status = 'pending'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':booking_id' => $bookingId,
            ':user_id' => $_SESSION['user_id']
        ]);

        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            exit('Booking not found or already processed.');
        }

      $success = $this->payment->createPayment(
    $bookingId,
    $booking['total_price'],
    $paymentMethod
);

if (!$success) {
    $_SESSION['error'] = "This booking has already been processed.";
    header('Location: index.php?page=my_bookings');
    exit;
}

$_SESSION['success'] = "Payment completed successfully.";

header('Location: index.php?page=my_bookings');
exit;
    }
}
?>
