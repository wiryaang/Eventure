
<?php
require_once __DIR__ . '/../models/UserInterest.php';
require_once __DIR__ . '/../../config/database.php';

class UserInterestController {
    private $interest;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();

        $this->interest = new UserInterest($db);
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SESSION['user_role'] !== 'customer') {
            exit('This feature is available to customers only.');
        }

        $categories = $this->interest->getAllCategories();

        $selectedInterests = $this->interest->getUserInterests(
            $_SESSION['user_id']
        );

        require_once __DIR__ . '/../views/events/interests.php';
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SESSION['user_role'] !== 'customer') {
            exit('This feature is available to customers only.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }

        $categoryIds = $_POST['categories'] ?? [];

        if (!is_array($categoryIds)) {
            exit('Invalid category selection.');
        }

        $categoryIds = array_unique(
            array_filter(
                array_map('intval', $categoryIds),
                fn($id) => $id > 0
            )
        );

        $this->interest->saveInterests(
            $_SESSION['user_id'],
            $categoryIds
        );

        header('Location: index.php?page=recommendations');
        exit;
    }
}
?>
