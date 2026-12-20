<?php include_once 'header.php';?>

<section class="panel">
    <h1>Log in</h1>
    <form class="form" action="includes/login.inc.php" method="post">
        <label>Email address
            <input type="email" name="email" autocomplete="email" value="<?php echo old('email'); ?>" required>
        </label>
        <label>Password
            <input type="password" name="pwd" autocomplete="current-password" required>
        </label>
        <button type="submit" name="submit">Log in</button>
    </form>
    <p>New here? <a href="signup.php">Sign up</a></p>
</section>

<?php include_once 'footer.php'?>
