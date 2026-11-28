
<?php

require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../../config/database.php';

class EventController {

    private $event;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->event = new Event($this->db);
    }

    // Display all events with search and filtering
    public function index() {

        // Save display preference using a cookie
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $preference = $_POST['event_display'] ?? 'detailed';

            if (in_array($preference, ['detailed', 'compact'], true)) {
                setcookie('event_display', $preference, [
                    'expires' => time() + (30 * 24 * 60 * 60),
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            }

            header('Location: index.php?page=events');
            exit;
        }

        $search = trim($_GET['search'] ?? '');
        $categoryId = $_GET['category_id'] ?? '';

        if ($categoryId !== '') {
            $categoryId = filter_var($categoryId, FILTER_VALIDATE_INT);

            if ($categoryId === false || $categoryId < 1) {
                $categoryId = '';
            }
        }

        $events = $this->event->getAllEvents($search, $categoryId);

        $stmt = $this->db->query(
            "SELECT * FROM categories ORDER BY category_name ASC"
        );

        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/events/index.php';
    }

    // Display event creation form
    public function create() {
        $this->checkOrganizerAccess();

        $stmt = $this->db->query(
            "SELECT * FROM categories ORDER BY category_name ASC"
        );

        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/events/create.php';
    }

    // Save a new event
    public function store() {
        $this->checkOrganizerAccess();
        $this->checkPostRequest();

        $name = trim($_POST['event_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $date = str_replace('T', ' ', $_POST['event_date'] ?? '');
        $categoryId = filter_var(
            $_POST['category_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (!$this->validateEventData($name, $location, $date, $categoryId, $description)) {
    header('Location: index.php?page=event_create');
    exit;
}

if (!$this->validateCategory($categoryId)) {
    header('Location: index.php?page=event_create');
    exit;
}

        $this->event->createEvent(
            $_SESSION['user_id'],
            $categoryId,
            $name,
            $description,
            $location,
            $date
        );

        header('Location: index.php?page=events');
        exit;
    }

    // Display event editing form
    public function edit() {
        $this->checkOrganizerAccess();

        $eventId = (int)($_GET['event_id'] ?? 0);
        $event = $this->getAuthorizedEvent($eventId);

        $stmt = $this->db->query(
            "SELECT * FROM categories ORDER BY category_name ASC"
        );

        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/events/edit.php';
    }

    // Save event changes
    public function update() {
        $this->checkOrganizerAccess();
        $this->checkPostRequest();

        $eventId = (int)($_POST['event_id'] ?? 0);
        $this->getAuthorizedEvent($eventId);

        $name = trim($_POST['event_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $date = str_replace('T', ' ', $_POST['event_date'] ?? '');
        $categoryId = filter_var(
            $_POST['category_id'] ?? '',
            FILTER_VALIDATE_INT
        );

            if (!$this->validateEventData($name, $location, $date, $categoryId, $description)) {
    header('Location: index.php?page=event_edit&event_id=' . $eventId);
    exit;
}

if (!$this->validateCategory($categoryId)) {
    header('Location: index.php?page=event_edit&event_id=' . $eventId);
    exit;
}

        $this->event->updateEvent(
            $eventId,
            $categoryId,
            $name,
            $description,
            $location,
            $date
        );

        header('Location: index.php?page=events');
        exit;
    }

    // Delete an event
    public function delete() {
        $this->checkOrganizerAccess();
        $this->checkPostRequest();

        $eventId = (int)($_POST['event_id'] ?? 0);
        $this->getAuthorizedEvent($eventId);

        // Prevent deletion if the event has ticket records
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM tickets WHERE event_id = :event_id"
        );

        $stmt->execute([':event_id' => $eventId]);

        if ($stmt->fetchColumn() > 0) {
            exit('This event cannot be deleted because it has ticket records.');
        }

        $this->event->deleteEvent($eventId);

        header('Location: index.php?page=events');
        exit;
    }

    // Check organizer/admin permissions
    private function checkOrganizerAccess() {
        if (!isset($_SESSION['user_id']) ||
            !in_array($_SESSION['user_role'], ['admin', 'organizer'])) {
            http_response_code(403);
            exit('Access denied.');
        }
    }

    // Check POST requests
    private function checkPostRequest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
    }

    // Validate event information
   private function validateEventData($name, $location, $date, $categoryId, $description = '') {

    if ($name === '' || $location === '' || $date === '') {
        $_SESSION['error'] = "Please complete all required fields.";
        return false;
    }

    if (strlen($name) > 150 || strlen($location) > 255) {
        $_SESSION['error'] = "Event name or location is too long.";
        return false;
    }

    if (strlen($description) > 2000) {
        $_SESSION['error'] = "Event description cannot exceed 2000 characters.";
        return false;
    }

    $dateObject = DateTime::createFromFormat('Y-m-d H:i', $date);

    if (!$dateObject || $dateObject->format('Y-m-d H:i') !== $date) {
        $dateObject = DateTime::createFromFormat('Y-m-d H:i:s', $date);

        if (!$dateObject || $dateObject->format('Y-m-d H:i:s') !== $date) {
            $_SESSION['error'] = "Please enter a valid event date.";
            return false;
        }
    }

    if ($dateObject <= new DateTime()) {
        $_SESSION['error'] = "Event date must be in the future.";
        return false;
    }

    if (!$categoryId || $categoryId < 1) {
        $_SESSION['error'] = "Please select a valid event category.";
        return false;
    }

    return true;
}
    // Validate category
  private function validateCategory($categoryId) {
    $stmt = $this->db->prepare(
        "SELECT category_id FROM categories WHERE category_id = :id"
    );

    $stmt->execute([':id' => $categoryId]);

    if (!$stmt->fetch()) {
        $_SESSION['error'] = "Please select a valid event category.";
        return false;
    }

    return true;
}

    // Retrieve event and verify ownership
    private function getAuthorizedEvent($eventId) {
        $event = $this->event->getEventById($eventId);

        if (!$event) {
            http_response_code(404);
            exit('Event not found.');
        }

        if ($_SESSION['user_role'] !== 'admin' &&
            (int)$event['organizer_id'] !== (int)$_SESSION['user_id']) {
            http_response_code(403);
            exit('You cannot manage another organizer\'s event.');
        }

        return $event;
    }
}
?>
