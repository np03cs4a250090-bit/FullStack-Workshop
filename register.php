<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } elseif (mb_strlen($username) > 50) {

        $error = 'Username must not exceed 50 characters.';

    } else {

        // Check if username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password
            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Save the new user
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password)
                 VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>EduSpace</h1>
    <p>Create Your Account</p>
</header>

<main class="form-container">

    <h2>Register</h2>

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
            maxlength="50"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit">Register</button>

        <p>Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </form>

</main>

</body>
</html>
