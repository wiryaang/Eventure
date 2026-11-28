
<?php

require_once __DIR__ . '/../models/Ticket.php';
require_once __DIR__ . '/../../config/database.php';

class TicketController {

    private $ticket;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();

        $this->ticket = new Ticket($this->db);
    }

    // Show ticket management page
    public function index() {
        if (!isset($_SESSION['user_id']) ||
            !in_array($_SESSION['user_role'], ['admin', 'organizer'])) {
            http_response_code(403);
            exit('Access denied.');
        }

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

        if ($_SESSION['user_role'] !== 'admin' &&
            $event['organizer_id'] != $_SESSION['user_id']) {
            http_response_code(403);
            exit('You cannot manage tickets for this event.');
        }

        $tickets = $this->ticket->getTicketsByEvent($eventId);

        require_once __DIR__ . '/../views/events/tickets.php';
    }

    // Save a new ticket
    public function store() {
        if (!isset($_SESSION['user_id']) ||
            !in_array($_SESSION['user_role'], ['admin', 'organizer'])) {
            http_response_code(403);
            exit('Access denied.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $name = trim($_POST['ticket_name'] ?? '');
        $price = $_POST['price'] ?? '';
        $quantity = filter_var(
            $_POST['quantity'] ?? '',
            FILTER_VALIDATE_INT
        );

        $stmt = $this->db->prepare(
            "SELECT * FROM events WHERE event_id = :id"
        );
        $stmt->execute([':id' => $eventId]);
        $event = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$event ||
            ($_SESSION['user_role'] !== 'admin' &&
             $event['organizer_id'] != $_SESSION['user_id'])) {
            http_response_code(403);
            exit('You cannot manage this event.');
        }

        if ($name === '' || !is_numeric($price) ||
            $price < 0 || $quantity === false || $quantity < 0) {
            exit('Please enter valid ticket information.');
        }

        $this->ticket->createTicket(
            $eventId,
            $name,
            $price,
            $quantity
        );

        header('Location: index.php?page=tickets&event_id=' . $eventId);
        exit;
    }
}
?>
