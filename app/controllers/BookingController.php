
<?php

require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Ticket.php';
require_once __DIR__ . '/../../config/database.php';

class BookingController {

    private $booking;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();

        $this->booking = new Booking($this->db);
    }

    // Show available tickets for an event
    public function show() {
        $eventId = (int)($_GET['event_id'] ?? 0);

        $stmt = $this->db->prepare(
            "SELECT * FROM events WHERE event_id = :id"
        );
        $stmt->execute([':id' => $eventId]);

        $event = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$event) {
            http_response_code(404);
            exit('Event not found.');
        }

        $ticketModel = new Ticket($this->db);
        $tickets = $ticketModel->getTicketsByEvent($eventId);

        require_once __DIR__ . '/../views/events/book.php';
    }

    // Process a booking
    public function store() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }

        $ticketId = (int)($_POST['ticket_id'] ?? 0);
        $stmt = $this->db->prepare(
    "SELECT event_id FROM tickets WHERE ticket_id = :ticket_id"
);

$stmt->execute([':ticket_id' => $ticketId]);

$ticketEvent = $stmt->fetch(PDO::FETCH_ASSOC);
$eventId = $ticketEvent['event_id'] ?? 0;
        $quantity = filter_var(
            $_POST['quantity'] ?? '',
            FILTER_VALIDATE_INT
        );

        if ($ticketId < 1 || $quantity === false || $quantity < 1) {
    $_SESSION['error'] = "Please select a valid ticket quantity.";
    header('Location: index.php?page=book&event_id=' . $eventId);
    exit;
}

$success = $this->booking->createBooking(
    $_SESSION['user_id'],
    $ticketId,
    $quantity
);

if (!$success) {
    $_SESSION['error'] = "Booking failed. The event may have passed or tickets may be sold out.";
    header('Location: index.php?page=book&event_id=' . $eventId);
    exit;
}

        header('Location: index.php?page=my_bookings');
        exit;
    }

    // Show customer's booking history
    public function myBookings() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $bookings = $this->booking->getBookingsByUser(
            $_SESSION['user_id']
        );

        require_once __DIR__ . '/../views/dashboard/bookings.php';
    }
}
?>
