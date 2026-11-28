
<?php
require_once __DIR__ . '/../models/Analytics.php';
require_once __DIR__ . '/../../config/database.php';

class AnalyticsController {
    private $analytics;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();

        $this->analytics = new Analytics($db);
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $role = $_SESSION['user_role'];

        if (!in_array($role, ['admin', 'organizer'])) {
            echo "Access denied.";
            return;
        }

        $stats = $this->analytics->getOverview(
            $_SESSION['user_id'],
            $role
        );

        require __DIR__ . '/../views/dashboard/analytics.php';
    }
}
?>
