<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/validation.php';

$fullname = $email = $username = '';
$errors = ['fullname'=>'', 'email'=>'', 'username'=>'', 'password'=>'', 'confirm'=>'', 'terms'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm-password'] ?? '';

    if ($fullname === '') $errors['fullname'] = 'ang full name po ay required :>';
    if ($email === '') $errors['email'] = 'ang email po ay required :>';
    elseif (!isValidEmail($email)) $errors['email'] = 'please enter a valid email :>';
    if ($username === '') $errors['username'] = 'ang username po ay required :>';
    elseif (strlen($username) < 4) $errors['username'] = 'username must be at least 4 characters :>';
    if ($password === '') $errors['password'] = 'ang password po ay required :>';
    elseif (strlen($password) < 6) $errors['password'] = 'password must be at least 6 characters :>';
    if ($confirm === '') $errors['confirm'] = 'please confirm your password :>';
    elseif ($password !== $confirm) $errors['confirm'] = 'passwords do not match :>';
    if (!isset($_POST['terms'])) $errors['terms'] = 'please agree to the terms and conditions :>';

    if (!array_filter($errors)) {
        $_SESSION['soloLevelingAccount'] = [
            'fullname' => $fullname,
            'email' => $email,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];
        header('Location: login.php?registered=1');
        exit;
    }
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Solo Leveling - Register</title><link rel="stylesheet" href="style1.css">
</head><body><main class="container"><section class="login-box">
<div class="character"><img src="https://th.bing.com/th/id/OIP.OFKQnap0HetICjVQ0Ld4JQHaJ4?w=164&h=187&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt="Solo Leveling character"></div>
<header><p class="system">SYSTEM</p><h1>CREATE PLAYER</h1><p>Begin your journey, Hunter.</p></header>
<form method="POST" action="">
<div class="input-group"><label for="fullname">FULL NAME</label><input type="text" id="fullname" name="fullname" placeholder="Enter your full name" value="<?= e($fullname) ?>"><p class="error-message"><?= e($errors['fullname']) ?></p></div>
<div class="input-group"><label for="email">EMAIL</label><input type="text" id="email" name="email" placeholder="Enter your email" value="<?= e($email) ?>"><p class="error-message"><?= e($errors['email']) ?></p></div>
<div class="input-group"><label for="username">USERNAME</label><input type="text" id="username" name="username" placeholder="Choose a username" value="<?= e($username) ?>"><p class="error-message"><?= e($errors['username']) ?></p></div>
<div class="input-group"><label for="password">PASSWORD</label><input type="password" id="password" name="password" placeholder="Create a password"><p class="error-message"><?= e($errors['password']) ?></p></div>
<div class="input-group"><label for="confirm-password">CONFIRM PASSWORD</label><input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password"><p class="error-message"><?= e($errors['confirm']) ?></p></div>
<label class="terms"><input type="checkbox" id="terms" name="terms" <?= isset($_POST['terms']) ? 'checked' : '' ?>> I agree to the Terms and Conditions</label>
<p class="error-message"><?= e($errors['terms']) ?></p><button type="submit">CREATE PLAYER</button></form>
<footer><p>Already a Hunter? <a href="login.php">Return to Login</a></p></footer>
</section></main></body></html>
