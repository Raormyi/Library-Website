<?php
session_start();
include_once 'header.php';
?>

<section class="welcome">
    <h1>Welcome to the Gresham's School Library</h1>

    <form class="search-form" action="catalogue.php" method="get">
        <input type="text" name="search" aria-label="Search the catalogue" placeholder="Search by title, author, or genre">
        <button type="submit">Search</button>
    </form>

    <p><a href="catalogue.php?search=">Browse all books</a></p>
    <?php if (!isset($_SESSION['userEmail'])) { ?>
        <p><a href="login.php">Log in</a> to rate books, see what you have borrowed and get recommendations.</p>
    <?php } ?>
</section>

<?php include_once 'footer.php'?>
