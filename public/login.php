<?php
require_once __DIR__ . '/../config/twig.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';


// Redirect if already logged in
if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $form_data['username'] = $username;
        
        if (empty($username) || empty($password)) {
            $errors[] = 'Please enter both username/email and password.';
        } else {
            // Check credentials (allow login by username or email)
            $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                set_flash_message('Welcome back, ' . $user['username'] . '!', 'success');
                redirect('index.php');
            } else {
                $errors[] = 'Invalid username or password.';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';

// Render template
echo $twig->render('auth/login.twig', [
    'errors' => $errors,
    'form_data' => $form_data
]);

require_once __DIR__ . '/../includes/footer.php';
