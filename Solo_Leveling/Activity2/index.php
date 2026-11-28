<?php
require_once dirname(__DIR__) . '/includes/session.php';
if (empty($_SESSION['loggedIn'])) {
    header('Location: ../login.php');
    exit;
}
require_once dirname(__DIR__) . '/sections/head.php';
require_once dirname(__DIR__) . '/sections/header.php';
?>
<main>
<?php
require_once dirname(__DIR__) . '/sections/home.php';
require_once dirname(__DIR__) . '/sections/collection.php';
require_once dirname(__DIR__) . '/sections/about.php';
?>
</main>
<?php require_once dirname(__DIR__) . '/sections/footer.php'; ?>
