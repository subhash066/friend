
<?php

require 'session_config.php';
require 'connect.php';
require 'blade.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get username from form
    $username = trim($_POST['username'] ?? '');

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch();

    // Check password and login
    if (
        $user &&
        password_verify(
            $_POST['password'] ?? '',
            $user['password']
        )
    ) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;

    }

    $error = 'Incorrect username or password.';
}

// Display Blade view
echo $blade->run('login', [
    'error' => $error,
    'username' => $username
]);

