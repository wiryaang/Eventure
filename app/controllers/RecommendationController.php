
<?php
require_once __DIR__ . '/../models/Recommendation.php';
require_once __DIR__ . '/../../config/database.php';

class RecommendationController {
    private $recommendation;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();

        $this->recommendation = new Recommendation($db);
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SESSION['user_role'] !== 'customer') {
            exit('This feature is available to customers only.');
        }

        $recommendations = $this->recommendation->getRecommendations(
            $_SESSION['user_id']
        );

        require_once __DIR__ . '/../views/events/recommendations.php';
    }
}
?>
