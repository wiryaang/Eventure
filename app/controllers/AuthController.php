
<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/database.php';

class AuthController {

    private $user;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();

        $this->user = new User($db);
    }

    public function showRegister() {
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function showLogin() {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function register() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=register');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            $_SESSION['error'] = "Please fill in all fields.";
            header('Location: index.php?page=register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Please enter a valid email address.";
            header('Location: index.php?page=register');
            exit;
        }

        if (strlen($password) < 8) {
            $_SESSION['error'] = "Password must contain at least 8 characters.";
            header('Location: index.php?page=register');
            exit;
        }

        try {
            $this->user->register($name, $email, $password);

            $_SESSION['success'] = "Your account has been created successfully. Please log in.";

            header('Location: index.php?page=login');
            exit;

        } catch (PDOException $e) {

            $_SESSION['error'] = "Registration failed. This email may already be registered.";

            header('Location: index.php?page=register');
            exit;
        }
    }

    public function login() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['error'] = "Please enter your email and password.";
            header('Location: index.php?page=login');
            exit;
        }

        $user = $this->user->login($email, $password);

        if ($user) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            header('Location: index.php?page=home');
            exit;
        }

        $_SESSION['error'] = "Invalid email or password.";

        header('Location: index.php?page=login');
        exit;
    }

    public function logout() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_unset();
        session_destroy();

        header('Location: index.php?page=login');
        exit;
    }
}
?>
