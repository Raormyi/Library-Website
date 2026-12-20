<?php include_once 'header.php';?>

<section class="panel">
    <h1>Sign up</h1>
    <form class="form" action="includes/signup.inc.php" method="post">
        <label>Full name
            <input type="text" name="name" autocomplete="name" value="<?php echo old('name'); ?>" required>
        </label>
        <label>Email address
            <input type="email" name="email" autocomplete="email" value="<?php echo old('email'); ?>" required>
        </label>
        <label>Password
            <input type="password" name="pwd" autocomplete="new-password" required>
        </label>
        <label>Repeat password
            <input type="password" name="pwdrepeat" autocomplete="new-password" required>
        </label>
        <button type="submit" name="submit">Sign up</button>
    </form>
    <p>Already have an account? <a href="login.php">Log in</a></p>
</section>

<?php include_once 'footer.php'?>
