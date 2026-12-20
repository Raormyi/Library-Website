<?php
// Pages such as login.php and signup.php do not start the session themselves
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/includes/message.inc.php';

// Show a saved message once
$message = $_SESSION['message'] ?? null;
$oldInput = $_SESSION['old'] ?? [];
unset($_SESSION['message'], $_SESSION['old']);

// Print a link of the navigation bar and mark the page that is open
function navLink($page, $text)
{
    $current = basename($_SERVER['SCRIPT_NAME']) === $page ? ' aria-current="page"' : '';
    echo '<li><a href="' . $page . '"' . $current . '>' . htmlspecialchars($text) . '</a></li>';
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Library</title>

    <!-- Bootstrap CSS for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS files -->
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/video.css">
    <link rel="stylesheet" href="CSS/header.css">

    <!-- Meta tag for responsiveness -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- QuaggaJS barcode scanner library -->
    <script src="https://cdn.jsdelivr.net/npm/quagga@0.12.1/dist/quagga.min.js"></script>

</head>
<body>

<header>
    <nav class="wrapper">
        <ul>
            <?php
            navLink('index.php', 'Home');
            navLink('catalogue.php', 'Catalogue');
            // Display admin-only options if the user is an admin
            if (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] == 1) {
                navLink('addbooks.php', 'Add new books');
                navLink('borrowbooks.php', 'Borrow books');
                navLink('returnbooks.php', 'Return books');
            }
            ?>
        </ul>

        <ul class="profile">
            <?php
            // If the user is logged in, show their profile and logout option; otherwise show signup and login
            if (isset($_SESSION['userEmail'])) {
                navLink('profile.php', $_SESSION['userName'] ?? '');
                navLink('includes/logout.inc.php', 'Log out');
            } else {
                navLink('signup.php', 'Sign up');
                navLink('login.php', 'Log in');
            }
            ?>
        </ul>
    </nav>
</header>

<main>
<?php if ($message): ?>
    <p class="message <?php echo $message['type']; ?>" role="status"><?php echo htmlspecialchars($message['text']); ?></p>
<?php endif; ?>
