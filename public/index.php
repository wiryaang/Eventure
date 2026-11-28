
<?php

session_start();

require_once '../app/controllers/HomeController.php';
require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/EventController.php';
require_once '../app/controllers/TicketController.php';
require_once '../app/controllers/BookingController.php';
require_once '../app/controllers/PaymentController.php';
require_once '../app/controllers/RecommendationController.php';
require_once '../app/controllers/UserInterestController.php';
require_once '../app/controllers/AnalyticsController.php';
$routes = require '../routes/web.php';

$page = $_GET['page'] ?? 'home';

if (isset($routes[$page])) {
    $controllerName = $routes[$page][0];
    $methodName = $routes[$page][1];

    $controller = new $controllerName();
    $controller->$methodName();
} else {
    http_response_code(404);
    echo "404 - Page Not Found";
}

?>
