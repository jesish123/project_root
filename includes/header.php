<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo isset($page_title) ? sanitize_output($page_title) . ' - ' : ''; ?>Event Management System</title>
    <meta name="csrf-token" content="<?php echo generate_csrf_token(); ?>">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
<header class="site-header">
    <div class="container">
        <div class="header-content">
            <h1 class="logo"><a href="<?php echo BASE_URL; ?>/index.php">🎉 Event Manager</a></h1>
            <nav class="main-nav">
                <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
                <?php if (is_logged_in()): ?>
                    <?php if (!is_admin()): ?>
                        <a href="<?php echo BASE_URL; ?>/my_events.php">My Events</a>
                    <?php endif; ?>
                    <?php if (is_admin()): ?>
                        <a href="<?php echo BASE_URL; ?>/add.php">Add Event</a>
                        <a href="<?php echo BASE_URL; ?>/manage_registrations.php">Manage Registrations</a>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL; ?>/logout.php" class="btn-logout">Logout (<?php echo sanitize_output($_SESSION['username']); ?>)</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/login.php" class="btn-login">Login</a>
                    <a href="<?php echo BASE_URL; ?>/register.php" class="btn-register">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</header>

<main class="site-main">
    <div class="container">
        <?php 
        $flash = get_flash_message();
        if ($flash): 
        ?>
            <div id="flashMessage" class="alert alert-<?php echo $flash['type']; ?>">
                <?php echo sanitize_output($flash['message']); ?>
            </div>
        <?php endif; ?>
