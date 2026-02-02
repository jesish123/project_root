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
        $email = trim($_POST['email'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        $form_data = ['username' => $username, 'email' => $email, 'mobile' => $mobile];
        
        // Validation
        if (empty($username)) {
            $errors[] = 'Username is required.';
        } elseif (strlen($username) < 3) {
            $errors[] = 'Username must be at least 3 characters.';
        }
        
        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!is_valid_email($email)) {
            $errors[] = 'Invalid email format.';
        }
        
        if (empty($mobile)) {
            $errors[] = 'Mobile number is required.';
        } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
            $errors[] = 'Mobile number must be exactly 10 digits.';
        }
        
        if (empty($password)) {
            $errors[] = 'Password is required.';
        } elseif (!is_strong_password($password)) {
            $errors[] = 'Password must be at least 6 characters.';
        }
        
        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match.';
        }
        
        // Check if username or email already exists
        if (empty($errors)) {
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $errors[] = 'Username or email already exists.';
            }
        }
        
        // Register user
        if (empty($errors)) {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, mobile, password, role) VALUES (?, ?, ?, ?, 'user')");
            
            if ($stmt->execute([$username, $email, $mobile, $hashed_password])) {
                set_flash_message('Registration successful! Please login.', 'success');
                redirect('login.php');
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';

// Render template
echo $twig->render('auth/register.twig', [
    'errors' => $errors,
    'form_data' => $form_data
]);

require_once __DIR__ . '/../includes/footer.php';
