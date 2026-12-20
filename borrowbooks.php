<?php session_start();
include_once 'header.php';
if((isset($_SESSION['isAdmin']) and $_SESSION['isAdmin'])) {?>

    <section class="panel">
        <h1>Borrow a book</h1>

        <form class="form" action="includes/borrowbooks.inc.php" method="post">
            <!-- Scanner container for barcode scanning (hidden by default) -->
            <div id="scanner-container" style="display: none;">
                <button type="button" id="stop-scanner" aria-label="Close the scanner">&#10006;</button>
            </div>

            <!-- Input field for barcode scanning -->
            <div>
                <label for="barcode">Barcode</label>
                <div class="input-row">
                    <input name="barcode" type="text" id="barcode" placeholder="Scan or type the barcode" value="<?php echo old('barcode'); ?>" required>
                    <button type="button" id="scan-barcode" class="secondary">Scan</button>
                </div>
            </div>

            <!-- Input for borrower's email (required) -->
            <label>Borrower's email
                <input type="email" name="borrower_name" value="<?php echo old('borrower_name'); ?>" required>
            </label>

            <!-- Submit button to borrow the book -->
            <button type="submit" name="submit">Borrow book</button>
        </form>
    </section>

    <script src="JS/scanner.js"></script>

<?php } else { ?>
    <p>You do not have rights to access this page</p> <!-- Restrict access for non-admin users -->
<?php }
include_once 'footer.php'; ?>
