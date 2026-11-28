<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/validation.php';
$email = '';
$emailError = $passwordError = $loginMessage = '';
$notice = isset($_GET['registered']);
if ($notice) $loginMessage = 'Player successfully created! You may now log in :>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '') $emailError = 'ang email po ay required :>';
    elseif (!isValidEmail($email)) $emailError = 'please enter a valid email :>';
    if ($password === '') $passwordError = 'ang password po ay required :>';

    if ($emailError === '' && $passwordError === '') {
        $account = $_SESSION['soloLevelingAccount'] ?? null;
        if (!$account) $loginMessage = 'no registered account found. please create an account :>';
        elseif (strtolower($email) === strtolower($account['email']) && password_verify($password, $account['password'])) {
            session_regenerate_id(true);
            $_SESSION['loggedIn'] = true;
            $_SESSION['playerName'] = $account['fullname'];
            header('Location: Activity2/index.php');
            exit;
        } else $loginMessage = 'email or password is incorrect :>';
        $notice = false;
    }
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Solo Leveling - Login</title><link rel="stylesheet" href="style1.css">
</head><body><main class="container"><section class="login-box">
<div class="character"><img src="https://th.bing.com/th/id/OIP.FJnumraGo1T6I1gRu5Bj1wHaEK?w=294&h=180&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3" alt="Solo Leveling character"></div>
<header><p class="system">SYSTEM</p><h1>PLAYER LOGIN</h1><p>Welcome back, Hunter.</p></header>
<form method="POST" action="">
<div class="input-group"><label for="email">EMAIL</label><input type="text" id="email" name="email" placeholder="Enter your email" value="<?= e($email) ?>"><p class="error-message"><?= e($emailError) ?></p></div>
<div class="input-group"><label for="password">PASSWORD</label><input type="password" id="password" name="password" placeholder="Enter your password"><p class="error-message"><?= e($passwordError) ?></p></div>
<div class="options"><label><input type="checkbox" name="remember"> Remember me</label><a href="#" onclick="return false;">Forgot Password?</a></div>
<p class="error-message" <?= $notice ? 'style="color:#7dff9b;"' : '' ?>><?= e($loginMessage) ?></p>
<button type="submit">ENTER SYSTEM</button></form>
<footer><p>New Hunter? <a href="register.php">Create Account</a></p></footer>
</section></main></body></html>
