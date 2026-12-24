<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([
        trim($_POST['username'] ?? '')
    ]);

    $user = $stmt->fetch();

    // Check password
    if (
        $user &&
        password_verify(
            $_POST['password'] ?? '',
            $user['password']
        )
    ) {

        // Create a new session ID
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;

    } else {

        $error = 'Incorrect username or password.';
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>EduSpace</h1>
    <p>Welcome Back</p>
</header>

<main class="form-container">

    <h2>Login</h2>

    <?php if ($error): ?>
        <p class="errors">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="post">

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit">Login</button>

        <p>Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </form>

</main>

</body>
</html>
